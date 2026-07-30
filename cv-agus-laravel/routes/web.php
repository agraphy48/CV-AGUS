<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;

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

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    
    Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
});

Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Profile
    Route::get('/profile/edit', [AdminController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    
    // Courses
    Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
    Route::get('/courses/create', [AdminController::class, 'createCourse'])->name('courses.create');
    Route::post('/courses', [AdminController::class, 'storeCourse'])->name('courses.store');
    Route::get('/courses/{course}/edit', [AdminController::class, 'editCourse'])->name('courses.edit');
    Route::put('/courses/{course}', [AdminController::class, 'updateCourse'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminController::class, 'deleteCourse'])->name('courses.delete');
    
    // Publications
    Route::get('/publications', [AdminController::class, 'publications'])->name('publications');
    Route::get('/publications/create', [AdminController::class, 'createPublication'])->name('publications.create');
    Route::post('/publications', [AdminController::class, 'storePublication'])->name('publications.store');
    Route::get('/publications/{publication}/edit', [AdminController::class, 'editPublication'])->name('publications.edit');
    Route::put('/publications/{publication}', [AdminController::class, 'updatePublication'])->name('publications.update');
    Route::delete('/publications/{publication}', [AdminController::class, 'deletePublication'])->name('publications.delete');
    
    // PKM Projects
    Route::get('/pkm', [AdminController::class, 'pkmProjects'])->name('pkm');
    Route::get('/pkm/create', [AdminController::class, 'createPkmProject'])->name('pkm.create');
    Route::post('/pkm', [AdminController::class, 'storePkmProject'])->name('pkm.store');
    Route::get('/pkm/{pkmProject}/edit', [AdminController::class, 'editPkmProject'])->name('pkm.edit');
    Route::put('/pkm/{pkmProject}', [AdminController::class, 'updatePkmProject'])->name('pkm.update');
    Route::delete('/pkm/{pkmProject}', [AdminController::class, 'deletePkmProject'])->name('pkm.delete');
    
    // Certifications
    Route::get('/certifications', [AdminController::class, 'certifications'])->name('certifications');
    Route::post('/certifications', [AdminController::class, 'storeCertification'])->name('certifications.store');
    Route::delete('/certifications/{certification}', [AdminController::class, 'deleteCertification'])->name('certifications.delete');
    
    // Awards
    Route::get('/awards', [AdminController::class, 'awards'])->name('awards');
    Route::post('/awards', [AdminController::class, 'storeAward'])->name('awards.store');
    Route::delete('/awards/{award}', [AdminController::class, 'deleteAward'])->name('awards.delete');
    
    // Organizations
    Route::get('/organizations', [AdminController::class, 'organizations'])->name('organizations');
    Route::post('/organizations', [AdminController::class, 'storeOrganization'])->name('organizations.store');
    Route::delete('/organizations/{organization}', [AdminController::class, 'deleteOrganization'])->name('organizations.delete');
    
    // Books & HKI
    Route::get('/books', [AdminController::class, 'books'])->name('books');
    Route::post('/books', [AdminController::class, 'storeBook'])->name('books.store');
    Route::delete('/books/{bookHki}', [AdminController::class, 'deleteBook'])->name('books.delete');
});
