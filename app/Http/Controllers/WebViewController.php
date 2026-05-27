<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WebViewController extends Controller
{
    /** Halaman Pengunjung */
    public function indexVisitor()
    {
        $visitor = Auth::user();
        $items   = Item::all();
        $loans   = Loan::with('item')
                    ->where('user_id', $visitor->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
        return view('visitor', compact('items', 'loans', 'visitor'));
    }

    /** Halaman Admin/Karyawan */
    public function indexAdmin()
    {
        $items        = Item::withCount('loans')->get();
        $currentMonth = Carbon::now()->month;
        $currentYear  = Carbon::now()->year;
        $loansReport  = Loan::with(['user', 'item'])
                        ->whereMonth('tanggal_pinjam', $currentMonth)
                        ->whereYear('tanggal_pinjam', $currentYear)
                        ->orderBy('tanggal_pinjam', 'desc')
                        ->get();
        $totalPinjam  = $loansReport->where('status', 'dipinjam')->count();
        $totalKembali = $loansReport->where('status', 'kembali')->count();
        return view('admin', compact('items', 'loansReport', 'totalPinjam', 'totalKembali'));
    }

    /** Aksi Pinjam Barang */
    public function borrowItem(Request $request)
    {
        $request->validate([
            'item_id'       => 'required|exists:items,id',
            'tanggal_pinjam'=> 'required|date',
        ]);
        try {
            DB::transaction(function () use ($request) {
                $item = Item::where('id', $request->item_id)->lockForUpdate()->firstOrFail();
                if ($item->stok <= 0) throw new \Exception('Stok barang habis');
                Loan::create([
                    'user_id'       => Auth::id(),
                    'item_id'       => $request->item_id,
                    'tanggal_pinjam'=> $request->tanggal_pinjam,
                    'status'        => 'dipinjam',
                ]);
                $item->decrement('stok');
            });
            return redirect()->route('visitor.dashboard')->with('success', 'Barang berhasil dipinjam!');
        } catch (\Exception $e) {
            return redirect()->route('visitor.dashboard')->with('error', $e->getMessage() === 'Stok barang habis' ? 'Stok barang habis! Silakan pilih barang lain.' : 'Gagal meminjam: ' . $e->getMessage());
        }
    }

    /** Aksi Kembalikan Barang */
    public function returnItem($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $loan = Loan::where('id', $id)->where('user_id', Auth::id())->lockForUpdate()->firstOrFail();
                if ($loan->status === 'kembali') throw new \Exception('Barang sudah dikembalikan.');
                $loan->update(['status' => 'kembali', 'tanggal_kembali' => now()->toDateString()]);
                Item::find($loan->item_id)->increment('stok');
            });
            return redirect()->route('visitor.dashboard')->with('success', 'Barang berhasil dikembalikan!');
        } catch (\Exception $e) {
            return redirect()->route('visitor.dashboard')->with('error', $e->getMessage());
        }
    }

    /** Aksi Tambah Barang (Admin) */
    public function storeItem(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|unique:items,kode_barang|max:50',
            'stok'        => 'required|integer|min:0',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique'   => 'Kode barang sudah digunakan.',
            'stok.required'        => 'Stok awal wajib diisi.',
            'stok.min'             => 'Stok tidak boleh negatif.',
        ]);
        Item::create($request->only('nama_barang', 'kode_barang', 'stok'));
        return redirect()->route('admin.dashboard')->with('success', "Barang '{$request->nama_barang}' berhasil ditambahkan!");
    }

    /** Aksi Restock Barang (Admin) */
    public function restockItem(Request $request, $id)
    {
        $request->validate(['jumlah_stok' => 'required|integer|min:1']);
        $item = Item::findOrFail($id);
        $item->increment('stok', $request->jumlah_stok);
        return redirect()->route('admin.dashboard')->with('success', "Stok '{$item->nama_barang}' berhasil ditambah {$request->jumlah_stok} unit!");
    }

    /** Aksi Hapus Barang (Admin) */
    public function deleteItem($id)
    {
        $item = Item::findOrFail($id);
        $nama = $item->nama_barang;
        $item->delete();
        return redirect()->route('admin.dashboard')->with('success', "Barang '{$nama}' berhasil dihapus.");
    }
}
