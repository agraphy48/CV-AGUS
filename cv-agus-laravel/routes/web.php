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
