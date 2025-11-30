<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasirController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ADMIN
Route::middleware('role:admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Manajemen user
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/admin/users/store', [AdminController::class, 'userstore'])->name('admin.users.store');
    Route::put('/admin/users/update/{id}', [AdminController::class, 'userupdate'])->name('admin.users.update');
    Route::delete('/admin/users/destroy/{id}', [AdminController::class, 'userdestroy'])->name('admin.users.destroy');

    // Manajemen menu
    Route::get('/admin/menu', [AdminController::class, 'menuindex'])->name('admin.menu');
    Route::post('/admin/menu/store', [AdminController::class, 'menustore'])->name('admin.menu.store');
    Route::put('/admin/menu/update/{id}', [AdminController::class, 'menuupdate'])->name('admin.menu.update');
    Route::delete('/admin/menu/destroy/{id}', [AdminController::class, 'menudestroy'])->name('admin.menu.destroy');
    // Halaman menu per meja
    Route::get('/menu/qr/{table}', [AdminController::class, 'menuByTable'])->name('menu.table');

});

// KASIR
Route::middleware('role:kasir')->group(function () {
    Route::get('/kasir', [KasirController::class, 'dashboard'])->name('kasir.dashboard');
});

Route::get('/table/{table}', [App\Http\Controllers\AdminController::class, 'menuByTable'])->name('menu.table');

