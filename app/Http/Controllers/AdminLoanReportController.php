<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Loan;
use Carbon\Carbon;

class AdminLoanReportController extends Controller
{
    /**
     * Menampilkan laporan peminjaman barang untuk "Bulan Ini" (bulan berjalan).
     */
    public function monthlyReport(Request $request)
    {
        // Mendapatkan bulan dan tahun berjalan saat ini
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Query data peminjaman di bulan berjalan dengan Eager Loading
        $loans = Loan::with(['user', 'item'])
            ->whereMonth('tanggal_pinjam', $currentMonth)
            ->whereYear('tanggal_pinjam', $currentYear)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Laporan peminjaman barang untuk bulan berjalan berhasil diambil.',
            'meta' => [
                'periode' => Carbon::now()->translatedFormat('F Y'),
                'total_peminjaman' => $loans->count(),
            ],
            'data' => $loans
        ]);
    }
}
