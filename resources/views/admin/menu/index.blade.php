@extends('layouts.admin')

@section('title', 'Kelola Menu Restoran')

@section('content')
<div x-data="{ addModalOpen: false, editModalOpen: false, currentMenu: {} }" class="space-y-8">
    
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Kelola Menu Restoran</h1>
            <p class="mt-1 text-slate-500">Tambah, edit, atau hapus makanan dan minuman dari menu digital.</p>
        </div>
        <button @click="addModalOpen = true"
            class="inline-flex items-center gap-2 justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Menu Baru
        </button>
    </div>

    <!-- Table Card -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm overflow-hidden">
        @if($menus->isEmpty())
            <p class="text-slate-500 text-sm text-center py-6">Belum ada menu restoran.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Foto</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Menu</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Harga</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Stok</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tipe</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($menus as $menu)
                            <tr class="text-sm text-slate-700 hover:bg-slate-50/50 transition">
                                <td class="px-4 py-4">
                                    <div class="h-12 w-12 flex-shrink-0 rounded-xl bg-slate-100 border border-slate-100 overflow-hidden">
                                        @if($menu->foto)
                                            <img src="{{ asset($menu->foto) }}" alt="{{ $menu->nama_menu }}" class="h-full w-full object-cover">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center text-xs font-bold text-slate-400">N/A</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="font-semibold text-slate-900">{{ $menu->nama_menu }}</div>
                                    <div class="text-xs text-slate-400 line-clamp-1 max-w-[200px]">{{ $menu->deskripsi ?? 'Tidak ada deskripsi' }}</div>
                                </td>
                                <td class="px-4 py-4">{{ $menu->kategori->nama_kategori }}</td>
                                <td class="px-4 py-4 font-medium text-slate-900">Rp{{ number_format($menu->harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-4">
                                    @if($menu->stok <= 5)
                                        <span class="inline-flex items-center rounded-full bg-rose-50 px-2 py-0.5 text-xs font-medium text-rose-800">Sisa {{ $menu->stok }}</span>
                                    @else
                                        <span class="text-slate-600">{{ $menu->stok }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    @if($menu->is_preorder)
                                        <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-800 border border-indigo-100">Pre-Order Only</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800 border border-emerald-100">Dine-In</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex gap-3">
                                        <button 
                                            @click="currentMenu = {
                                                id: '{{ $menu->id }}',
                                                kategori_menu_id: '{{ $menu->kategori_menu_id }}',
                                                nama_menu: '{{ addslashes($menu->nama_menu) }}',
                                                harga: '{{ $menu->harga }}',
                                                stok: '{{ $menu->stok }}',
                                                deskripsi: '{{ addslashes($menu->deskripsi) }}',
                                                is_preorder: {{ $menu->is_preorder ? 'true' : 'false' }}
                                            }; editModalOpen = true;"
                                            class="text-xs font-semibold text-orange-600 hover:text-orange-500 transition">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-500 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- ADD MENU MODAL -->
    <div x-show="addModalOpen" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <!-- Overlay -->
            <div class="fixed inset-0 bg-slate-500/75 backdrop-blur-sm transition-opacity" @click="addModalOpen = false"></div>

            <!-- Modal Content -->
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Tambah Menu Baru</h3>
                <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="kategori_menu_id" class="block text-sm font-medium text-slate-700">Kategori Menu</label>
                        <select name="kategori_menu_id" id="kategori_menu_id" required
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="nama_menu" class="block text-sm font-medium text-slate-700">Nama Menu</label>
                        <input type="text" name="nama_menu" id="nama_menu" required
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="harga" class="block text-sm font-medium text-slate-700">Harga (Rp)</label>
                            <input type="number" name="harga" id="harga" required min="0" step="0.01"
                                class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="stok" class="block text-sm font-medium text-slate-700">Stok</label>
                            <input type="number" name="stok" id="stok" required min="0"
                                class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="foto" class="block text-sm font-medium text-slate-700">Foto Menu</label>
                        <input type="file" name="foto" id="foto" accept="image/*"
                            class="mt-1 block w-full text-slate-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm"></textarea>
                    </div>

                    <div class="flex items-center">
                        <input id="is_preorder" name="is_preorder" type="checkbox" value="1"
                            class="h-4 w-4 rounded border-slate-300 text-orange-600 focus:ring-orange-500">
                        <label for="is_preorder" class="ml-2 block text-sm text-slate-700">
                            Menu Khusus Pre-Order (Pesan dari Rumah)
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="addModalOpen = false"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
                            Simpan Menu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- EDIT MENU MODAL -->
    <div x-show="editModalOpen" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <!-- Overlay -->
            <div class="fixed inset-0 bg-slate-500/75 backdrop-blur-sm transition-opacity" @click="editModalOpen = false"></div>

            <!-- Modal Content -->
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Edit Menu</h3>
                <form :action="'/admin/menu/' + currentMenu.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="edit_kategori_menu_id" class="block text-sm font-medium text-slate-700">Kategori Menu</label>
                        <select name="kategori_menu_id" id="edit_kategori_menu_id" required x-model="currentMenu.kategori_menu_id"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="edit_nama_menu" class="block text-sm font-medium text-slate-700">Nama Menu</label>
                        <input type="text" name="nama_menu" id="edit_nama_menu" required x-model="currentMenu.nama_menu"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="edit_harga" class="block text-sm font-medium text-slate-700">Harga (Rp)</label>
                            <input type="number" name="harga" id="edit_harga" required min="0" step="0.01" x-model="currentMenu.harga"
                                class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="edit_stok" class="block text-sm font-medium text-slate-700">Stok</label>
                            <input type="number" name="stok" id="edit_stok" required min="0" x-model="currentMenu.stok"
                                class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="edit_foto" class="block text-sm font-medium text-slate-700">Ganti Foto Menu</label>
                        <input type="file" name="foto" id="edit_foto" accept="image/*"
                            class="mt-1 block w-full text-slate-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                    </div>

                    <div>
                        <label for="edit_deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" rows="3" x-model="currentMenu.deskripsi"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm"></textarea>
                    </div>

                    <div class="flex items-center">
                        <input id="edit_is_preorder" name="is_preorder" type="checkbox" value="1" x-model="currentMenu.is_preorder"
                            class="h-4 w-4 rounded border-slate-300 text-orange-600 focus:ring-orange-500">
                        <label for="edit_is_preorder" class="ml-2 block text-sm text-slate-700">
                            Menu Khusus Pre-Order (Pesan dari Rumah)
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="editModalOpen = false"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
