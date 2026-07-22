<?php

namespace App\Http\Controllers;

use App\Models\QrCodeMeja;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

class AdminMejaController extends Controller
{
    protected $qrCodeService;

    public function __construct(QrCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    public function index()
    {
        $tables = QrCodeMeja::all()->map(function ($table) {
            // Generate QR Code SVG block
            $table->qr_code_svg = $this->qrCodeService->generateForMeja($table->kode_qr);
            return $table;
        });
        
        return view('admin.meja.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_meja' => 'required|string|max:50',
            'kode_qr' => 'required|string|alpha_num|max:50|unique:qr_code_meja,kode_qr',
        ]);

        QrCodeMeja::create([
            'no_meja' => $request->no_meja,
            'kode_qr' => strtoupper($request->kode_qr),
            'status' => 'tersedia',
        ]);

        return redirect()->route('admin.meja.index')->with('success', 'Meja baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'no_meja' => 'required|string|max:50',
            'kode_qr' => 'required|string|alpha_num|max:50|unique:qr_code_meja,kode_qr,' . $id,
            'status' => 'required|in:tersedia,terpakai',
        ]);

        $table = QrCodeMeja::findOrFail($id);
        $table->update([
            'no_meja' => $request->no_meja,
            'kode_qr' => strtoupper($request->kode_qr),
            'status' => $request->status,
        ]);

        return redirect()->route('admin.meja.index')->with('success', 'Data meja berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $table = QrCodeMeja::findOrFail($id);
        $table->delete();

        return redirect()->route('admin.meja.index')->with('success', 'Meja berhasil dihapus.');
    }
}
