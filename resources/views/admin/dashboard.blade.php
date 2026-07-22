@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Dashboard Admin</h1>
            <p class="mt-1 text-slate-500">Kelola menu, meja, kategori, dan pantau aktivitas restoran.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-5">
        <!-- Stat Card 1 -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex items-center gap-5">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </span>
            <div>
                <p class="text-sm font-semibold tracking-wide text-slate-500 uppercase">Total Menu</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalMenu }}</p>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex items-center gap-5">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </span>
            <div>
                <p class="text-sm font-semibold tracking-wide text-slate-500 uppercase">Meja & QR Code</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalMeja }}</p>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex items-center gap-5">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </span>
            <div>
                <p class="text-sm font-semibold tracking-wide text-slate-500 uppercase">Reservasi Baru</p>
                <p class="text-2xl font-bold text-slate-900">{{ $totalReservasi }}</p>
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex items-center gap-5">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <div>
                <p class="text-sm font-semibold tracking-wide text-slate-500 uppercase">Sales Hari Ini</p>
                <p class="text-2xl font-bold text-slate-900">Rp{{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Stat Card 5 -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex items-center gap-5">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </span>
            <div>
                <p class="text-sm font-semibold tracking-wide text-slate-500 uppercase">Omzet Kumulatif</p>
                <p class="text-2xl font-bold text-slate-900">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Main Content Split Grid -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Meja Status Card -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Status Meja</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">Tersedia</span>
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800">{{ $mejaTersedia }}</span>
                </div>
                <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                    <span class="text-sm text-slate-500">Terpakai (Pelanggan Dine-in)</span>
                    <span class="inline-flex items-center rounded-full bg-orange-50 px-2.5 py-0.5 text-xs font-medium text-orange-800">{{ $mejaTerpakai }}</span>
                </div>
            </div>
        </div>

        <!-- Recent Orders Card -->
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Aktivitas Pesanan Terbaru</h3>
            @if($recentOrders->isEmpty())
                <p class="text-slate-500 text-sm text-center py-6">Belum ada pesanan masuk.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Meja</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Total</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentOrders as $order)
                                <tr class="text-sm text-slate-700">
                                    <td class="px-4 py-3 font-semibold">{{ $order->kode_pesanan }}</td>
                                    <td class="px-4 py-3">{{ $order->meja->no_meja }}</td>
                                    <td class="px-4 py-3">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        @if($order->status === 'menunggu')
                                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800">Menunggu</span>
                                        @elseif($order->status === 'diproses')
                                            <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-800">Diproses</span>
                                        @elseif($order->status === 'selesai')
                                            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-800">Selesai</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800">Dibayar</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-400">{{ $order->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
