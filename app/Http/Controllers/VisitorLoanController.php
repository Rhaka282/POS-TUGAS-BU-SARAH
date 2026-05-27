<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Loan;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

class VisitorLoanController extends Controller
{
    /**
     * Memproses peminjaman barang oleh pengunjung.
     */
    public function borrowItem(Request $request)
    {
        // 1. Validasi Input Request
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'item_id' => 'required|exists:items,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        try {
            // Menggunakan database transaction
            $loan = DB::transaction(function () use ($request) {
                // Ambil data item dengan lockForUpdate untuk mencegah race condition
                $item = Item::where('id', $request->item_id)->lockForUpdate()->firstOrFail();

                // Validasi: Jika stok barang habis (0)
                if ($item->stok <= 0) {
                    throw new \Exception("Stok barang habis");
                }

                // Buat data di tabel loans
                $newLoan = Loan::create([
                    'user_id' => $request->user_id,
                    'item_id' => $request->item_id,
                    'tanggal_pinjam' => $request->tanggal_pinjam,
                    'status' => 'dipinjam',
                ]);

                // Kurangi (decrement) stok barang sebanyak 1
                $item->decrement('stok');

                return $newLoan;
            });

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman barang berhasil diproses.',
                'data' => $loan->load(['user', 'item']),
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() === 'Stok barang habis' ? 'Stok barang habis' : 'Terjadi kesalahan saat memproses peminjaman.',
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Memproses pengembalian barang yang dipinjam.
     */
    public function returnItem(Request $request, $id)
    {
        try {
            $loan = DB::transaction(function () use ($id) {
                // Ambil data loan dengan lockForUpdate untuk keamanan data
                $currentLoan = Loan::where('id', $id)->lockForUpdate()->firstOrFail();

                // Jika status sudah kembali, batalkan proses
                if ($currentLoan->status === 'kembali') {
                    throw new \Exception("Barang sudah pernah dikembalikan sebelumnya.");
                }

                // Ubah status loan menjadi 'kembali' dan isi tanggal_kembali dengan hari ini
                $currentLoan->update([
                    'status' => 'kembali',
                    'tanggal_kembali' => now()->toDateString(),
                ]);

                // Tambah (increment) kembali stok barang di tabel items sebanyak 1
                $item = Item::where('id', $currentLoan->item_id)->lockForUpdate()->firstOrFail();
                $item->increment('stok');

                return $currentLoan;
            });

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil dikembalikan, stok ter-update.',
                'data' => $loan->load(['user', 'item']),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
