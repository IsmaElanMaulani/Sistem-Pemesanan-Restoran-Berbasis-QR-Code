@extends('layouts.admin')

@section('title', 'Kelola Kategori Menu')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Kelola Kategori Menu</h1>
        <p class="mt-1 text-slate-500">Kelompokkan menu agar pelanggan mudah mencari makanan dan minuman.</p>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Form Tambah Kategori -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-fit">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Tambah Kategori</h3>
            <form action="{{ route('admin.kategori.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="nama_kategori" class="block text-sm font-medium text-slate-700">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" required
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                </div>
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3"
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm"></textarea>
                </div>
                <button type="submit"
                    class="w-full inline-flex justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
                    Simpan Kategori
                </button>
            </form>
        </div>

        <!-- Tabel Kategori -->
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Daftar Kategori</h3>
            @if($categories->isEmpty())
                <p class="text-slate-500 text-sm text-center py-6">Belum ada kategori menu.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Kategori</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Deskripsi</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jumlah Menu</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" x-data="{ editingId: null }">
                            @foreach($categories as $category)
                                <!-- Row View -->
                                <tr class="text-sm text-slate-700" x-show="editingId !== {{ $category->id }}">
                                    <td class="px-4 py-4 font-semibold text-slate-900">{{ $category->nama_kategori }}</td>
                                    <td class="px-4 py-4 text-slate-500">{{ $category->deskripsi ?? '-' }}</td>
                                    <td class="px-4 py-4 text-center">{{ $category->menu_count }}</td>
                                    <td class="px-4 py-4 flex gap-2">
                                        <button @click="editingId = {{ $category->id }}"
                                            class="text-xs font-semibold text-orange-600 hover:text-orange-500 transition">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.kategori.destroy', $category->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua menu di dalamnya akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-500 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Row Edit Form -->
                                <tr class="text-sm bg-slate-50" x-show="editingId === {{ $category->id }}" x-cloak>
                                    <form action="{{ route('admin.kategori.update', $category->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <td class="px-4 py-3">
                                            <input type="text" name="nama_kategori" required value="{{ $category->nama_kategori }}"
                                                class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-slate-950 sm:text-sm focus:outline-none focus:ring-1 focus:ring-orange-500">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="text" name="deskripsi" value="{{ $category->deskripsi }}"
                                                class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-slate-950 sm:text-sm focus:outline-none focus:ring-1 focus:ring-orange-500">
                                        </td>
                                        <td class="px-4 py-3 text-center text-slate-400">
                                            -
                                        </td>
                                        <td class="px-4 py-3 flex items-center gap-2">
                                            <button type="submit" class="text-xs font-semibold text-emerald-600 hover:text-emerald-500 transition">
                                                Simpan
                                            </button>
                                            <button type="button" @click="editingId = null" class="text-xs font-semibold text-slate-500 hover:text-slate-400 transition">
                                                Batal
                                            </button>
                                        </td>
                                    </form>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
