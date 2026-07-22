@extends('layouts.kasir')

@section('title', 'Kasir Dashboard - Antrean FIFO')

@section('content')
<div x-data="kasirDashboard()" x-init="initPolling()" class="space-y-8">
    
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Antrean Dapur (FIFO)</h1>
            <p class="mt-1 text-slate-500">Daftar pesanan masuk diurutkan berdasarkan waktu antrean. Halaman diperbarui otomatis.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('kasir.checkin.show') }}"
                class="inline-flex items-center gap-2 justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21a3.745 3.745 0 01-3.068-1.593 3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                </svg>
                Check-In Pre-Order
            </a>
            <a href="{{ route('kasir.manual-order.index') }}"
                class="inline-flex items-center gap-2 justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Pesan Manual (Walk-In)
            </a>
        </div>
    </div>

    <!-- FIFO Queue List -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Daftar Antrean Aktif</h3>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">No Antrean</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Transaksi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tipe</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Lokasi / Detail</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Tagihan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Estimasi Sisa</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status Dapur</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi Kasir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="(item, index) in queue" :key="item.kode">
                        <tr class="text-sm text-slate-700 hover:bg-slate-50/50 transition">
                            <!-- Antrean Number -->
                            <td class="px-4 py-4 font-bold text-slate-900">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-orange-100 text-orange-800" x-text="'#' + (index + 1)"></span>
                            </td>
                            <!-- Code -->
                            <td class="px-4 py-4 font-bold text-slate-900" x-text="item.kode"></td>
                            <!-- Type -->
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium border"
                                    :class="item.type === 'dine-in' ? 'bg-orange-50 text-orange-800 border-orange-100' : 'bg-indigo-50 text-indigo-800 border-indigo-100'"
                                    x-text="item.type === 'dine-in' ? 'Dine-In' : 'Pre-Order'">
                                </span>
                            </td>
                            <!-- Detail / Meja -->
                            <td class="px-4 py-4" x-text="item.keterangan"></td>
                            <!-- Total -->
                            <td class="px-4 py-4 font-semibold text-slate-900" x-text="'Rp' + formatPrice(item.total)"></td>
                            <!-- Wait time -->
                            <td class="px-4 py-4" x-text="item.status === 'diproses' ? 'Sedang Dimasak' : (item.estimasi_menit + ' Menit')"></td>
                            <!-- Status -->
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="{
                                        'bg-amber-50 text-amber-800': item.status === 'menunggu' || item.status === 'checkin',
                                        'bg-blue-50 text-blue-800': item.status === 'diproses',
                                        'bg-indigo-50 text-indigo-800': item.status === 'selesai',
                                        'bg-emerald-50 text-emerald-800': item.status === 'dibayar'
                                    }"
                                    x-text="capitalize(item.status)">
                                </span>
                            </td>
                            <!-- Actions -->
                            <td class="px-4 py-4">
                                <form :action="'/kasir/order/' + item.id + '/update-status'" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="type" :value="item.type">
                                    
                                    <!-- Menunggu -> Proses -->
                                    <template x-if="item.status === 'menunggu' || item.status === 'checkin'">
                                        <div>
                                            <input type="hidden" name="status" value="diproses">
                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-500 transition">
                                                Proses (Dapur)
                                            </button>
                                        </div>
                                    </template>
                                    
                                    <!-- Diproses -> Selesai -->
                                    <template x-if="item.status === 'diproses'">
                                        <div>
                                            <input type="hidden" name="status" value="selesai">
                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500 transition">
                                                Sajikan Hidangan
                                            </button>
                                        </div>
                                    </template>

                                    <!-- Selesai -> Lunas (Khusus Dine-in) -->
                                    <template x-if="item.status === 'selesai' && item.type === 'dine-in'">
                                        <div>
                                            <input type="hidden" name="status" value="dibayar">
                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-500 transition">
                                                Selesaikan Pembayaran
                                            </button>
                                        </div>
                                    </template>
                                    
                                    <template x-if="item.status === 'selesai' && item.type === 'pre-order'">
                                        <span class="text-xs text-slate-400">Siap & Terbayar</span>
                                    </template>
                                </form>
                                <template x-if="item.type === 'dine-in'">
                                    <a :href="'/kasir/order/' + item.id + '/print'" target="_blank"
                                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition mt-1.5 block text-center w-full max-w-[150px]">
                                        Cetak Struk
                                    </a>
                                </template>
                            </td>
                        </tr>
                    </template>
                    
                    <tr x-show="queue.length === 0">
                        <td colspan="8" class="text-slate-500 text-sm text-center py-8">Tidak ada antrean pesanan aktif saat ini.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function kasirDashboard() {
        return {
            queue: [],
            
            initPolling() {
                this.fetchQueue();
                setInterval(() => {
                    this.fetchQueue();
                }, 5000); // Poll every 5 seconds
            },

            fetchQueue() {
                fetch('/api/kasir/queue')
                    .then(res => res.json())
                    .then(data => {
                        this.queue = data.queue;
                    })
                    .catch(err => console.log('Kasir Queue Polling Error:', err));
            },

            formatPrice(price) {
                return parseFloat(price).toLocaleString('id-ID');
            },

            capitalize(val) {
                if (!val) return '';
                if (val === 'checkin') return 'Check-In';
                return val.charAt(0).toUpperCase() + val.slice(1);
            }
        }
    }
</script>
@endsection
