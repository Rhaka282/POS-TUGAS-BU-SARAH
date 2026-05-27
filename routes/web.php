<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WebViewController;
use Illuminate\Support\Facades\Route;

// ─── Guest Routes (Hanya bisa diakses jika BELUM login) ───────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/',        [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
});

// ─── Auth Routes (Butuh Login) ─────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ── Pengunjung Routes ──────────────────────────────────────────────────────
    Route::middleware('role:pengunjung')->group(function () {
        Route::get('/visitor', [WebViewController::class, 'indexVisitor'])->name('visitor.dashboard');
        Route::post('/visitor/loans', [WebViewController::class, 'borrowItem'])->name('visitor.borrow');
        Route::post('/visitor/loans/{id}/return', [WebViewController::class, 'returnItem'])->name('visitor.return');
    });

    // ── Karyawan / Admin Routes ────────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', [WebViewController::class, 'indexAdmin'])->name('admin.dashboard');
        Route::post('/admin/items', [WebViewController::class, 'storeItem'])->name('admin.items.store');
        Route::post('/admin/items/{id}/restock', [WebViewController::class, 'restockItem'])->name('admin.items.restock');
        Route::post('/admin/items/{id}/delete', [WebViewController::class, 'deleteItem'])->name('admin.items.delete');
    });
});
