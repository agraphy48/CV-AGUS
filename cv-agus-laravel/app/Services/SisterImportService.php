<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;

class SisterImportService
{
    /**
     * Read an uploaded Excel/CSV file and return its rows as associative
     * arrays keyed by a normalized version of the header row (lowercase,
     * accents/punctuation stripped, spaces collapsed to underscores).
     *
     * @return array<int, array<string, string>>
     */
    public function readRows(string $filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $data = $sheet->toArray(null, true, true, false);

        if (count($data) < 2) {
            return [];
        }

        $headers = array_map(
            fn ($h) => $this->normalizeHeader((string) $h),
            array_shift($data)
        );

        $rows = [];
        foreach ($data as $line) {
            // Skip fully empty rows.
            if (count(array_filter($line, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $row = [];
            foreach ($headers as $i => $key) {
                if ($key === '') {
                    continue;
                }
                $row[$key] = trim((string) ($line[$i] ?? ''));
            }
            $rows[] = $row;
        }

        return $rows;
    }

    private function normalizeHeader(string $header): string
    {
        $header = strtolower(trim($header));
        $header = preg_replace('/[^a-z0-9]+/', '_', $header);

        return trim($header, '_');
    }

    /**
     * Split a delimiter-separated cell into a trimmed, non-empty array.
     */
    public function splitList(string $value, string $delimiter = ','): array
    {
        if ($value === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode($delimiter, $value)), fn ($v) => $v !== ''));
    }
}
