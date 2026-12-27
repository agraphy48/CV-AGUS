<?php

namespace App\Services\Ai;

use App\Support\UrlGuard;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use SimpleXMLElement;
use Throwable;

/**
 * Minimal RSS 2.0 / Atom parser built on SimpleXMLElement - no extra Composer dependency.
 */
class RssFeedService
{
    /**
     * Fetch and parse a feed URL.
     *
     * @return list<array{title: string, summary: string, link: string, published_at: ?string}>
     */
    public function fetch(string $url): array
    {
        try {
            UrlGuard::assertPublicHttpUrl($url);
            $response = Http::timeout(15)
                ->connectTimeout(8)
                ->withoutRedirecting()
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; CV-AGUS-AI-Generator/1.0)'])
                ->get($url);
        } catch (Throwable $e) {
            Log::warning("RSS fetch blocked/failed for {$url}: " . $e->getMessage());

            return [];
        }

        if ($response->failed()) {
            Log::warning("RSS fetch for {$url} returned HTTP {$response->status()}");

            return [];
        }

        return $this->parse((string) $response->body());
    }

    /**
     * @return list<array{title: string, summary: string, link: string, published_at: ?string}>
     */
    public function parse(string $xml): array
    {
        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($xml, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
        libxml_clear_errors();

        if ($doc === false) {
            return [];
        }

        // RSS 2.0: <rss><channel><item>...
        if (isset($doc->channel->item)) {
            return $this->mapItems($doc->channel->item, false);
        }

        // Atom: <feed><entry>...
        if (isset($doc->entry)) {
            return $this->mapItems($doc->entry, true);
        }

        return [];
    }

    /**
     * @return list<array{title: string, summary: string, link: string, published_at: ?string}>
     */
    protected function mapItems(SimpleXMLElement $items, bool $isAtom): array
    {
        $out = [];

        foreach ($items as $item) {
            $title = trim((string) ($item->title ?? ''));

            if ($isAtom) {
                $link = '';
                if (isset($item->link)) {
                    foreach ($item->link as $l) {
                        $attrs = $l->attributes();
                        $rel = (string) ($attrs['rel'] ?? '');
                        if ($rel === '' || $rel === 'alternate') {
                            $link = (string) ($attrs['href'] ?? '');
                            break;
                        }
                    }
                }
                $summary = trim((string) ($item->summary ?? $item->content ?? ''));
                $published = (string) ($item->published ?? $item->updated ?? '') ?: null;
            } else {
                $link = trim((string) ($item->link ?? ''));
                $summary = trim((string) ($item->description ?? ''));
                $published = (string) ($item->pubDate ?? '') ?: null;
            }

            $summary = trim(strip_tags($summary));

            if ($title === '' || $link === '') {
                continue;
            }

            $out[] = [
                'title' => $title,
                'summary' => mb_substr($summary, 0, 2000),
                'link' => $link,
                'published_at' => $published,
            ];
        }

        return $out;
    }
}
