<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\QrCodeMeja;
use App\Models\Pesanan;
use App\Models\Reservasi;
use App\Models\PreOrder;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalMenu = Menu::count();
        $totalKategori = KategoriMenu::count();
        $totalMeja = QrCodeMeja::count();
        $totalReservasi = Reservasi::where('status', 'menunggu')->count();
        
        // Pendapatan hari ini dari pembayaran lunas
        $pendapatanHariIni = Pembayaran::where('status', 'lunas')
            ->whereDate('tanggal_bayar', today())
            ->sum('nominal');

        $mejaTersedia = QrCodeMeja::where('status', 'tersedia')->count();
        $mejaTerpakai = QrCodeMeja::where('status', 'terpakai')->count();

        // Ambil 5 pesanan terbaru
        $recentOrders = Pesanan::with(['user', 'meja'])
            ->latest()
            ->take(5)
            ->get();

        // Total pendapatan kumulatif untuk diagram statistik
        $totalPendapatan = Pembayaran::where('status', 'lunas')->sum('nominal');

        return view('admin.dashboard', compact(
            'totalMenu',
            'totalKategori',
            'totalMeja',
            'totalReservasi',
            'pendapatanHariIni',
            'mejaTersedia',
            'mejaTerpakai',
            'recentOrders',
            'totalPendapatan'
        ));
    }

    /**
     * Halaman Laporan Penjualan (Filter start_date s.d end_date)
     */
    public function laporan(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $payments = Pembayaran::where('status', 'lunas')
            ->whereBetween('tanggal_bayar', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->with('paymentable')
            ->latest('tanggal_bayar')
            ->paginate(15);

        // Hitung total ringkasan
        $totalPendapatan = Pembayaran::where('status', 'lunas')
            ->whereBetween('tanggal_bayar', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('nominal');

        $totalTunai = Pembayaran::where('status', 'lunas')
            ->where('metode', 'tunai')
            ->whereBetween('tanggal_bayar', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('nominal');

        $totalDigital = Pembayaran::where('status', 'lunas')
            ->where('metode', '!=', 'tunai')
            ->whereBetween('tanggal_bayar', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('nominal');

        return view('admin.laporan.index', compact('payments', 'startDate', 'endDate', 'totalPendapatan', 'totalTunai', 'totalDigital'));
    }

    /**
     * Ekspor Laporan Penjualan format CSV (Bisa dibuka di Excel / PDF via browser print)
     */
    public function exportLaporan(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $payments = Pembayaran::where('status', 'lunas')
            ->whereBetween('tanggal_bayar', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->with('paymentable')
            ->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=laporan-penjualan-{$startDate}-to-{$endDate}.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Tanggal Bayar', 'ID Transaksi', 'Tipe Layanan', 'Metode Pembayaran', 'Nominal (IDR)'];

        $callback = function() use($payments, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($payments as $pay) {
                $type = 'Dine-In';
                $code = '-';
                if ($pay->paymentable_type === Pesanan::class) {
                    $type = 'Dine-In';
                    $code = $pay->paymentable ? $pay->paymentable->kode_pesanan : 'Dine-In';
                } elseif ($pay->paymentable_type === PreOrder::class) {
                    $type = 'Pre-Order';
                    $code = $pay->paymentable ? $pay->paymentable->kode_booking : 'Pre-Order';
                } elseif ($pay->paymentable_type === Reservasi::class) {
                    $type = 'Reservasi Event';
                    $code = 'RES-' . $pay->paymentable_id;
                }

                fputcsv($file, [
                    $pay->tanggal_bayar->format('Y-m-d H:i:s'),
                    $code,
                    $type,
                    strtoupper($pay->metode),
                    $pay->nominal
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
