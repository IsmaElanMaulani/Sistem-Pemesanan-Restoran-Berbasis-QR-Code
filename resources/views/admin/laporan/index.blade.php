@extends('layouts.admin')

@section('title', 'Admin - Laporan Penjualan')

@section('styles')
<style>
    /* CSS Print Optimization for direct PDF download */
    @media print {
        header, nav, form, .no-print {
            display: none !important;
        }
        body {
            background-color: #ffffff;
            color: #000000;
            padding: 0;
            margin: 0;
        }
        .print-container {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
    }
</style>
@endsection

@section('content')
<div class="space-y-8 print-container">
    
    <!-- Header (No Print options) -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-slate-100 pb-5 no-print">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Laporan Penjualan</h1>
            <p class="mt-1 text-slate-500">Analisis keuangan dan ekspor transaksi penjualan restoran Dusun Mahkota.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="window.print()" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Cetak / Simpan PDF
            </button>
            <a href="{{ route('admin.laporan.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
                class="inline-flex h-10 items-center justify-center rounded-xl bg-orange-600 px-4 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
                Ekspor Excel (CSV)
            </a>
        </div>
    </div>

    <!-- Print-only Title Header -->
    <div class="hidden print:block text-center border-b-2 border-slate-900 pb-5">
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">DUSUN MAHKOTA RESTORAN & CAFE</h1>
        <p class="text-sm text-slate-600 mt-1">Laporan Ringkasan Transaksi Penjualan</p>
        <p class="text-xs text-slate-500 mt-1">Periode: {{ date('d M Y', strtotime($startDate)) }} s/d {{ date('d M Y', strtotime($endDate)) }}</p>
    </div>

    <!-- Filter Form (No Print) -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm no-print">
        <form action="{{ route('admin.laporan') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label for="start_date" class="block text-sm font-medium text-slate-700">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                    class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium text-slate-700">Tanggal Selesai</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                    class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
            </div>
            <div>
                <button type="submit" class="w-full inline-flex h-11 items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                    Filter Laporan
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card Total -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Total Pendapatan Bersih</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1 font-medium">Dari seluruh transaksi terbayar.</p>
        </div>
        <!-- Card Tunai -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Total Pembayaran Tunai (Cash)</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">Rp{{ number_format($totalTunai, 0, ',', '.') }}</p>
            <p class="text-xs text-emerald-600 mt-1 font-semibold flex items-center gap-1">
                <span>{{ $totalPendapatan > 0 ? round(($totalTunai / $totalPendapatan) * 100) : 0 }}%</span>
                <span class="text-slate-400 font-normal">kontribusi tunai.</span>
            </p>
        </div>
        <!-- Card Digital -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Total Pembayaran Digital</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">Rp{{ number_format($totalDigital, 0, ',', '.') }}</p>
            <p class="text-xs text-orange-600 mt-1 font-semibold flex items-center gap-1">
                <span>{{ $totalPendapatan > 0 ? round(($totalDigital / $totalPendapatan) * 100) : 0 }}%</span>
                <span class="text-slate-400 font-normal">via Midtrans (Gopay/QRIS).</span>
            </p>
        </div>
    </div>

    <!-- Data Table -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm overflow-hidden space-y-4">
        <h3 class="text-lg font-bold text-slate-900 print:hidden">Detail Riwayat Pembayaran</h3>
        
        @if($payments->isEmpty())
            <p class="text-slate-500 text-sm text-center py-6">Tidak ada catatan pembayaran dalam periode ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal Bayar</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">ID / Kode</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Layanan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Metode</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($payments as $pay)
                            @php
                                $type = 'Dine-In';
                                $code = '-';
                                if ($pay->paymentable_type === \App\Models\Pesanan::class) {
                                    $type = 'Dine-In';
                                    $code = $pay->paymentable ? $pay->paymentable->kode_pesanan : 'Dine-In';
                                } elseif ($pay->paymentable_type === \App\Models\PreOrder::class) {
                                    $type = 'Pre-Order';
                                    $code = $pay->paymentable ? $pay->paymentable->kode_booking : 'Pre-Order';
                                } elseif ($pay->paymentable_type === \App\Models\Reservasi::class) {
                                    $type = 'Reservasi Event';
                                    $code = 'RES-' . $pay->paymentable_id;
                                }
                            @endphp
                            <tr class="text-sm text-slate-700 hover:bg-slate-50/50 transition">
                                <td class="px-4 py-4 text-slate-500">{{ $pay->tanggal_bayar->format('d M Y H:i') }}</td>
                                <td class="px-4 py-4 font-bold text-slate-900">{{ $code }}</td>
                                <td class="px-4 py-4 text-slate-600 font-semibold">{{ $type }}</td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium border uppercase"
                                        :class="'{{ $pay->metode }}' === 'tunai' ? 'bg-emerald-50 text-emerald-800 border-emerald-100' : 'bg-orange-50 text-orange-800 border-orange-100'">
                                        {{ $pay->metode }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-right font-bold text-slate-900">Rp{{ number_format($pay->nominal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination (No Print) -->
            <div class="pt-4 border-t border-slate-100 no-print">
                {{ $payments->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
