<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/cv/download', [HomeController::class, 'downloadCv'])->name('cv.download');
Route::post('/contact', [HomeController::class, 'contact'])->name('contact.send');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return redirect('/admin/login');
    })->name('login');

    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Redirect legacy admin URLs to Filament
Route::middleware('auth')->group(function () {
    Route::redirect('/admin/dashboard', '/admin');
    Route::redirect('/admin/books', '/admin/books-hki');
});
