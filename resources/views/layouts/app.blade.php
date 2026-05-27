<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS Peminjaman') — Sistem Peminjaman Barang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        body {
            background-image:
                radial-gradient(circle at 10% 20%, rgba(244,63,94,0.07) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(59,130,246,0.07) 0%, transparent 45%);
            background-attachment: fixed;
        }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="border-b border-slate-800 bg-slate-900/70 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">

                <!-- Logo -->
                <a href="{{ Auth::check() ? (Auth::user()->role === 'admin' ? route('admin.dashboard') : route('visitor.dashboard')) : route('login') }}"
                   class="flex items-center gap-2 flex-shrink-0">
                    <span class="p-2 rounded-lg bg-gradient-to-tr from-rose-500 to-amber-500 text-white font-bold text-base shadow-lg shadow-rose-500/20">POS</span>
                    <span class="font-extrabold text-lg tracking-tight bg-gradient-to-r from-slate-100 to-slate-400 bg-clip-text text-transparent hidden sm:block">PinjamBarang</span>
                </a>

                <!-- Right side: User info + Logout / Login link -->
                <div class="flex items-center gap-3">
                    @auth
                        <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-sm">
                            <div class="h-6 w-6 rounded-full bg-gradient-to-tr from-rose-500 to-amber-500 flex items-center justify-center text-xs font-bold text-white">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="text-slate-300 font-medium">{{ Auth::user()->name }}</span>
                            <span class="px-1.5 py-0.5 rounded-md text-xs font-semibold {{ Auth::user()->role === 'admin' ? 'bg-blue-500/10 text-blue-400' : 'bg-rose-500/10 text-rose-400' }}">
                                {{ Auth::user()->role === 'admin' ? 'Karyawan' : 'Pengunjung' }}
                            </span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-700 text-slate-400 hover:text-rose-400 hover:border-rose-500/30 hover:bg-rose-500/5 text-sm transition-all">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg border border-slate-700 text-slate-400 hover:text-white hover:border-slate-600 text-sm transition-all">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg bg-gradient-to-r from-rose-600 to-rose-500 text-white text-sm font-semibold hover:from-rose-500 hover:to-amber-500 transition-all shadow-md shadow-rose-500/20">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

        <!-- Flash Success -->
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl border border-emerald-500/30 bg-emerald-950/40 text-emerald-300 flex items-start gap-3 shadow-lg shadow-emerald-950/20">
                <svg class="h-5 w-5 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Flash Error -->
        @if (session('error'))
            <div class="mb-6 p-4 rounded-xl border border-rose-500/30 bg-rose-950/40 text-rose-300 flex items-start gap-3 shadow-lg shadow-rose-950/20">
                <svg class="h-5 w-5 text-rose-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 bg-slate-950/60 py-5 text-center text-xs text-slate-600">
        <p>&copy; {{ date('Y') }} Sistem Manajemen Peminjaman Barang — Laravel 11</p>
    </footer>

</body>
</html>
