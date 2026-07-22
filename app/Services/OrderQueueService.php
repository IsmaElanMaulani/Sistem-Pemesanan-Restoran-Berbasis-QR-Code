<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\PreOrder;
use Carbon\Carbon;

class OrderQueueService
{
    protected $maxSimultaneousOrders = 5; // Kuota slot pengerjaan aktif di dapur
    protected $minutesPerOrder = 10;      // Estimasi waktu per pesanan (menit)

    /**
     * Dapatkan posisi antrean pesanan yang berstatus 'menunggu' (1-indexed).
     */
    public function getQueuePosition(Pesanan $pesanan): int
    {
        if ($pesanan->status !== 'menunggu') {
            return 0; // Tidak berada di antrean menunggu
        }

        // Hitung berapa pesanan 'menunggu' yang masuk sebelum pesanan ini
        return Pesanan::where('status', 'menunggu')
            ->where('created_at', '<', $pesanan->created_at)
            ->count() + 1;
    }

    /**
     * Hitung estimasi waktu tunggu untuk pesanan tertentu dalam menit.
     * Menggunakan jumlah antrean aktif (menunggu & diproses) sebelum pesanan ini.
     */
    public function calculateEstimatedTime(Pesanan $pesanan): int
    {
        if ($pesanan->status === 'selesai' || $pesanan->status === 'dibayar') {
            return 0;
        }

        // Hitung semua pesanan aktif (menunggu/diproses) yang masuk sebelum pesanan ini
        $precedingOrders = Pesanan::whereIn('status', ['menunggu', 'diproses'])
            ->where('created_at', '<', $pesanan->created_at)
            ->count();

        // Pesanan itu sendiri butuh waktu $minutesPerOrder
        return max(10, ($precedingOrders + 1) * $this->minutesPerOrder);
    }

    /**
     * Periksa apakah kuota slot pemrosesan dapur penuh.
     */
    public function isKitchenBusy(): bool
    {
        $activeProcessingCount = Pesanan::where('status', 'diproses')->count();
        return $activeProcessingCount >= $this->maxSimultaneousOrders;
    }

    /**
     * Mengambil seluruh antrean pesanan masuk (Dine-in dan Pre-order Checkin)
     * diurutkan berdasarkan waktu masuk (FIFO) untuk dashboard kasir.
     */
    public function getCashierQueue(): array
    {
        // 1. Ambil pesanan dine-in yang aktif (menunggu atau diproses)
        $dineInOrders = Pesanan::whereIn('status', ['menunggu', 'diproses'])
            ->with(['user', 'meja'])
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'type' => 'dine-in',
                    'kode' => $order->kode_pesanan,
                    'keterangan' => $order->meja->no_meja,
                    'total' => $order->total,
                    'status' => $order->status,
                    'created_at' => $order->created_at,
                    'estimasi_menit' => $this->calculateEstimatedTime($order),
                ];
            });

        // 2. Ambil pre-order yang sudah check-in tapi masih diproses/menunggu
        $preOrders = PreOrder::whereIn('status', ['checkin', 'diproses'])
            ->with(['user', 'checkin'])
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'type' => 'pre-order',
                    'kode' => $order->kode_booking,
                    'keterangan' => 'Pre-Order (' . $order->user->nama . ')',
                    'total' => $order->total,
                    'status' => $order->status === 'checkin' ? 'menunggu' : $order->status, // Map checkin status to menunggu for FIFO queue
                    'created_at' => $order->checkin ? $order->checkin->waktu_checkin : $order->created_at,
                    'estimasi_menit' => 15, // Default pre-order estimation
                ];
            });

        // 3. Gabungkan dan urutkan berdasarkan waktu masuk (created_at / checkin_time)
        return $dineInOrders->concat($preOrders)
            ->sortBy('created_at')
            ->values()
            ->toArray();
    }
}
