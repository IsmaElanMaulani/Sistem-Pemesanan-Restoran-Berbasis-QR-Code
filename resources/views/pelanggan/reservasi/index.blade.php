@extends('layouts.app')

@section('title', 'Reservasi Event Cafe & Restoran')

@section('styles')
<!-- FullCalendar CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<style>
    .fc {
        font-family: inherit;
    }
    .fc-theme-standard td, .fc-theme-standard th {
        border-color: #e2e8f0;
    }
    .fc .fc-toolbar-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: #0f172a;
    }
    .fc .fc-button-primary {
        background-color: #0f172a;
        border-color: #0f172a;
    }
    .fc .fc-button-primary:hover {
        background-color: #1e293b;
        border-color: #1e293b;
    }
    .fc .fc-button-primary:disabled {
        background-color: #94a3b8;
        border-color: #94a3b8;
    }
</style>
@endsection

@section('content')
<div class="space-y-8" x-data="reservasiPage()">
    
    <!-- Top Header banner -->
    <div class="rounded-3xl bg-gradient-to-r from-orange-600 to-amber-500 p-6 md:p-8 text-white shadow-lg shadow-orange-500/10">
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Reservasi Event & Jadwal</h1>
        <p class="mt-1 text-orange-100 text-sm">Sewa area Restoran & Cafe Dusun Mahkota untuk kelancaran acara penting Anda.</p>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Form Reservasi (Kiri) -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-fit space-y-6 lg:col-span-1">
            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-4">Form Pengajuan</h3>

            @guest
                <div class="rounded-xl bg-amber-50 border border-amber-100 p-4 text-center space-y-3">
                    <p class="text-xs text-amber-800 font-semibold">Anda Belum Masuk</p>
                    <p class="text-2xs text-amber-600 leading-normal">Silakan masuk/login terlebih dahulu untuk mengajukan reservasi dan melakukan pembayaran.</p>
                    <a href="{{ route('login') }}" class="w-full inline-flex h-9 items-center justify-center rounded-lg bg-orange-600 text-xs font-bold text-white shadow-sm hover:bg-orange-500 transition">
                        Masuk Sekarang
                    </a>
                </div>
            @else
                <form action="{{ route('pelanggan.reservasi.store') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <!-- Jenis Event -->
                    <div>
                        <label for="jenis_event" class="block text-sm font-medium text-slate-700">Jenis Event</label>
                        <select name="jenis_event" id="jenis_event" required x-model="jenisEvent" @change="updatePackages()"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                            <option value="wedding">Pernikahan (Wedding)</option>
                            <option value="meeting">Pertemuan Resmi (Meeting)</option>
                        </select>
                    </div>

                    <!-- Pilihan Paket -->
                    <div>
                        <label for="paket" class="block text-sm font-medium text-slate-700">Pilih Paket Layanan</label>
                        <select name="paket" id="paket" required x-model="paketSelected"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                            <template x-for="p in packages" :key="p.nama">
                                <option :value="p.nama" x-text="p.nama + ' - Rp' + formatPrice(p.harga)"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-slate-700">Tanggal Acara</label>
                        <input type="date" name="tanggal" id="tanggal" required min="{{ date('Y-m-d') }}"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>

                    <!-- Rentang Waktu -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="jam_mulai" class="block text-sm font-medium text-slate-700">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="jam_mulai" required step="3600"
                                class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="jam_selesai" class="block text-sm font-medium text-slate-700">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="jam_selesai" required step="3600"
                                class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        </div>
                    </div>

                    <!-- Jumlah Tamu -->
                    <div>
                        <label for="jumlah_tamu" class="block text-sm font-medium text-slate-700">Estimasi Jumlah Tamu</label>
                        <input type="number" name="jumlah_tamu" id="jumlah_tamu" required min="1" placeholder="Contoh: 150"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>

                    <!-- Dynamic Estimation cost -->
                    <div class="rounded-xl bg-orange-50 border border-orange-100 p-4 space-y-2">
                        <div class="flex justify-between text-xs text-orange-700 font-semibold uppercase tracking-wider">
                            <span>Estimasi Biaya Paket</span>
                            <span x-text="'Rp' + formatPrice(getPackageCost())">Rp0</span>
                        </div>
                        <div class="text-3xs text-orange-600 leading-normal">
                            *Biaya merupakan tarif dasar katering, sewa aula/area, dan fasilitas dasar paket. Penyesuaian katering tambahan dapat dikoordinasikan setelah admin mengonfirmasi.
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full inline-flex h-11 items-center justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
                        Ajukan Jadwal Reservasi
                    </button>
                </form>
            @endguest
        </div>

        <!-- Kalender Booking (Kanan) -->
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="text-lg font-bold text-slate-900">Ketersediaan Jadwal Dusun Mahkota</h3>
                <div class="flex gap-4 text-xs font-semibold">
                    <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-emerald-500"></span>Terisi / Terkonfirmasi</span>
                    <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-amber-500"></span>Booking Pending</span>
                </div>
            </div>

            <!-- FullCalendar Container -->
            <div id="calendar" class="min-h-[500px]"></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- FullCalendar JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek'
            },
            buttonText: {
                today: 'Hari Ini',
                month: 'Bulan',
                week: 'Minggu'
            },
            events: '/api/reservations', // Fetch reservations automatically
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                meridiem: false,
                hour12: false
            }
        });
        calendar.render();
    });

    function reservasiPage() {
        return {
            jenisEvent: 'wedding',
            paketSelected: 'Silver',
            packages: [],

            init() {
                this.updatePackages();
            },

            updatePackages() {
                if (this.jenisEvent === 'wedding') {
                    this.packages = [
                        { nama: 'Silver', harga: 15000000 },
                        { nama: 'Gold', harga: 25000000 },
                        { nama: 'Platinum', harga: 35000000 }
                    ];
                    this.paketSelected = 'Silver';
                } else {
                    this.packages = [
                        { nama: 'Standard', harga: 2000000 },
                        { nama: 'Premium', harga: 4500000 }
                    ];
                    this.paketSelected = 'Standard';
                }
            },

            getPackageCost() {
                const pkg = this.packages.find(p => p.nama === this.paketSelected);
                return pkg ? pkg.harga : 0;
            },

            formatPrice(price) {
                return parseFloat(price).toLocaleString('id-ID');
            }
        }
    }
</script>
@endsection
