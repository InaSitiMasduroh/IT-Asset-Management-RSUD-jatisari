<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ManageCategoryController; // Tambahkan ini

Route::get('/', function () {
    return redirect('/login');
});

// USER tanpa login - Form input aset (khusus staff)
Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/form-aset', [AssetController::class, 'create']);
    Route::post('/form-aset', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/api/next-asset-code/{categoryId}', [AssetController::class, 'getNextAssetCode']);
});

// LOGIN ADMIN
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');

// ADMIN (hanya bisa diakses setelah login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes yang bisa diakses oleh admin dan staff
    Route::get('/inventory/{kategori}', [AssetController::class, 'indexByCategory'])->name('inventory.category');
    Route::get('/inventory', [AssetController::class, 'indexAll'])->name('inventory.all');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Routes khusus admin saja
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/admin/assets/{id}/edit', [AssetController::class, 'edit'])->name('admin.assets.edit');
        Route::put('/admin/assets/{id}', [AssetController::class, 'update'])->name('admin.assets.update');
        Route::delete('/admin/assets/{id}', [AssetController::class, 'destroy'])->name('admin.assets.destroy');
        Route::delete('/admin/assets/delete-all/{categoryName}', [AssetController::class, 'destroyAllByCategory'])->name('admin.assets.destroy-all');
        Route::delete('/admin/assets/delete-all-assets', [AssetController::class, 'destroyAll'])->name('admin.assets.destroy-all-assets');

        // ========================
        // Manage Categories
        // ========================
        Route::get('/manage-categories', [ManageCategoryController::class, 'index'])->name('admin.manage-categories');
        Route::post('/manage-categories', [ManageCategoryController::class, 'store'])->name('admin.manage-categories.store');
        Route::delete('/manage-categories/{id}', [ManageCategoryController::class, 'destroy'])->name('admin.manage-categories.destroy');
    });
});
