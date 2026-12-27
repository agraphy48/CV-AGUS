# Laporan Audit Keamanan Web & Hardening (`https://agus.portal-egn.com/`)

- **Target:** `https://agus.portal-egn.com/` (Stack: Laravel 13 + Filament 3 + React 19/Vite 6 + LiteSpeed + Cloudflare)
- **Standar Acuan:** OWASP Top 10:2025, OWASP ASVS 5.0, CWE
- **Pemilik Domain:** Ir. Agus Setiawan, S.Kom., M.Kom. (Program Studi D4 Manajemen Informatika, Politeknik Negeri Sriwijaya)
- **Tanggal Audit & Remediasi:** 27 Desember 2026

## 1. Matriks Temuan Kerentanan & Status Remediasi

| No | Severity | OWASP / CWE | Temuan | Lokasi | Status Patch |
|---|---|---|---|---|---|
| 1 | **CRITICAL** | A03:2025 / CWE-1395 | 12 kerentanan CVE dependensi npm (2 Critical: `vite`, `proxy-addr`; 6 High: `dompurify` DOM XSS, `react-router`, `body-parser`, `ws`, `nanoid`, `source-map-js`; 4 Moderate) | `package.json`, `package-lock.json` | **FIXED (`0 vulnerabilities`)** via `npm audit fix` + hapus dependensi unused (`express`, `@google/genai`, `dotenv`) |
| 2 | **HIGH** | A02:2025 / CWE-319 | `http://agus.portal-egn.com/` mengembalikan `HTTP 200 OK` tanpa redirect paksa `301` ke HTTPS | `cv-agus-laravel/public/.htaccess` | **FIXED** — aturan `RewriteCond %{HTTPS} !=on` + `X-Forwarded-Proto` redirect `301` ke `https://` |
| 3 | **HIGH** | A05:2025 / CWE-693 | Tidak ada HTTP Security Headers (`HSTS`, `CSP`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`) & eksposur header `x-turbo-charged-by: LiteSpeed` | Global HTTP Response | **FIXED** — middleware baru `App\Http\Middleware\SecurityHeaders` + `bootstrap/app.php` + `.htaccess` |
| 4 | **HIGH** | A01:2025 / CWE-918 | Risiko SSRF pada outbound HTTP request `RssFeedService::fetch()` dan `OpenAiCompatibleClient::chatJson()` (belum memblokir IP privat/loopback/metadata `169.254.169.254` & redirect) | `app/Services/Ai/RssFeedService.php`, `OpenAiCompatibleClient.php` | **FIXED** — helper `App\Support\UrlGuard::assertPublicHttpUrl()` + `withoutRedirecting()` + `LIBXML_NONET` |
| 5 | **HIGH** | A03:2025 / CWE-79 | Potensi Stored XSS pada rendering `dangerouslySetInnerHTML` untuk `ad.html` & `article.content` | `app/Http/Controllers/NewsController.php`, `src/pages/NewsDetailPage.tsx` | **FIXED** — sanitasi allowlist berlapis via `HtmlSanitizer::sanitize()` di server + `sanitizeHtmlClient()` di frontend |
| 6 | **MEDIUM** | A04:2025 / CWE-770 | `POST /contact` & `GET /search` & `POST /api/news/ad-track/{id}` tanpa rate limiting; `/contact` memakai `->from($validated['email'])` (spoofing SPF/DMARC) tanpa anti-bot | `HomeController.php`, `routes/web.php`, `routes/api.php` | **FIXED** — throttle (`contact` 3/10m, `search` 30/m, `ad-track` 30/m), honeypot anti-bot, `->replyTo()`, email ke `agus48@polsri.ac.id`, escape LIKE wildcard |
| 7 | **MEDIUM** | A01:2025 / CWE-352 | `Route::match(['get', 'post'], '/logout')` membuka celah Logout CSRF | `routes/web.php` | **FIXED** — dikunci khusus `POST /logout` dengan middleware `auth` + CSRF token |
| 8 | **MEDIUM** | A07:2025 / CWE-307 | Brute-force login hanya di-throttle per email tanpa IP (rentan password spraying / DoS lockout) | `LoginController.php`, `routes/api.php` | **FIXED** — dual throttling `email|ip` (5/menit) + global `ip` (20/menit) |
| 9 | **MEDIUM** | A07:2025 / CWE-613 | Token Sanctum tidak pernah kedaluwarsa (`expiration => null`) & enkripsi session nonaktif (`encrypt => false`) | `config/sanctum.php`, `config/session.php` | **FIXED** — `SANCTUM_EXPIRATION=1440` (24 jam), `encrypt => true`, `secure => true` |
| 10 | **LOW** | A04/A05 / CWE-400, CWE-942 | Parameter `per_page` berita tidak dibatasi batas atas; CORS menggunakan wildcard `*` untuk method & header; file sensitif di webroot perlu blokir eksplisit | `NewsController.php`, `config/cors.php`, `public/.htaccess` | **FIXED** — clamp `per_page` (`1..50`), whitelist explicit CORS methods/headers, blokir dotfiles & ekstensi `.env/.sql/.log/.bak/supabase_push.php` |

## 2. Rekomendasi Hardening Cloudflare (Dashboard WAF / CDN)
1. **SSL/TLS → Edge Certificates:** Aktifkan **Always Use HTTPS**, **Automatic HTTPS Rewrites**, **Minimum TLS Version: 1.2**, dan **HSTS** (`max-age=31536000; includeSubDomains`).
2. **Security → WAF Custom Rules:** Tambahkan *Managed Challenge* untuk request mencurigakan ke `/login`, `/admin*`, dan `/api/login`, serta blokir akses ke `/.env*` dan `/.git*`.
3. **Security → Bots:** Aktifkan **Bot Fight Mode** untuk menekan spam komentar & formulir kontak.
