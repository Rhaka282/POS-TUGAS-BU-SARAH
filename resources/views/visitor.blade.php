@extends('layouts.app')

@section('title', 'Dashboard Pengunjung')

@section('content')
<div class="space-y-8">

    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-white">Halo, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-slate-400 mt-1">Silakan pilih barang yang ingin Anda pinjam.</p>
        </div>
        <div class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-800 border border-slate-700 text-sm text-slate-400">
            <svg class="h-4 w-4 text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
            </svg>
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

        <!-- ══ KOLOM KIRI: Daftar Barang ══════════════════════════════════════ -->
        <section>
            <h2 class="text-lg font-bold text-slate-200 mb-4 flex items-center gap-2">
                <span class="p-1.5 rounded-lg bg-rose-500/10 text-rose-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                </span>
                Daftar Barang Tersedia
            </h2>

            @if ($items->isEmpty())
                <div class="text-center py-16 rounded-xl border border-dashed border-slate-700 text-slate-500">
                    <svg class="h-12 w-12 mx-auto mb-3 text-slate-700" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                    <p class="font-medium">Belum ada barang tersedia</p>
                    <p class="text-sm mt-1">Hubungi karyawan untuk menambahkan barang.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($items as $item)
                        <div class="rounded-xl border {{ $item->stok > 0 ? 'border-slate-800 bg-slate-900/50' : 'border-slate-800 bg-slate-950/60 opacity-70' }} p-4 flex items-center justify-between gap-4 transition-all hover:border-slate-700">

                            <!-- Info Barang -->
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="p-2.5 rounded-lg {{ $item->stok > 0 ? 'bg-rose-500/10 text-rose-400' : 'bg-slate-800 text-slate-600' }} flex-shrink-0">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-200 truncate">{{ $item->nama_barang }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $item->kode_barang }}</p>
                                </div>
                            </div>

                            <!-- Stok & Aksi -->
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $item->stok > 5 ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : ($item->stok > 0 ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'bg-slate-800 text-slate-500 border border-slate-700') }}">
                                    {{ $item->stok > 0 ? 'Stok: ' . $item->stok : 'Habis' }}
                                </span>

                                @if ($item->stok > 0)
                                    <form method="POST" action="{{ route('visitor.borrow') }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                                        <input type="hidden" name="tanggal_pinjam" value="{{ now()->toDateString() }}">
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-xs font-semibold transition-all hover:shadow-md hover:shadow-rose-500/20 active:scale-95">
                                            Pinjam
                                        </button>
                                    </form>
                                @else
                                    <span class="px-3 py-1.5 rounded-lg bg-slate-800 text-slate-600 text-xs font-semibold cursor-not-allowed">
                                        Pinjam
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- ══ KOLOM KANAN: Riwayat Peminjaman ════════════════════════════════ -->
        <section>
            <h2 class="text-lg font-bold text-slate-200 mb-4 flex items-center gap-2">
                <span class="p-1.5 rounded-lg bg-blue-500/10 text-blue-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                </span>
                Riwayat Peminjaman Saya
            </h2>

            @if ($loans->isEmpty())
                <div class="text-center py-16 rounded-xl border border-dashed border-slate-700 text-slate-500">
                    <svg class="h-12 w-12 mx-auto mb-3 text-slate-700" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                    <p class="font-medium">Belum ada riwayat peminjaman</p>
                    <p class="text-sm mt-1">Pinjam barang dari daftar di sebelah kiri.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($loans as $loan)
                        <div class="rounded-xl border {{ $loan->status === 'dipinjam' ? 'border-amber-500/30 bg-amber-950/20' : 'border-slate-800 bg-slate-900/30' }} p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-200 truncate">{{ $loan->item->nama_barang }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $loan->item->kode_barang }}</p>
                                    <div class="flex flex-wrap items-center gap-3 mt-2 text-xs text-slate-400">
                                        <span>📅 Pinjam: {{ $loan->tanggal_pinjam->format('d M Y') }}</span>
                                        @if ($loan->tanggal_kembali)
                                            <span>✅ Kembali: {{ $loan->tanggal_kembali->format('d M Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex flex-col items-end gap-2 flex-shrink-0">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                        {{ $loan->status === 'dipinjam' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' :
                                           ($loan->status === 'kembali' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' :
                                           'bg-rose-500/10 text-rose-400 border border-rose-500/20') }}">
                                        {{ ucfirst($loan->status) }}
                                    </span>
                                    @if ($loan->status === 'dipinjam')
                                        <form method="POST" action="{{ route('visitor.return', $loan->id) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-semibold transition-all hover:shadow-md hover:shadow-emerald-500/20 active:scale-95">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
