@extends('layouts.app')

@section('title', 'Selamat Datang')

@section('content')
<div class="flex flex-col items-center justify-center py-12 text-center">
    <!-- Hero Header -->
    <div class="max-w-3xl mb-16 space-y-4">
        <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-200 to-slate-500 bg-clip-text text-transparent">
            Sistem Manajemen Peminjaman Barang
        </h1>
        <p class="text-lg text-slate-400 max-w-xl mx-auto">
            Platform modern untuk melacak stok, mengelola transaksi peminjaman barang, dan melihat laporan secara efisien.
        </p>
    </div>

    <!-- Role Selection Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-4xl px-4">
        
        <!-- Visitor Card -->
        <a href="{{ url('/visitor') }}" class="group relative rounded-2xl border border-slate-800 bg-slate-900/40 p-8 text-left transition-all duration-300 hover:border-slate-700 hover:bg-slate-900/60 hover:-translate-y-1 hover:shadow-2xl hover:shadow-rose-500/5 backdrop-blur-sm overflow-hidden">
            <!-- Glow effect -->
            <div class="absolute inset-0 bg-gradient-to-tr from-rose-500/10 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="flex items-center gap-4 mb-4">
                <span class="p-3 rounded-xl bg-rose-500/10 text-rose-400 group-hover:scale-110 transition-transform">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </span>
                <h3 class="text-2xl font-bold text-slate-100 group-hover:text-rose-400 transition-colors">Aktor Pengunjung</h3>
            </div>
            <p class="text-slate-400 leading-relaxed mb-6">
                Lakukan simulasi sebagai pengunjung untuk meminjam barang yang tersedia dalam stok dan mengembalikan barang secara real-time.
            </p>
            <div class="flex items-center gap-2 text-sm font-semibold text-rose-400">
                Masuk Halaman Pengunjung
                <svg class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </div>
        </a>

        <!-- Admin Card -->
        <a href="{{ url('/admin') }}" class="group relative rounded-2xl border border-slate-800 bg-slate-900/40 p-8 text-left transition-all duration-300 hover:border-slate-700 hover:bg-slate-900/60 hover:-translate-y-1 hover:shadow-2xl hover:shadow-blue-500/5 backdrop-blur-sm overflow-hidden">
            <!-- Glow effect -->
            <div class="absolute inset-0 bg-gradient-to-tr from-blue-500/10 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="flex items-center gap-4 mb-4">
                <span class="p-3 rounded-xl bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                    </svg>
                </span>
                <h3 class="text-2xl font-bold text-slate-100 group-hover:text-blue-400 transition-colors">Aktor Admin</h3>
            </div>
            <p class="text-slate-400 leading-relaxed mb-6">
                Kelola stok barang (tambah & restock) dan akses laporan peminjaman yang difilter khusus periode "Bulan Ini" dengan cepat.
            </p>
            <div class="flex items-center gap-2 text-sm font-semibold text-blue-400">
                Masuk Dashboard Admin
                <svg class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </div>
        </a>

    </div>
</div>
@endsection
