@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-8">
    <div class="w-full max-w-md">

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex p-4 rounded-2xl bg-gradient-to-tr from-rose-500 to-amber-500 shadow-2xl shadow-rose-500/30 mb-4">
                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold text-white">Masuk ke Akun</h1>
            <p class="mt-2 text-slate-400">Sistem Manajemen Peminjaman Barang</p>
        </div>

        <!-- Card Form -->
        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 backdrop-blur-sm p-8 shadow-2xl">

            <!-- Error -->
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl border border-rose-500/30 bg-rose-950/40 text-rose-300 text-sm">
                    <div class="flex items-center gap-2 mb-1 font-semibold">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" /></svg>
                        Gagal Login
                    </div>
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                        class="w-full px-4 py-3 rounded-xl bg-slate-800/80 border @error('email') border-rose-500 @else border-slate-700 @enderror text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-rose-500/50 focus:border-rose-500 transition-colors"
                        placeholder="karyawan@example.com">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="w-full px-4 py-3 rounded-xl bg-slate-800/80 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-rose-500/50 focus:border-rose-500 transition-colors"
                        placeholder="••••••••">
                </div>

                <!-- Remember Me -->
                <div class="flex items-center gap-3">
                    <input id="remember" name="remember" type="checkbox"
                        class="h-4 w-4 rounded border-slate-600 bg-slate-800 text-rose-500 focus:ring-rose-500/30">
                    <label for="remember" class="text-sm text-slate-400">Ingat saya</label>
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-500 hover:to-amber-500 text-white font-semibold transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/25 hover:-translate-y-0.5 active:translate-y-0">
                    Masuk
                </button>
            </form>

            <!-- Register link -->
            <p class="text-center text-sm text-slate-500 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-rose-400 hover:text-rose-300 font-medium transition-colors">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
