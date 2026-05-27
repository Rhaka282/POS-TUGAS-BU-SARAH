@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-white">Dashboard Karyawan 🗂️</h1>
            <p class="text-slate-400 mt-1">Kelola stok barang dan lihat laporan peminjaman bulan ini.</p>
        </div>
        <!-- Stats Pills -->
        <div class="flex items-center gap-3">
            <div class="px-4 py-2 rounded-xl border border-amber-500/20 bg-amber-500/5 text-center">
                <p class="text-2xl font-bold text-amber-400">{{ $totalPinjam }}</p>
                <p class="text-xs text-slate-400">Dipinjam</p>
            </div>
            <div class="px-4 py-2 rounded-xl border border-emerald-500/20 bg-emerald-500/5 text-center">
                <p class="text-2xl font-bold text-emerald-400">{{ $totalKembali }}</p>
                <p class="text-xs text-slate-400">Dikembalikan</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-5 gap-8">

        <!-- ══ KOLOM KIRI (2/5): Tambah Barang & Kelola Stok ═══════════════════ -->
        <div class="xl:col-span-2 space-y-6">

            <!-- Form Tambah Barang -->
            <div class="rounded-2xl border border-slate-800 bg-slate-900/50 p-6">
                <h2 class="text-base font-bold text-slate-200 mb-5 flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-blue-500/10 text-blue-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    </span>
                    Tambah Barang Baru
                </h2>
                <form method="POST" action="{{ route('admin.items.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1.5">Nama Barang</label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required
                            class="w-full px-3 py-2.5 rounded-lg bg-slate-800 border @error('nama_barang') border-rose-500 @else border-slate-700 @enderror text-white text-sm placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-colors"
                            placeholder="Contoh: Laptop ASUS ROG">
                        @error('nama_barang') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1.5">Kode Barang</label>
                        <input type="text" name="kode_barang" value="{{ old('kode_barang') }}" required
                            class="w-full px-3 py-2.5 rounded-lg bg-slate-800 border @error('kode_barang') border-rose-500 @else border-slate-700 @enderror text-white text-sm placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-colors"
                            placeholder="Contoh: LP-ASUS-001">
                        @error('kode_barang') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1.5">Stok Awal</label>
                        <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required
                            class="w-full px-3 py-2.5 rounded-lg bg-slate-800 border @error('stok') border-rose-500 @else border-slate-700 @enderror text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 transition-colors">
                        @error('stok') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit"
                        class="w-full py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-violet-600 hover:from-blue-500 hover:to-violet-500 text-white text-sm font-semibold transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-blue-500/20">
                        Tambah Barang
                    </button>
                </form>
            </div>

            <!-- Kelola Stok Barang -->
            <div class="rounded-2xl border border-slate-800 bg-slate-900/50 p-6">
                <h2 class="text-base font-bold text-slate-200 mb-5 flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-rose-500/10 text-rose-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 8.485-7.5 11.9-7.5 11.9s-7.5-3.415-7.5-11.9a7.5 7.5 0 1115 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5z" /></svg>
                    </span>
                    Kelola Stok & Restock
                </h2>

                @if ($items->isEmpty())
                    <p class="text-center text-slate-500 text-sm py-6">Belum ada barang. Tambahkan di atas.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($items as $item)
                        <div class="rounded-xl border border-slate-800 bg-slate-800/40 p-3">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <p class="text-sm font-semibold text-slate-200">{{ $item->nama_barang }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->kode_barang }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                        {{ $item->stok > 5 ? 'bg-emerald-500/10 text-emerald-400' : ($item->stok > 0 ? 'bg-amber-500/10 text-amber-400' : 'bg-rose-500/10 text-rose-400') }}">
                                        Stok: {{ $item->stok }}
                                    </span>
                                    <!-- Hapus -->
                                    <form method="POST" action="{{ route('admin.items.delete', $item->id) }}" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                        @csrf
                                        <button type="submit" class="p-1 rounded-lg text-slate-600 hover:text-rose-400 hover:bg-rose-500/10 transition-colors" title="Hapus">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <!-- Quick Restock Buttons -->
                            <div class="flex items-center gap-2">
                                @foreach ([1, 5, 10] as $qty)
                                    <form method="POST" action="{{ route('admin.items.restock', $item->id) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="jumlah_stok" value="{{ $qty }}">
                                        <button type="submit"
                                            class="px-2.5 py-1 rounded-lg bg-slate-700 hover:bg-blue-600 text-slate-300 hover:text-white text-xs font-semibold transition-all hover:shadow-md">
                                            +{{ $qty }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- ══ KOLOM KANAN (3/5): Laporan Bulanan ═══════════════════════════════ -->
        <div class="xl:col-span-3">
            <div class="rounded-2xl border border-slate-800 bg-slate-900/50 p-6 h-full">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-base font-bold text-slate-200 flex items-center gap-2">
                        <span class="p-1.5 rounded-lg bg-violet-500/10 text-violet-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                        </span>
                        Laporan Peminjaman Bulan Ini
                    </h2>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-violet-500/10 text-violet-400 border border-violet-500/20">
                        {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                    </span>
                </div>

                @if ($loansReport->isEmpty())
                    <div class="flex flex-col items-center justify-center py-20 text-slate-500">
                        <svg class="h-14 w-14 mb-4 text-slate-700" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                        <p class="font-medium">Tidak ada peminjaman bulan ini</p>
                        <p class="text-sm mt-1">Data akan muncul setelah ada pengunjung yang meminjam barang.</p>
                    </div>
                @else
                    <div class="overflow-x-auto -mx-1">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs text-slate-500 border-b border-slate-800">
                                    <th class="pb-3 font-medium px-1">Pengunjung</th>
                                    <th class="pb-3 font-medium px-1">Barang</th>
                                    <th class="pb-3 font-medium px-1">Tgl Pinjam</th>
                                    <th class="pb-3 font-medium px-1">Tgl Kembali</th>
                                    <th class="pb-3 font-medium px-1">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/60">
                                @foreach ($loansReport as $loan)
                                    <tr class="hover:bg-slate-800/30 transition-colors">
                                        <td class="py-3 px-1">
                                            <p class="font-medium text-slate-300">{{ $loan->user->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $loan->user->email }}</p>
                                        </td>
                                        <td class="py-3 px-1">
                                            <p class="text-slate-300">{{ $loan->item->nama_barang }}</p>
                                            <p class="text-xs text-slate-500">{{ $loan->item->kode_barang }}</p>
                                        </td>
                                        <td class="py-3 px-1 text-slate-400 text-xs whitespace-nowrap">
                                            {{ $loan->tanggal_pinjam->format('d M Y') }}
                                        </td>
                                        <td class="py-3 px-1 text-slate-400 text-xs whitespace-nowrap">
                                            {{ $loan->tanggal_kembali ? $loan->tanggal_kembali->format('d M Y') : '—' }}
                                        </td>
                                        <td class="py-3 px-1">
                                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                                {{ $loan->status === 'dipinjam' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' :
                                                   ($loan->status === 'kembali' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' :
                                                   'bg-rose-500/10 text-rose-400 border border-rose-500/20') }}">
                                                {{ ucfirst($loan->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
