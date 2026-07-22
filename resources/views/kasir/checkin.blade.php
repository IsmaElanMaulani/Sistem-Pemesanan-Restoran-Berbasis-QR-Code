@extends('layouts.kasir')

@section('title', 'Verifikasi Check-in Pre-Order')

@section('content')
<div class="max-w-md mx-auto space-y-8">
    <div class="text-center">
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Verifikasi Check-In</h1>
        <p class="mt-2 text-sm text-slate-500">Masukkan kode booking pre-order pelanggan saat kedatangan.</p>
    </div>

    <div class="bg-white py-8 px-6 shadow-xl border border-slate-200/80 rounded-2xl">
        <form class="space-y-6" action="{{ route('kasir.checkin.store') }}" method="POST">
            @csrf

            <div>
                <label for="kode_booking" class="block text-sm font-semibold text-slate-700">
                    Kode Booking
                </label>
                <div class="mt-2">
                    <input id="kode_booking" name="kode_booking" type="text" placeholder="Contoh: BK-XXXXXX" required autocomplete="off"
                        value="{{ old('kode_booking') }}"
                        class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-950 placeholder-slate-400 font-mono text-center text-lg tracking-widest uppercase shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500">
                </div>
                @error('kode_booking')
                    <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit"
                    class="flex w-full justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-md hover:bg-indigo-500 transition">
                    Verifikasi & Check-In
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
