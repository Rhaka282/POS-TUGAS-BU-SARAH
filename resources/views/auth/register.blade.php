@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-8">
    <div class="w-full max-w-md">

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex p-4 rounded-2xl bg-gradient-to-tr from-blue-500 to-violet-500 shadow-2xl shadow-blue-500/30 mb-4">
                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold text-white">Buat Akun Baru</h1>
            <p class="mt-2 text-slate-400">Daftar sebagai Pengunjung atau Karyawan</p>
        </div>

        <!-- Card Form -->
        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 backdrop-blur-sm p-8 shadow-2xl">

            <!-- Errors -->
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl border border-rose-500/30 bg-rose-950/40 text-rose-300 text-sm space-y-1">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" /></svg>
                        Perhatikan kesalahan berikut:
                    </div>
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
                @csrf

                <!-- Nama -->
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                        class="w-full px-4 py-3 rounded-xl bg-slate-800/80 border @error('name') border-rose-500 @else border-slate-700 @enderror text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-colors"
                        placeholder="Nama lengkap Anda">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                        class="w-full px-4 py-3 rounded-xl bg-slate-800/80 border @error('email') border-rose-500 @else border-slate-700 @enderror text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-colors"
                        placeholder="email@example.com">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                        class="w-full px-4 py-3 rounded-xl bg-slate-800/80 border @error('password') border-rose-500 @else border-slate-700 @enderror text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-colors"
                        placeholder="Minimal 6 karakter">
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-2">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                        class="w-full px-4 py-3 rounded-xl bg-slate-800/80 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-colors"
                        placeholder="Ulangi password">
                </div>

                <!-- Pilih Peran -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-3">Daftar Sebagai</label>
                    <div class="grid grid-cols-2 gap-3">

                        <!-- Pengunjung -->
                        <label for="role_pengunjung" class="relative cursor-pointer">
                            <input id="role_pengunjung" name="role" type="radio" value="pengunjung"
                                class="peer sr-only" {{ old('role', 'pengunjung') === 'pengunjung' ? 'checked' : '' }}>
                            <div class="p-4 rounded-xl border-2 border-slate-700 bg-slate-800/50 text-center transition-all
                                peer-checked:border-rose-500 peer-checked:bg-rose-500/10 peer-checked:shadow-lg peer-checked:shadow-rose-500/10
                                hover:border-slate-600">
                                <svg class="h-7 w-7 mx-auto mb-2 text-slate-400 peer-checked:text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                <p class="text-sm font-semibold text-slate-300">Pengunjung</p>
                                <p class="text-xs text-slate-500 mt-0.5">Meminjam barang</p>
                            </div>
                        </label>

                        <!-- Karyawan -->
                        <label for="role_admin" class="relative cursor-pointer">
                            <input id="role_admin" name="role" type="radio" value="admin"
                                class="peer sr-only" {{ old('role') === 'admin' ? 'checked' : '' }}>
                            <div class="p-4 rounded-xl border-2 border-slate-700 bg-slate-800/50 text-center transition-all
                                peer-checked:border-blue-500 peer-checked:bg-blue-500/10 peer-checked:shadow-lg peer-checked:shadow-blue-500/10
                                hover:border-slate-600">
                                <svg class="h-7 w-7 mx-auto mb-2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                                </svg>
                                <p class="text-sm font-semibold text-slate-300">Karyawan</p>
                                <p class="text-xs text-slate-500 mt-0.5">Kelola stok & laporan</p>
                            </div>
                        </label>

                    </div>
                    @error('role')
                        <p class="text-rose-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-violet-600 hover:from-blue-500 hover:to-violet-500 text-white font-semibold transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/25 hover:-translate-y-0.5 active:translate-y-0">
                    Buat Akun
                </button>
            </form>

            <p class="text-center text-sm text-slate-500 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 font-medium transition-colors">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
