@extends('layouts.admin')

@section('title', 'Admin - Kelola Reservasi Event')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Kelola Reservasi Event</h1>
        <p class="mt-1 text-slate-500">Konfirmasi pengajuan jadwal reservasi wedding & meeting restoran Dusun Mahkota.</p>
    </div>

    <!-- Table Card -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm overflow-hidden">
        @if($reservations->isEmpty())
            <p class="text-slate-500 text-sm text-center py-6">Belum ada pengajuan reservasi.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Pelanggan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Event</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal & Waktu</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tamu</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Paket</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Biaya</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($reservations as $res)
                            <tr class="text-sm text-slate-700 hover:bg-slate-50/50 transition">
                                <td class="px-4 py-4">
                                    <div class="font-semibold text-slate-900">{{ $res->user->nama }}</div>
                                    <div class="text-xs text-slate-400 font-semibold">{{ $res->user->no_hp ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium uppercase border"
                                        :class="'{{ $res->jenis_event }}' === 'wedding' ? 'bg-pink-50 text-pink-800 border-pink-100' : 'bg-blue-50 text-blue-800 border-blue-100'">
                                        {{ $res->jenis_event }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="font-medium text-slate-900">{{ $res->tanggal->format('d M Y') }}</div>
                                    <div class="text-xs text-slate-400 font-semibold">{{ substr($res->jam_mulai, 0, 5) }} - {{ substr($res->jam_selesai, 0, 5) }}</div>
                                </td>
                                <td class="px-4 py-4 text-slate-600 font-medium">{{ $res->jumlah_tamu }} Orang</td>
                                <td class="px-4 py-4 text-slate-600">{{ $res->paket }}</td>
                                <td class="px-4 py-4 font-bold text-slate-900">Rp{{ number_format($res->total_biaya, 0, ',', '.') }}</td>
                                <td class="px-4 py-4">
                                    @if($res->status === 'menunggu')
                                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800 border border-amber-100">Menunggu</span>
                                    @elseif($res->status === 'dikonfirmasi')
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800 border border-emerald-100">Dikonfirmasi</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-50 px-2.5 py-0.5 text-xs font-medium text-slate-600 border border-slate-100">Batal</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    @if($res->status === 'menunggu')
                                        <div class="flex gap-2">
                                            <form action="{{ route('admin.reservasi.confirm', $res->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-emerald-500 transition">
                                                    Konfirmasi
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.reservasi.cancel', $res->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-rose-500 transition"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?');">
                                                    Batalkan
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
