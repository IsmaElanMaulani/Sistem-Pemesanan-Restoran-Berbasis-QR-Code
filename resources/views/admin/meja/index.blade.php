@extends('layouts.admin')

@section('title', 'Kelola Meja & QR Code')

@section('content')
<div x-data="{ addModalOpen: false, editModalOpen: false, currentTable: {} }" class="space-y-8">
    
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Kelola Meja & QR Code</h1>
            <p class="mt-1 text-slate-500">Buat QR Code unik untuk tiap meja makan restoran Anda.</p>
        </div>
        <button @click="addModalOpen = true"
            class="inline-flex items-center gap-2 justify-center rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Meja Baru
        </button>
    </div>

    <!-- Tables Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($tables as $table)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col justify-between gap-6 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $table->no_meja }}</h3>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Kode: {{ $table->kode_qr }}</p>
                    </div>
                    @if($table->status === 'tersedia')
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800 border border-emerald-100">Tersedia</span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-orange-50 px-2.5 py-0.5 text-xs font-medium text-orange-800 border border-orange-100">Terpakai</span>
                    @endif
                </div>

                <!-- QR SVG Render -->
                <div class="flex justify-center bg-slate-50 border border-slate-100 p-4 rounded-xl">
                    <div class="w-48 h-48 bg-white p-2 rounded-lg shadow-inner flex items-center justify-center">
                        {!! $table->qr_code_svg !!}
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                    <button type="button" onclick="printQr('{{ $table->no_meja }}', '{{ addslashes($table->qr_code_svg) }}')"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-orange-600 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.82l-.24 1.35c-.17.95.53 1.83 1.5 1.83h7.04c.97 0 1.67-.88 1.5-1.83l-.24-1.35m-9.56 0h9.56m-9.56 0l-.82-4.63c-.15-.84.45-1.62 1.3-1.62h7.84c.85 0 1.45.78 1.3 1.62l-.82 4.63M9 6.75h6m-6 3h6" />
                        </svg>
                        Cetak QR
                    </button>
                    <div class="flex gap-3">
                        <button 
                            @click="currentTable = {
                                id: '{{ $table->id }}',
                                no_meja: '{{ addslashes($table->no_meja) }}',
                                kode_qr: '{{ $table->kode_qr }}',
                                status: '{{ $table->status }}'
                            }; editModalOpen = true;"
                            class="text-xs font-semibold text-orange-600 hover:text-orange-500 transition">
                            Edit
                        </button>
                        <form action="{{ route('admin.meja.destroy', $table->id) }}" method="POST" class="inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-500 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- ADD MEJA MODAL -->
    <div x-show="addModalOpen" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="fixed inset-0 bg-slate-500/75 backdrop-blur-sm transition-opacity" @click="addModalOpen = false"></div>

            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Tambah Meja Baru</h3>
                <form action="{{ route('admin.meja.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="no_meja" class="block text-sm font-medium text-slate-700">Nomor Meja</label>
                        <input type="text" name="no_meja" id="no_meja" required placeholder="Contoh: Meja 06"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="kode_qr" class="block text-sm font-medium text-slate-700">Kode QR Unik</label>
                        <input type="text" name="kode_qr" id="kode_qr" required placeholder="Contoh: MEJA06"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        <p class="mt-1.5 text-xs text-slate-400">Gunakan kombinasi huruf/angka (tanpa spasi). Kode ini menentukan URL QR Code.</p>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="addModalOpen = false"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 transition">
                            Simpan Meja
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- EDIT MEJA MODAL -->
    <div x-show="editModalOpen" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="fixed inset-0 bg-slate-500/75 backdrop-blur-sm transition-opacity" @click="editModalOpen = false"></div>

            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Edit Meja</h3>
                <form :action="'/admin/meja/' + currentTable.id" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="edit_no_meja" class="block text-sm font-medium text-slate-700">Nomor Meja</label>
                        <input type="text" name="no_meja" id="edit_no_meja" required x-model="currentTable.no_meja"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="edit_kode_qr" class="block text-sm font-medium text-slate-700">Kode QR Unik</label>
                        <input type="text" name="kode_qr" id="edit_kode_qr" required x-model="currentTable.kode_qr"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="edit_status" class="block text-sm font-medium text-slate-700">Status</label>
                        <select name="status" id="edit_status" required x-model="currentTable.status"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-950 focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                            <option value="tersedia">Tersedia</option>
                            <option value="terpakai">Terpakai</option>
                        </select>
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

@section('scripts')
<script>
    function printQr(tableName, qrSvg) {
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
            <head>
                <title>Cetak QR - ${tableName}</title>
                <style>
                    body {
                        font-family: 'Plus Jakarta Sans', sans-serif;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        height: 90vh;
                        margin: 0;
                        text-align: center;
                    }
                    .container {
                        border: 2px dashed #cbd5e1;
                        padding: 40px;
                        border-radius: 24px;
                    }
                    .title {
                        font-size: 28px;
                        font-weight: bold;
                        color: #0f172a;
                        margin-bottom: 5px;
                    }
                    .subtitle {
                        font-size: 14px;
                        color: #64748b;
                        margin-bottom: 30px;
                        letter-spacing: 1px;
                        text-transform: uppercase;
                    }
                    .qr-container {
                        width: 250px;
                        height: 250px;
                        margin-bottom: 30px;
                    }
                    .footer {
                        font-size: 16px;
                        font-weight: 600;
                        color: #ea580c;
                    }
                </style>
            </head>
            <body onload="window.print(); window.close();">
                <div class="container">
                    <div class="title">Dusun Mahkota</div>
                    <div class="subtitle">${tableName}</div>
                    <div class="qr-container">${qrSvg}</div>
                    <div class="footer">PINDAI UNTUK MEMESAN</div>
                </div>
            </body>
            </html>
        `);
        printWindow.document.close();
    }
</script>
@endsection
