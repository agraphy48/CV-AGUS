<?php

namespace App\Services;

use App\Models\Publication;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class GoogleScholarService
{
    protected string $scholarId;

    protected Client $client;

    public function __construct(string $scholarId = 'pYJrOS0AAAAJ')
    {
        $this->scholarId = $scholarId;
        $this->client = new Client([
            'timeout' => 25,
            'http_errors' => false,
            'verify' => false,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml',
                'Accept-Language' => 'en-US,en;q=0.9',
            ],
        ]);
    }

    /**
     * Fetch publications from the Google Scholar profile.
     *
     * @return array<int, array{title:string, authors:list<string>, journal_or_conference:string, year:int, citation_count:int, url:?string}>
     */
    public function fetchPublications(int $maxResults = 100): array
    {
        $results = [];
        $start = 0;

        while ($start < $maxResults) {
            $html = $this->requestPage($start);
            if ($html === null) {
                break;
            }

            $parsed = $this->parsePublications($html, $this->buildProfileUrl($start));

            if (count($parsed) === 0) {
                break;
            }

            $results = array_merge($results, $parsed);
            $start += 20;

            // Stop if we've reached the end (fewer results than a page)
            if (count($parsed) < 20) {
                break;
            }
        }

        return array_slice($results, 0, $maxResults);
    }

    protected function buildProfileUrl(int $start = 0): string
    {
        $url = 'https://scholar.google.com/citations?hl=en&user=' . $this->scholarId . '&sortby=pubdate';
        if ($start > 0) {
            $url .= '&cstart=' . $start . '&pagesize=20';
        }

        return $url;
    }

    protected function requestPage(int $start): ?string
    {
        try {
            $response = $this->client->get($this->buildProfileUrl($start));
            $status = $response->getStatusCode();

            if ($status !== 200) {
                Log::warning("Google Scholar returned status {$status}");

                return null;
            }

            return (string) $response->getBody();
        } catch (GuzzleException $e) {
            Log::error('Google Scholar fetch error: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Parse the Google Scholar profile HTML table of publications.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function parsePublications(string $html, string $baseUrl): array
    {
        $doc = new \DOMDocument();

        // Suppress warnings from malformed HTML
        libxml_use_internal_errors(true);
        $doc->loadHTML($html);
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);
        $rows = $xpath->query('//tr[contains(@class, "gsc_a_tr")]');

        $publications = [];

        foreach ($rows as $row) {
            $titleNode = $xpath->query('.//a[contains(@class, "gsc_a_at")]', $row)->item(0);
            $authorsNode = $xpath->query('.//div[contains(@class, "gs_gray")]', $row)->item(0);
            $venueNode = $xpath->query('.//div[contains(@class, "gs_gray")]', $row)->item(1);
            $citesNode = $xpath->query('.//a[contains(@class, "gsc_a_ac")]', $row)->item(0);
            $yearNode = $xpath->query('.//span[contains(@class, "gsc_a_hc")]', $row)->item(0);

            if (! $titleNode) {
                continue;
            }

            $title = trim($titleNode->textContent);
            $href = $titleNode->getAttribute('href');

            $authors = $authorsNode ? $this->cleanAuthors($authorsNode->textContent) : [];
            $venue = $venueNode ? trim($venueNode->textContent) : '';
            $citations = $citesNode ? (int) preg_replace('/\D/', '', $citesNode->textContent) : 0;
            $year = $yearNode ? (int) trim($yearNode->textContent) : now()->year;

            $publications[] = [
                'title' => $title,
                'authors' => $authors,
                'journal_or_conference' => $venue,
                'year' => $year,
                'citation_count' => $citations,
                'url' => $href ? 'https://scholar.google.com' . $href : null,
            ];
        }

        return $publications;
    }

    /**
     * Split raw author text into a clean list.
     *
     * @return list<string>
     */
    protected function cleanAuthors(string $raw): array
    {
        $cleaned = preg_replace('/\s+/', ' ', trim($raw)) ?? '';
        $parts = array_filter(array_map('trim', explode(',', $cleaned)));

        return array_values($parts);
    }

    /**
     * Sync fetched publications into the database.
     * Matches by title+year to avoid duplicates; updates existing records.
     *
     * @return array{added:int, updated:int, failed:int}
     */
    public function sync(array $publications): array
    {
        $stats = ['added' => 0, 'updated' => 0, 'failed' => 0];

        foreach ($publications as $pub) {
            try {
                $existing = Publication::where('title', $pub['title'])
                    ->where('year', $pub['year'])
                    ->first();

                $data = [
                    'title' => $pub['title'],
                    'authors' => $pub['authors'],
                    'year' => $pub['year'],
                    'journal_or_conference' => $pub['journal_or_conference'],
                    'type' => 'Jurnal',
                    'indexation' => 'Google Scholar',
                    'citation_count' => $pub['citation_count'],
                    'url' => $pub['url'],
                    'abstract' => 'Disinkronkan otomatis dari Google Scholar.',
                    'keywords' => [],
                ];

                if ($existing) {
                    // Refresh citation count but keep manual abstract/keywords
                    $existing->citation_count = $pub['citation_count'];
                    $existing->save();
                    $stats['updated']++;
                } else {
                    Publication::create($data);
                    $stats['added']++;
                }
            } catch (\Throwable $e) {
                Log::error('Google Scholar sync error: ' . $e->getMessage());
                $stats['failed']++;
            }
        }

        return $stats;
    }
}
