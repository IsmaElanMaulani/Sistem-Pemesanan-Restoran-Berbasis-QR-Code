@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Halo, {{ Auth::user()->nama }}!</h1>
            <p class="text-sm text-slate-500 mt-1">Selamat datang di portal pemesanan Dusun Mahkota.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('pelanggan.menu') }}" 
                class="inline-flex h-10 items-center justify-center rounded-xl bg-orange-600 px-4 text-sm font-semibold text-white hover:bg-orange-500 transition shadow-sm shadow-orange-500/10">
                Pesan Dine-In
            </a>
            <a href="{{ route('pelanggan.preorder.create') }}" 
                class="inline-flex h-10 items-center justify-center rounded-xl bg-indigo-600 px-4 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-sm">
                Buat Pre-Order
            </a>
        </div>
    </div>

    <!-- Active Table Status -->
    @if(session('active_meja_no'))
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-4 text-emerald-800 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="flex h-3.5 w-3.5 items-center justify-center rounded-full bg-emerald-500 ring-4 ring-emerald-100 animate-pulse"></span>
                <div>
                    <p class="text-sm font-bold">Meja Aktif Terdeteksi: {{ session('active_meja_no') }}</p>
                    <p class="text-xs text-emerald-600 mt-0.5">Sistem akan otomatis merekam pesanan Anda pada meja ini.</p>
                </div>
            </div>
            <a href="{{ route('pelanggan.menu') }}" class="text-xs font-bold text-emerald-800 hover:underline">Lihat Menu Meja &rarr;</a>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Dine-in History -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
            <h3 class="text-lg font-bold text-slate-900">Riwayat Pesanan Dine-In</h3>
            @if($recentOrders->isEmpty())
                <p class="text-slate-500 text-sm py-6 text-center">Belum ada riwayat pesanan dine-in.</p>
            @else
                <div class="space-y-4 divide-y divide-slate-100">
                    @foreach($recentOrders as $order)
                        <div class="flex items-center justify-between pt-4 first:pt-0">
                            <div>
                                <a href="{{ route('pelanggan.track-order', $order->kode_pesanan) }}" class="font-bold text-slate-900 hover:text-orange-600 transition text-sm">
                                    {{ $order->kode_pesanan }}
                                </a>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $order->meja->no_meja }} &bull; {{ $order->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="block font-bold text-sm text-slate-900">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                                @if($order->status === 'menunggu')
                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-2xs font-medium text-amber-800">Menunggu</span>
                                    <a href="{{ route('payment.pay', ['type' => 'dine-in', 'id' => $order->id]) }}" class="block text-2xs font-bold text-orange-600 hover:underline mt-0.5">Bayar Digital</a>
                                @elseif($order->status === 'diproses')
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-2xs font-medium text-blue-800">Diproses</span>
                                    <a href="{{ route('payment.pay', ['type' => 'dine-in', 'id' => $order->id]) }}" class="block text-2xs font-bold text-orange-600 hover:underline mt-0.5">Bayar Digital</a>
                                @elseif($order->status === 'selesai')
                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-0.5 text-2xs font-medium text-indigo-800">Selesai</span>
                                    <a href="{{ route('payment.pay', ['type' => 'dine-in', 'id' => $order->id]) }}" class="block text-2xs font-bold text-orange-600 hover:underline mt-0.5">Bayar Digital</a>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-2xs font-medium text-emerald-800">Dibayar</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Pre-order History -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
            <h3 class="text-lg font-bold text-slate-900">Booking Pre-Order</h3>
            @if($recentPrepreorders = $recentPreorders->isEmpty())
                <p class="text-slate-500 text-sm py-6 text-center">Belum ada booking pre-order.</p>
            @else
                <div class="space-y-4 divide-y divide-slate-100">
                    @foreach($recentPreorders as $po)
                        <div class="flex items-center justify-between pt-4 first:pt-0">
                            <div>
                                <span class="font-bold text-slate-900 text-sm select-all">
                                    {{ $po->kode_booking }}
                                </span>
                                <p class="text-xs text-slate-400 mt-0.5">Jadwal Tiba: {{ $po->jadwal_kedatangan->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="block font-bold text-sm text-slate-900">Rp{{ number_format($po->total, 0, ',', '.') }}</span>
                                @if($po->status === 'menunggu')
                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-2xs font-medium text-amber-800">Menunggu</span>
                                    @if(!$po->pembayaran || $po->pembayaran->status !== 'lunas')
                                        <a href="{{ route('payment.pay', ['type' => 'pre-order', 'id' => $po->id]) }}" class="block text-2xs font-bold text-indigo-600 hover:underline mt-0.5">Bayar Digital</a>
                                    @else
                                        <span class="block text-3xs font-bold text-emerald-600 uppercase tracking-widest mt-0.5">Lunas</span>
                                    @endif
                                @elseif($po->status === 'checkin')
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-2xs font-medium text-emerald-800">Check-In</span>
                                    @if($po->pembayaran && $po->pembayaran->status === 'lunas')
                                        <span class="block text-3xs font-bold text-emerald-600 uppercase tracking-widest mt-0.5">Lunas</span>
                                    @endif
                                @elseif($po->status === 'diproses')
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-2xs font-medium text-blue-800">Diproses Dapur</span>
                                @elseif($po->status === 'selesai')
                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-0.5 text-2xs font-medium text-indigo-800">Selesai</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-2xs font-medium text-slate-600">Batal</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
