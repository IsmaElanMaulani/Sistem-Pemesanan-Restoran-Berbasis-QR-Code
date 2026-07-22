@extends('layouts.app')

@section('title', $isPreorderRequest ? 'Menu Pre-Order' : 'Menu Digital')

@section('content')
<div x-data="menuCart()" class="space-y-8" x-init="fetchCart()">
    
    <!-- Top banner / Table Info -->
    <div class="rounded-3xl bg-gradient-to-r from-orange-600 to-amber-500 p-6 md:p-8 text-white shadow-lg shadow-orange-500/10">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                @if($isPreorderRequest)
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Menu Pre-Order</h1>
                    <p class="mt-1 text-orange-100 text-sm">Pesan dari rumah untuk disantap saat tiba di Dusun Mahkota.</p>
                @else
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Selamat Datang di Dusun Mahkota</h1>
                    <p class="mt-1 text-orange-100 text-sm">Pilih menu favorit Anda langsung dari smartphone.</p>
                @endif
            </div>
            
            @if(session('active_meja_no') && !$isPreorderRequest)
                <div class="rounded-2xl bg-white/20 backdrop-blur-md px-5 py-3 border border-white/10 flex items-center gap-3">
                    <span class="flex h-3 w-3 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="font-bold text-sm">Memesan untuk {{ session('active_meja_no') }}</span>
                </div>
            @elseif(!$isPreorderRequest)
                <div class="rounded-2xl bg-white/10 px-5 py-3 border border-white/10 text-xs text-orange-100 max-w-xs">
                    *Anda belum men-scan QR meja. Anda dapat melihat menu, tapi perlu men-scan QR meja untuk checkout dine-in.
                </div>
            @endif
        </div>
    </div>

    <!-- Search & Categories -->
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('pelanggan.menu') }}" method="GET" class="flex-1 flex gap-3">
            @if($isPreorderRequest)
                <input type="hidden" name="preorder" value="1">
            @endif
            <input type="text" name="search" placeholder="Cari hidangan lezat..." value="{{ request('search') }}"
                class="flex-1 rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 text-slate-900">
            <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition">
                Cari
            </button>
        </form>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pelanggan.menu', $isPreorderRequest ? ['preorder'=>1] : []) }}" 
                class="rounded-xl px-4 py-2 text-xs font-semibold {{ !request('kategori') ? 'bg-orange-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition">
                Semua
            </a>
            @foreach($categories as $category)
                <a href="{{ route('pelanggan.menu', array_merge($isPreorderRequest ? ['preorder'=>1] : [], ['kategori' => $category->id])) }}"
                    class="rounded-xl px-4 py-2 text-xs font-semibold {{ request('kategori') == $category->id ? 'bg-orange-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition">
                    {{ $category->nama_kategori }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Two Column Grid (Menu List & Cart Sidebar) -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Menu Items -->
        <div class="lg:col-span-2 space-y-6">
            @if($menus->isEmpty())
                <div class="text-center py-12 rounded-2xl bg-white border border-slate-200/80">
                    <p class="text-slate-500 font-medium">Menu tidak ditemukan.</p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    @foreach($menus as $menu)
                        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                            <div>
                                <!-- Image placeholder / upload -->
                                <div class="h-48 w-full bg-slate-100 border-b border-slate-100 relative overflow-hidden">
                                    @if($menu->foto)
                                        <img src="{{ asset($menu->foto) }}" alt="{{ $menu->nama_menu }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full flex-col items-center justify-center text-slate-400 bg-orange-50/30">
                                            <svg class="h-12 w-12 text-orange-200" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" />
                                            </svg>
                                            <span class="text-xs font-semibold mt-2">Dusun Mahkota Delicious Food</span>
                                        </div>
                                    @endif
                                    
                                    @if($menu->is_preorder)
                                        <span class="absolute top-3 right-3 rounded-full bg-indigo-600 px-3 py-1 text-2xs font-bold text-white shadow-sm">Pre-Order</span>
                                    @endif
                                </div>

                                <div class="p-6 space-y-2">
                                    <div class="flex items-start justify-between gap-4">
                                        <h3 class="font-bold text-lg text-slate-900 leading-snug">{{ $menu->nama_menu }}</h3>
                                    </div>
                                    <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">{{ $menu->kategori->nama_kategori }}</p>
                                    <p class="text-sm text-slate-500 line-clamp-2">{{ $menu->deskripsi ?? 'Hidangan lezat Dusun Mahkota.' }}</p>
                                </div>
                            </div>

                            <div class="px-6 pb-6 pt-2 flex items-center justify-between border-t border-slate-50">
                                <span class="text-xl font-bold text-slate-900">Rp{{ number_format($menu->harga, 0, ',', '.') }}</span>
                                
                                @if($menu->stok <= 0)
                                    <span class="text-sm font-bold text-rose-600">Habis</span>
                                @else
                                    @if($isPreorderRequest)
                                        <!-- For Preorder flow, we use standard form submission on page checkout instead of interactive cart -->
                                        <span class="text-xs text-slate-400 font-medium">Bisa Dipesan</span>
                                    @else
                                        <button @click="addToCart({{ $menu->id }})"
                                            class="inline-flex h-9 items-center justify-center rounded-xl bg-orange-600 px-4 text-xs font-bold text-white shadow-sm hover:bg-orange-500 transition">
                                            Tambah
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Floating Cart/Sidebar (Dine-in Only) -->
        @if(!$isPreorderRequest)
            <div class="lg:col-span-1">
                <div class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                            <svg class="h-5 w-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                            </svg>
                            Keranjang Belanja
                        </h3>
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-orange-100 text-xs font-bold text-orange-800" x-text="Object.keys(cartItems).length">0</span>
                    </div>

                    <!-- Cart Items List -->
                    <div class="space-y-4 max-h-[300px] overflow-y-auto divide-y divide-slate-100 pr-2">
                        <template x-for="(item, key) in cartItems" :key="key">
                            <div class="flex items-center justify-between gap-4 pt-4 first:pt-0">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate" x-text="item.nama"></p>
                                    <p class="text-xs text-slate-400 font-semibold" x-text="'Rp' + formatPrice(item.harga)"></p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button @click="updateQty(item.id, item.qty - 1)" class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold transition">-</button>
                                    <span class="text-sm font-bold text-slate-800 w-6 text-center" x-text="item.qty"></span>
                                    <button @click="updateQty(item.id, item.qty + 1)" class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold transition">+</button>
                                    <button @click="removeItem(item.id)" class="text-xs text-rose-500 hover:text-rose-600 font-bold ml-2">X</button>
                                </div>
                            </div>
                        </template>

                        <div x-show="Object.keys(cartItems).length === 0" class="text-center py-8 text-slate-400 text-sm">
                            Keranjang kosong. Tambahkan menu hidangan lezat.
                        </div>
                    </div>

                    <!-- Total Block -->
                    <div class="border-t border-slate-100 pt-4 space-y-4">
                        <div class="flex items-center justify-between text-base font-bold text-slate-900">
                            <span>Total Tagihan</span>
                            <span x-text="'Rp' + formatPrice(cartTotal)">Rp0</span>
                        </div>
                        
                        @if(session('active_meja_id'))
                            <a href="{{ route('pelanggan.checkout') }}" x-show="Object.keys(cartItems).length > 0"
                                class="w-full inline-flex h-11 items-center justify-center rounded-xl bg-orange-600 text-sm font-bold text-white shadow-sm hover:bg-orange-500 transition">
                                Lanjut ke Checkout
                            </a>
                        @else
                            <button disabled x-show="Object.keys(cartItems).length > 0"
                                class="w-full inline-flex h-11 items-center justify-center rounded-xl bg-slate-200 text-sm font-bold text-slate-400 cursor-not-allowed">
                                Scan QR Meja untuk Checkout
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <!-- If preorder, prompt user to go to the preorder flow scheduler page -->
            <div class="lg:col-span-1">
                <div class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-slate-900">Mulai Pre-Order</h3>
                    <p class="text-sm text-slate-500">Silakan pilih menu pre-order khusus dan jadwalkan tanggal & jam kedatangan Anda melalui formulir resmi pre-order.</p>
                    <a href="{{ route('pelanggan.preorder.create') }}" class="w-full inline-flex h-11 items-center justify-center rounded-xl bg-indigo-600 text-sm font-bold text-white hover:bg-indigo-500 transition shadow-sm">
                        Buka Formulir Penjadwalan
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function menuCart() {
        return {
            cartItems: {},
            cartTotal: 0,
            
            fetchCart() {
                fetch('/cart')
                    .then(res => res.json())
                    .then(data => {
                        this.cartItems = data.cart;
                        this.cartTotal = data.total;
                    });
            },

            addToCart(menuId) {
                fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ menu_id: menuId, qty: 1 })
                })
                .then(res => {
                    if (!res.ok) {
                        return res.json().then(err => { alert(err.error); throw new Error(err.error); });
                    }
                    return res.json();
                })
                .then(data => {
                    this.cartItems = data.cart;
                    this.cartTotal = data.total;
                })
                .catch(err => console.log(err));
            },

            updateQty(menuId, qty) {
                if (qty <= 0) {
                    this.removeItem(menuId);
                    return;
                }
                fetch('/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ menu_id: menuId, qty: qty })
                })
                .then(res => {
                    if (!res.ok) {
                        return res.json().then(err => { alert(err.error); throw new Error(err.error); });
                    }
                    return res.json();
                })
                .then(data => {
                    this.cartItems = data.cart;
                    this.cartTotal = data.total;
                })
                .catch(err => console.log(err));
            },

            removeItem(menuId) {
                fetch('/cart/remove', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ menu_id: menuId })
                })
                .then(res => res.json())
                .then(data => {
                    this.cartItems = data.cart;
                    this.cartTotal = data.total;
                });
            },

            formatPrice(price) {
                return parseFloat(price).toLocaleString('id-ID');
            }
        }
    }
</script>
@endsection
