<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminLoanReportController;
use App\Http\Controllers\VisitorLoanController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route Laporan Bulanan untuk Admin
Route::get('/admin/loans/report', [AdminLoanReportController::class, 'monthlyReport']);

// Route Peminjaman & Pengembalian untuk Pengunjung
Route::post('/loans', [VisitorLoanController::class, 'borrowItem']);
Route::post('/loans/{id}/return', [VisitorLoanController::class, 'returnItem']);
