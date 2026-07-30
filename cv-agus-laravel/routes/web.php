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

// Admin Routes (Blade-based custom admin)
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile', [AdminController::class, 'editProfile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');

    // Courses
    Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
    Route::post('/courses', [AdminController::class, 'storeCourse'])->name('courses.store');
    Route::get('/courses/{course}/edit', [AdminController::class, 'editCourse'])->name('courses.edit');
    Route::put('/courses/{course}', [AdminController::class, 'updateCourse'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminController::class, 'deleteCourse'])->name('courses.destroy');

    // Publications
    Route::get('/publications', [AdminController::class, 'publications'])->name('publications');
    Route::post('/publications', [AdminController::class, 'storePublication'])->name('publications.store');
    Route::get('/publications/{publication}/edit', [AdminController::class, 'editPublication'])->name('publications.edit');
    Route::put('/publications/{publication}', [AdminController::class, 'updatePublication'])->name('publications.update');
    Route::delete('/publications/{publication}', [AdminController::class, 'deletePublication'])->name('publications.destroy');

    // PKM Projects
    Route::get('/pkm', [AdminController::class, 'pkmProjects'])->name('pkm');
    Route::post('/pkm', [AdminController::class, 'storePkmProject'])->name('pkm.store');
    Route::get('/pkm/{pkmProject}/edit', [AdminController::class, 'editPkmProject'])->name('pkm.edit');
    Route::put('/pkm/{pkmProject}', [AdminController::class, 'updatePkmProject'])->name('pkm.update');
    Route::delete('/pkm/{pkmProject}', [AdminController::class, 'deletePkmProject'])->name('pkm.destroy');

    // Certifications
    Route::get('/certifications', [AdminController::class, 'certifications'])->name('certifications');
    Route::post('/certifications', [AdminController::class, 'storeCertification'])->name('certifications.store');
    Route::get('/certifications/{certification}/edit', [AdminController::class, 'editCertification'])->name('certifications.edit');
    Route::put('/certifications/{certification}', [AdminController::class, 'updateCertification'])->name('certifications.update');
    Route::delete('/certifications/{certification}', [AdminController::class, 'deleteCertification'])->name('certifications.destroy');

    // Awards
    Route::get('/awards', [AdminController::class, 'awards'])->name('awards');
    Route::post('/awards', [AdminController::class, 'storeAward'])->name('awards.store');
    Route::get('/awards/{award}/edit', [AdminController::class, 'editAward'])->name('awards.edit');
    Route::put('/awards/{award}', [AdminController::class, 'updateAward'])->name('awards.update');
    Route::delete('/awards/{award}', [AdminController::class, 'deleteAward'])->name('awards.destroy');

    // Organizations
    Route::get('/organizations', [AdminController::class, 'organizations'])->name('organizations');
    Route::post('/organizations', [AdminController::class, 'storeOrganization'])->name('organizations.store');
    Route::get('/organizations/{organization}/edit', [AdminController::class, 'editOrganization'])->name('organizations.edit');
    Route::put('/organizations/{organization}', [AdminController::class, 'updateOrganization'])->name('organizations.update');
    Route::delete('/organizations/{organization}', [AdminController::class, 'deleteOrganization'])->name('organizations.destroy');

    // Books & HKI
    Route::get('/books', [AdminController::class, 'books'])->name('books');
    Route::post('/books', [AdminController::class, 'storeBook'])->name('books.store');
    Route::get('/books/{bookHki}/edit', [AdminController::class, 'editBook'])->name('books.edit');
    Route::put('/books/{bookHki}', [AdminController::class, 'updateBook'])->name('books.update');
    Route::delete('/books/{bookHki}', [AdminController::class, 'deleteBook'])->name('books.destroy');
});
