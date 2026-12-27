<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SisterTemplateController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes

// When the built React SPA is bundled alongside this app (single-domain
// deploy), serve it for '/' and any unmatched path so client-side routing
// (e.g. /berita/:slug) survives a full page reload. Locally, where the SPA
// is served separately by Vite, this file won't exist and '/' just
// redirects to the admin login as before.
$spaIndex = public_path('spa/index.html');
if (file_exists($spaIndex)) {
    $serveSpa = fn () => response(file_get_contents($spaIndex), 200)
        ->header('Content-Type', 'text/html; charset=utf-8')
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    Route::get('/', $serveSpa);
    Route::fallback($serveSpa);
} else {
    Route::redirect('/', '/login');
}

// Dynamic XML Sitemap (Google Search & Indexability — includes /, /bio, /berita + all published articles)
Route::get('/sitemap.xml', function () {
    $base = rtrim((string) config('app.url', 'https://agus.portal-egn.com'), '/');
    $now = now()->toAtomString();
    $urls = [
        ['loc' => "{$base}/", 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '1.0'],
        ['loc' => "{$base}/bio", 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['loc' => "{$base}/berita", 'lastmod' => $now, 'changefreq' => 'daily', 'priority' => '0.85'],
    ];
    try {
        $articles = \App\Models\NewsArticle::published()
            ->latest('published_at')
            ->limit(200)
            ->get(['slug', 'updated_at', 'published_at']);
        foreach ($articles as $a) {
            $urls[] = [
                'loc' => "{$base}/berita/" . rawurlencode($a->slug),
                'lastmod' => ($a->updated_at ?? $a->published_at ?? now())->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.75',
            ];
        }
    } catch (\Throwable $e) {
        // Fallback to core URLs if DB unavailable
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        $xml .= "  <url>\n"
            . '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n"
            . '    <lastmod>' . htmlspecialchars($u['lastmod'], ENT_XML1, 'UTF-8') . "</lastmod>\n"
            . '    <changefreq>' . $u['changefreq'] . "</changefreq>\n"
            . '    <priority>' . $u['priority'] . "</priority>\n"
            . "  </url>\n";
    }
    $xml .= "</urlset>\n";

    return response($xml, 200)
        ->header('Content-Type', 'application/xml; charset=utf-8')
        ->header('Cache-Control', 'public, max-age=1800');
});

Route::get('/search', [HomeController::class, 'search'])->middleware('throttle:search')->name('search');
Route::get('/cv/download', [HomeController::class, 'downloadCv'])->name('cv.download');
Route::get('/cv/download-dark', [HomeController::class, 'downloadCvDark'])->name('cv.downloadDark');
Route::post('/contact', [HomeController::class, 'contact'])->middleware('throttle:contact')->name('contact.send');

// Redirect Filament's heavy admin login to our lightweight version
Route::redirect('/admin/login', '/login');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Redirect legacy admin URLs to Filament
Route::middleware('auth')->group(function () {
    Route::redirect('/admin/dashboard', '/admin')->name('admin.dashboard');
    Route::redirect('/admin/books', '/admin/books-hki');
    Route::get('/admin-tools/sister-template/{category}', [SisterTemplateController::class, 'download'])
        ->name('sister.template');
});
