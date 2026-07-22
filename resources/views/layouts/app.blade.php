<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Restoran Dusun Mahkota') - Sistem Pemesanan QR & Reservasi</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @yield('styles')
</head>
<body class="h-full flex flex-col text-slate-800 antialiased selection:bg-orange-500 selection:text-white">
    
    <!-- Navbar / Header -->
    <header class="sticky top-0 z-40 w-full border-b border-slate-200/80 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 group">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-orange-500 to-amber-500 text-white shadow-md shadow-orange-500/20 group-hover:scale-105 transition-transform duration-200">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                    Dusun Mahkota
                </span>
            </a>

            <!-- Nav Links -->
            <nav class="hidden md:flex items-center gap-6">
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-orange-600 transition">Kembali ke Panel Admin</a>
                    @elseif(Auth::user()->role === 'kasir')
                        <a href="{{ route('kasir.dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-orange-600 transition">Kembali ke Panel Kasir</a>
                    @else
                        <a href="{{ route('pelanggan.dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-orange-600 transition">Pesanan Saya</a>
                        <a href="{{ route('pelanggan.preorder.create') }}" class="text-sm font-medium text-slate-600 hover:text-orange-600 transition">Pre-Order</a>
                        <a href="/reservasi" class="text-sm font-medium text-slate-600 hover:text-orange-600 transition">Reservasi Event</a>
                    @endif
                @else
                    <a href="/menu" class="text-sm font-medium text-slate-600 hover:text-orange-600 transition">Lihat Menu</a>
                    <a href="/reservasi" class="text-sm font-medium text-slate-600 hover:text-orange-600 transition">Jadwal Kalender</a>
                @endauth
            </nav>

            <!-- User Menu -->
            <div class="flex items-center gap-4">
                @auth
                    <div class="hidden sm:flex flex-col text-right">
                        <span class="text-xs font-semibold text-orange-600 uppercase tracking-wider">{{ Auth::user()->role }}</span>
                        <span class="text-sm font-medium text-slate-900">{{ Auth::user()->nama }}</span>
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition shadow-sm">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-orange-600 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="inline-flex h-9 items-center justify-center rounded-lg bg-orange-600 px-4 text-sm font-semibold text-white hover:bg-orange-500 transition shadow-sm shadow-orange-500/10">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            
            <!-- Session Messages -->
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-emerald-100 bg-emerald-50 p-4 text-emerald-800 shadow-sm flex items-center gap-3">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-xl border border-rose-100 bg-rose-50 p-4 text-rose-800 shadow-sm flex items-center gap-3">
                    <svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 text-center text-sm text-slate-500">
            &copy; {{ date('Y') }} Restoran & Cafe Dusun Mahkota. Hak Cipta Dilindungi.
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
