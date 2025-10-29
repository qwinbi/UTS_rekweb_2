<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\Admin\AdminPackageController;
use App\Http\Controllers\Admin\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman About
Route::get('/about', function () {
    return view('about');
})->name('about');

// Paket wisata (untuk user umum)
Route::get('/paket-wisata', [PackageController::class, 'index'])->name('packages.index');
Route::get('/paket-wisata/{slug}', [PackageController::class, 'show'])->name('packages.show');

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==============================
// ADMIN ROUTES
// ==============================
Route::prefix('admin')->middleware([])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // CRUD Paket Wisata
    Route::get('/packages', [AdminPackageController::class, 'index'])->name('admin.packages.index');
    Route::get('/packages/create', [AdminPackageController::class, 'create'])->name('admin.packages.create');
    Route::post('/packages', [AdminPackageController::class, 'store'])->name('admin.packages.store');
    Route::get('/packages/{id}/edit', [AdminPackageController::class, 'edit'])->name('admin.packages.edit');
    Route::put('/packages/{id}', [AdminPackageController::class, 'update'])->name('admin.packages.update');
    Route::delete('/packages/{id}', [AdminPackageController::class, 'destroy'])->name('admin.packages.destroy');
});