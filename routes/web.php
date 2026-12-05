
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\AdminProjectPdfController;
use App\Http\Controllers\Auth\LoginController;

// Halaman utama
Route::get('/', function () {
    return view('page.home');
});

Route::get('/profile', function () {
    return view('page.profile');
});

Route::get('/about', function () {
    return view('page.about');
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// Login
Route::get('/admin/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/admin/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/admin/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Halaman admin
Route::prefix('admin')->middleware('auth')->group(function () {

    Route::get('/', function () {
        return view('admin.template');
    })->name('admin.home');

    // PDF
    Route::get('/projects/pdf', [AdminProjectPdfController::class, 'download'])
        ->name('projects.pdf');

    // HALAMAN AJAX CRUD
    Route::get('/projects-ajax', function () {
        return view('admin.projects.ajax');
    })->name('projects.ajax');

    // CRUD Projects biasa
    Route::resource('projects', AdminProjectController::class);
});
