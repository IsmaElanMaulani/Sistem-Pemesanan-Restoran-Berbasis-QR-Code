@extends('layouts.app')

@section('title', 'Pelacakan Pesanan - ' . $order->kode_pesanan)

@section('content')
<div class="max-w-xl mx-auto space-y-8" x-data="tracker()" x-init="startPolling('{{ $order->kode_pesanan }}')">
    
    <!-- Top Card -->
    <div class="rounded-3xl bg-white border border-slate-200/80 p-6 shadow-sm text-center space-y-4">
        <p class="text-xs font-bold text-orange-600 uppercase tracking-widest">Pesanan Anda Sedang Diproses</p>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight" x-text="order.kode_pesanan">{{ $order->kode_pesanan }}</h1>
        <p class="text-sm text-slate-500" x-text="'Lokasi: ' + order.meja.no_meja">Lokasi: {{ $order->meja->no_meja }}</p>
    </div>

    <!-- Payment Status/Action Card -->
    @if($order->status !== 'dibayar')
        <div class="rounded-2xl border border-orange-100 bg-orange-50/50 p-6 shadow-sm flex flex-col items-center text-center gap-4">
            <div>
                <h4 class="font-bold text-slate-900 text-sm">Pembayaran Belum Diselesaikan</h4>
                <p class="text-xs text-slate-500 mt-1">Anda dapat melakukan pembayaran tunai di kasir atau membayar secara digital instan (QRIS / E-Wallet / Gopay) via Midtrans.</p>
            </div>
            <a href="{{ route('payment.pay', ['type' => 'dine-in', 'id' => $order->id]) }}" 
                class="w-full inline-flex h-10 items-center justify-center rounded-xl bg-orange-600 px-4 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
                Bayar Digital Sekarang (Midtrans)
            </a>
        </div>
    @else
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/50 p-6 shadow-sm flex flex-col items-center text-center gap-2">
            <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h4 class="font-bold text-emerald-800 text-sm">Pembayaran Terverifikasi (Lunas)</h4>
            <p class="text-xs text-emerald-600">Terima kasih atas pesanan Anda. Selamat menikmati hidangan!</p>
        </div>
    @endif

    <!-- Live Status / Queue Info -->
    <div class="grid grid-cols-2 gap-4">
        <div class="rounded-2xl bg-amber-50 border border-amber-100 p-4 text-center">
            <p class="text-xs text-amber-600 font-semibold tracking-wider uppercase">Posisi Antrean</p>
            <p class="text-2xl font-extrabold text-amber-900 mt-1" x-text="posisiAntrean > 0 ? '#' + posisiAntrean : 'Diproses'">
                {{ $posisiAntrean > 0 ? '#' . $posisiAntrean : 'Diproses' }}
            </p>
        </div>
        <div class="rounded-2xl bg-blue-50 border border-blue-100 p-4 text-center">
            <p class="text-xs text-blue-600 font-semibold tracking-wider uppercase">Waktu Tunggu</p>
            <p class="text-2xl font-extrabold text-blue-900 mt-1" x-text="estimasiWaktu > 0 ? estimasiWaktu + ' Menit' : 'Selesai'">
                {{ $estimasiWaktu > 0 ? $estimasiWaktu . ' Menit' : 'Selesai' }}
            </p>
        </div>
    </div>

    <!-- Status Timeline -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-6">
        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Status Pembuatan</h3>
        
        <div class="relative pl-6 border-l-2 border-slate-100 space-y-8">
            <!-- Step 1: Menunggu -->
            <div class="relative">
                <span class="absolute -left-[31px] top-0.5 flex h-4.5 w-4.5 items-center justify-center rounded-full border bg-white transition"
                    :class="getStatusClass('menunggu')"></span>
                <div>
                    <h4 class="font-bold text-sm" :class="getTextClass('menunggu')">Menunggu Konfirmasi</h4>
                    <p class="text-xs text-slate-400 mt-0.5">Pesanan Anda terdaftar dalam antrean kasir (FIFO).</p>
                </div>
            </div>

            <!-- Step 2: Diproses -->
            <div class="relative">
                <span class="absolute -left-[31px] top-0.5 flex h-4.5 w-4.5 items-center justify-center rounded-full border bg-white transition"
                    :class="getStatusClass('diproses')"></span>
                <div>
                    <h4 class="font-bold text-sm" :class="getTextClass('diproses')">Sedang Dimasak</h4>
                    <p class="text-xs text-slate-400 mt-0.5">Koki kami sedang mempersiapkan hidangan Anda.</p>
                </div>
            </div>

            <!-- Step 3: Selesai -->
            <div class="relative">
                <span class="absolute -left-[31px] top-0.5 flex h-4.5 w-4.5 items-center justify-center rounded-full border bg-white transition"
                    :class="getStatusClass('selesai')"></span>
                <div>
                    <h4 class="font-bold text-sm" :class="getTextClass('selesai')">Pesanan Disajikan</h4>
                    <p class="text-xs text-slate-400 mt-0.5">Makanan telah diantarkan ke meja Anda.</p>
                </div>
            </div>

            <!-- Step 4: Dibayar -->
            <div class="relative font-medium">
                <span class="absolute -left-[31px] top-0.5 flex h-4.5 w-4.5 items-center justify-center rounded-full border bg-white transition"
                    :class="getStatusClass('dibayar')"></span>
                <div>
                    <h4 class="font-bold text-sm" :class="getTextClass('dibayar')">Transaksi Selesai</h4>
                    <p class="text-xs text-slate-400 mt-0.5">Pembayaran telah terverifikasi oleh kasir.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Items summary -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">Rincian Hidangan</h3>
        <div class="divide-y divide-slate-100">
            @foreach($order->detailPesanan as $item)
                <div class="flex justify-between py-3 first:pt-0 last:pb-0 text-sm text-slate-700">
                    <span>{{ $item->menu->nama_menu }} <span class="font-bold text-slate-900">x{{ $item->qty }}</span></span>
                    <span class="font-semibold text-slate-900">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function tracker() {
        return {
            order: {
                kode_pesanan: '{{ $order->kode_pesanan }}',
                status: '{{ $order->status }}',
                meja: { no_meja: '{{ $order->meja->no_meja }}' }
            },
            posisiAntrean: {{ $posisiAntrean }},
            estimasiWaktu: {{ $estimasiWaktu }},

            startPolling(kodePesanan) {
                // Polling status every 7 seconds
                setInterval(() => {
                    if (this.order.status === 'dibayar') return;

                    fetch(`/api/order/track/${kodePesanan}`)
                        .then(res => res.json())
                        .then(data => {
                            this.order.status = data.status;
                            this.posisiAntrean = data.posisi;
                            this.estimasiWaktu = data.estimasi;
                        })
                        .catch(err => console.log('Tracker polling error:', err));
                }, 7000);
            },

            getStatusClass(step) {
                const states = ['menunggu', 'diproses', 'selesai', 'dibayar'];
                const currentIndex = states.indexOf(this.order.status);
                const stepIndex = states.indexOf(step);

                if (currentIndex === stepIndex) {
                    return 'border-orange-600 bg-orange-50 text-orange-600 ring-4 ring-orange-50';
                } else if (stepIndex < currentIndex) {
                    return 'border-emerald-600 bg-emerald-50 text-emerald-600';
                }
                return 'border-slate-200 text-slate-300';
            },

            getTextClass(step) {
                const states = ['menunggu', 'diproses', 'selesai', 'dibayar'];
                const currentIndex = states.indexOf(this.order.status);
                const stepIndex = states.indexOf(step);

                if (currentIndex === stepIndex) {
                    return 'text-orange-600';
                } else if (stepIndex < currentIndex) {
                    return 'text-slate-800 line-through decoration-slate-300 decoration-1';
                }
                return 'text-slate-400';
            }
        }
    }
</script>
@endsection
