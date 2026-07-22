@extends('layouts.app')

@section('title', 'Konfirmasi Pesanan')

@section('content')
<div class="max-w-3xl mx-auto space-y-8">
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Konfirmasi Pesanan</h1>
        <p class="mt-1 text-slate-500">Tinjau pesanan Anda sebelum dikirim ke antrean dapur.</p>
    </div>

    <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
        <!-- Rincian Pesanan -->
        <div class="md:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-6">
            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-4">Rincian Item</h3>
            <div class="divide-y divide-slate-100">
                @foreach($cart as $item)
                    <div class="flex justify-between py-4 first:pt-0 last:pb-0">
                        <div>
                            <p class="font-bold text-slate-900 text-sm">{{ $item['nama'] }}</p>
                            <p class="text-xs text-slate-400 font-semibold">{{ $item['qty'] }}x @ Rp{{ number_format($item['harga'], 0, ',', '.') }}</p>
                        </div>
                        <span class="font-bold text-sm text-slate-900">Rp{{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-slate-100 pt-4 flex justify-between items-center text-lg font-bold text-slate-900">
                <span>Total Biaya</span>
                <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Form Pemesanan -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-fit space-y-6">
            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-4">Info Pemesan</h3>
            
            <form action="{{ route('pelanggan.checkout.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-500">Lokasi Meja</label>
                    <div class="mt-1 font-bold text-slate-900 bg-slate-50 border border-slate-100 rounded-xl px-4 py-2.5">
                        {{ session('active_meja_no') }}
                    </div>
                </div>

                @guest
                    <div>
                        <label for="nama_guest" class="block text-sm font-medium text-slate-700">Nama Anda</label>
                        <input type="text" name="nama_guest" id="nama_guest" required placeholder="Masukkan nama Anda"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>
                @else
                    <div>
                        <label class="block text-sm font-medium text-slate-500">Nama Pelanggan</label>
                        <div class="mt-1 text-slate-900 font-semibold">
                            {{ Auth::user()->nama }}
                        </div>
                    </div>
                @endguest

                <div>
                    <label for="catatan" class="block text-sm font-medium text-slate-700">Catatan Tambahan (Opsional)</label>
                    <textarea name="catatan" id="catatan" rows="3" placeholder="Contoh: jangan pedas, sendok 2"
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm"></textarea>
                </div>

                <button type="submit"
                    class="w-full inline-flex h-11 items-center justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
                    Pesan Sekarang
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
