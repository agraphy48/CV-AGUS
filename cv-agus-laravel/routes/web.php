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
Route::redirect('/', '/login');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/cv/download', [HomeController::class, 'downloadCv'])->name('cv.download');
Route::get('/cv/download-dark', [HomeController::class, 'downloadCvDark'])->name('cv.downloadDark');
Route::post('/contact', [HomeController::class, 'contact'])->name('contact.send');

// Redirect Filament's heavy admin login to our lightweight version
Route::redirect('/admin/login', '/login');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
});

Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])->name('logout');

// Redirect legacy admin URLs to Filament
Route::middleware('auth')->group(function () {
    Route::redirect('/admin/dashboard', '/admin')->name('admin.dashboard');
    Route::redirect('/admin/books', '/admin/books-hki');
    Route::get('/admin-tools/sister-template/{category}', [SisterTemplateController::class, 'download'])
        ->name('sister.template');
});
