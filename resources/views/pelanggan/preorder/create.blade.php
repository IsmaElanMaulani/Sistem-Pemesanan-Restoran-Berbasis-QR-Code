@extends('layouts.app')

@section('title', 'Buat Pre-Order')

@section('content')
<div x-data="preorderForm()" class="max-w-4xl mx-auto space-y-8">
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Buat Booking Pre-Order</h1>
        <p class="mt-1 text-slate-500">Pesan hidangan khusus dari rumah dan jadwalkan waktu kedatangan Anda.</p>
    </div>

    <form @submit.prevent="submitForm" class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Input Jadwal & Review -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-fit space-y-6 lg:col-span-1">
            <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-4">Info Kedatangan</h3>
            
            <div>
                <label for="jadwal_kedatangan" class="block text-sm font-medium text-slate-700">Tanggal & Jam Kedatangan</label>
                <input type="datetime-local" id="jadwal_kedatangan" x-model="jadwal" required
                    class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                <p class="mt-1 text-xs text-slate-400">Pilih waktu kedatangan minimal hari ini.</p>
            </div>

            <!-- Selected Summary -->
            <div class="border-t border-slate-100 pt-4 space-y-4">
                <h4 class="font-bold text-sm text-slate-900">Ringkasan Pesanan</h4>
                <div class="space-y-3 max-h-[200px] overflow-y-auto pr-1 divide-y divide-slate-100">
                    <template x-for="item in getSelectedItems()" :key="item.id">
                        <div class="flex justify-between text-xs pt-3 first:pt-0">
                            <div>
                                <p class="font-semibold text-slate-900" x-text="item.nama"></p>
                                <p class="text-slate-400" x-text="item.qty + 'x @ Rp' + formatPrice(item.harga)"></p>
                            </div>
                            <span class="font-bold text-slate-900" x-text="'Rp' + formatPrice(item.harga * item.qty)"></span>
                        </div>
                    </template>
                    <div x-show="getSelectedItems().length === 0" class="text-slate-400 text-xs text-center py-4">
                        Belum ada menu yang dipilih.
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-4 flex justify-between items-center font-bold text-base text-slate-900">
                <span>Total</span>
                <span x-text="'Rp' + formatPrice(getTotal())">Rp0</span>
            </div>

            <button type="submit" :disabled="getSelectedItems().length === 0"
                class="w-full inline-flex h-11 items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition disabled:bg-slate-100 disabled:text-slate-400 disabled:cursor-not-allowed">
                Buat Booking Pre-Order
            </button>
        </div>

        <!-- Pilihan Menu Pre-Order -->
        <div class="lg:col-span-2 space-y-6">
            <h3 class="text-xl font-bold text-slate-900">Pilih Menu Hidangan</h3>
            
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                @foreach($menus as $menu)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex flex-col justify-between gap-4">
                        <div class="space-y-2">
                            <h4 class="font-bold text-slate-900 text-base leading-snug">{{ $menu->nama_menu }}</h4>
                            <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">{{ $menu->kategori->nama_kategori }}</p>
                            <p class="text-sm text-slate-500 line-clamp-2">{{ $menu->deskripsi ?? 'Hidangan pre-order spesial.' }}</p>
                            <div class="text-xs text-amber-600 font-semibold">Tersedia Stok: {{ $menu->stok }}</div>
                        </div>

                        <div class="flex items-center justify-between border-t border-slate-50 pt-4">
                            <span class="text-lg font-bold text-slate-900">Rp{{ number_format($menu->harga, 0, ',', '.') }}</span>
                            
                            <div class="flex items-center gap-2">
                                <button type="button" @click="decrement({{ $menu->id }})" 
                                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold transition">-</button>
                                <span class="text-sm font-bold text-slate-800 w-6 text-center" x-text="qtyMap[{{ $menu->id }}] || 0">0</span>
                                <button type="button" @click="increment({{ $menu->id }}, {{ $menu->stok }})" 
                                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold transition">+</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function preorderForm() {
        const initialMenus = [
            @foreach($menus as $menu)
                { id: {{ $menu->id }}, nama: '{{ addslashes($menu->nama_menu) }}', harga: {{ $menu->harga }} },
            @endforeach
        ];

        return {
            menus: initialMenus,
            qtyMap: {},
            jadwal: '',

            increment(id, stok) {
                const current = this.qtyMap[id] || 0;
                if (current < stok) {
                    this.qtyMap[id] = current + 1;
                } else {
                    alert('Batas stok tercapai.');
                }
            },

            decrement(id) {
                const current = this.qtyMap[id] || 0;
                if (current > 0) {
                    this.qtyMap[id] = current - 1;
                }
            },

            getSelectedItems() {
                return this.menus.filter(m => (this.qtyMap[m.id] || 0) > 0).map(m => {
                    return {
                        ...m,
                        qty: this.qtyMap[m.id]
                    }
                });
            },

            getTotal() {
                return this.getSelectedItems().reduce((acc, item) => acc + (item.harga * item.qty), 0);
            },

            formatPrice(price) {
                return parseFloat(price).toLocaleString('id-ID');
            },

            submitForm() {
                const items = this.getSelectedItems();
                if (items.length === 0) return;

                // Create a standard form payload and submit using standard POST
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("pelanggan.preorder.store") }}';
                
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                form.appendChild(csrf);

                const jadwalInput = document.createElement('input');
                jadwalInput.type = 'hidden';
                jadwalInput.name = 'jadwal_kedatangan';
                jadwalInput.value = this.jadwal;
                form.appendChild(jadwalInput);

                items.forEach((item, idx) => {
                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = `items[${idx}][menu_id]`;
                    idInput.value = item.id;
                    form.appendChild(idInput);

                    const qtyInput = document.createElement('input');
                    qtyInput.type = 'hidden';
                    qtyInput.name = `items[${idx}][qty]`;
                    qtyInput.value = item.qty;
                    form.appendChild(qtyInput);
                });

                document.body.appendChild(form);
                form.submit();
            }
        }
    }
</script>
@endsection
