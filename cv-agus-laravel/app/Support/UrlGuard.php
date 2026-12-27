<?php

namespace App\Support;

use RuntimeException;

/**
 * SSRF Defense Helper (OWASP Top 10:2025 A01 / ASVS V13).
 * Ensures outbound HTTP requests target public http(s) hosts only and never resolve
 * to loopback, private RFC1918, link-local, or cloud metadata IP ranges.
 */
class UrlGuard
{
    /**
     * Validate that a URL is an external public HTTP/HTTPS URL.
     *
     * @throws RuntimeException when the URL fails SSRF safety checks
     */
    public static function assertPublicHttpUrl(string $url): void
    {
        $url = trim($url);
        if ($url === '' || strlen($url) > 2048) {
            throw new RuntimeException('URL kosong atau terlalu panjang.');
        }

        $parts = parse_url($url);
        if (! is_array($parts)) {
            throw new RuntimeException('Format URL tidak valid.');
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new RuntimeException('Hanya skema HTTP/HTTPS yang diizinkan.');
        }

        if (isset($parts['user']) || isset($parts['pass'])) {
            throw new RuntimeException('Kredensial tertanam dalam URL tidak diizinkan.');
        }

        $host = strtolower(trim((string) ($parts['host'] ?? ''), '[]'));
        if ($host === '' || $host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.internal') || str_ends_with($host, '.local')) {
            throw new RuntimeException('Host internal/lokal diblokir demi mencegah SSRF.');
        }

        $port = $parts['port'] ?? null;
        if ($port !== null && ! in_array((int) $port, [80, 443], true)) {
            throw new RuntimeException('Port non-standar diblokir demi mencegah SSRF.');
        }

        $ips = [];
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $ips[] = $host;
        } else {
            $records = @dns_get_record($host, DNS_A | DNS_AAAA);
            if (is_array($records)) {
                foreach ($records as $rec) {
                    if (! empty($rec['ip'])) {
                        $ips[] = $rec['ip'];
                    }
                    if (! empty($rec['ipv6'])) {
                        $ips[] = $rec['ipv6'];
                    }
                }
            }
            if ($ips === []) {
                $v4 = @gethostbynamel($host);
                if (is_array($v4)) {
                    $ips = $v4;
                }
            }
        }

        if ($ips === []) {
            throw new RuntimeException("DNS host '{$host}' tidak dapat di-resolve.");
        }

        foreach ($ips as $ip) {
            $isPublic = filter_var(
                $ip,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            );

            if ($isPublic === false) {
                throw new RuntimeException("Alamat IP tujuan ({$ip}) termasuk rentang privat/internal dan diblokir.");
            }
        }
    }
}
