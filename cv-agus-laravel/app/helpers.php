<?php

if (!function_exists('decodeJson')) {
    function decodeJson(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }
}

if (!function_exists('resolveImageUrl')) {
    function resolveImageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (preg_match('/^(https?:)?\/\//', $path)) {
            return $path;
        }

        $base = rtrim(config('app.url', 'http://localhost:8000'), '/');

        if (str_starts_with($path, '/storage/') || str_starts_with($path, '/images/') || str_starts_with($path, '/')) {
            return $base . '/' . ltrim($path, '/');
        }

        return $base . '/storage/' . ltrim($path, '/');
    }
}
