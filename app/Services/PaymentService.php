<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\PreOrder;
use App\Models\Reservasi;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    protected $paymentGateway;

    public function __construct(PaymentGateway $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    /**
     * Process webhook notification from Midtrans
     */
    public function processCallback(array $payload): array
    {
        return DB::transaction(function () use ($payload) {
            // 1. Parse payload via PaymentGateway layer
            $result = $this->paymentGateway->handleNotification($payload);

            $orderIdString = $result['order_id'];
            $status = $result['status']; // lunas | pending | gagal
            $metode = $result['metode'];
            $nominal = $result['nominal'];

            // Parse orderIdString (Format: PREFIX_IDENTIFIER_TIMESTAMP)
            $tokens = explode('_', $orderIdString);
            if (count($tokens) < 3) {
                throw new \Exception('ID Transaksi tidak dikenali.');
            }

            $prefix = $tokens[0];
            $identifier = $tokens[1];

            // 2. Find target model
            $model = null;
            if ($prefix === 'DINE') {
                $model = Pesanan::where('kode_pesanan', $identifier)->first();
            } elseif ($prefix === 'PRE') {
                $model = PreOrder::where('kode_booking', $identifier)->first();
            } elseif ($prefix === 'RES') {
                $model = Reservasi::find($identifier);
            }

            if (!$model) {
                throw new \Exception('Transaksi terkait tidak ditemukan untuk ID: ' . $identifier);
            }

            // 3. Find or create Pembayaran record
            $pembayaran = Pembayaran::where('paymentable_type', get_class($model))
                ->where('paymentable_id', $model->id)
                ->first();

            if (!$pembayaran) {
                $pembayaran = new Pembayaran([
                    'paymentable_type' => get_class($model),
                    'paymentable_id' => $model->id,
                    'metode' => $metode,
                    'status' => 'pending',
                    'nominal' => $nominal,
                ]);
            }

            // Update status
            $pembayaran->status = $status;
            $pembayaran->metode = $metode;
            
            if ($status === 'lunas') {
                $pembayaran->tanggal_bayar = now();

                // Update related model status if required
                if ($model instanceof Pesanan) {
                    $model->status = 'dibayar';
                    $model->save();
                    
                    // Mark table as available again once paid
                    $model->meja->update(['status' => 'tersedia']);
                }
            }

            $pembayaran->save();

            return [
                'model' => $model,
                'pembayaran' => $pembayaran,
                'status' => $status
            ];
        });
    }

    /**
     * Helper to manually pay cash (Kasir payment verifications)
     */
    public function payCash($transaction): Pembayaran
    {
        return DB::transaction(function () use ($transaction) {
            $nominal = 0;
            if ($transaction instanceof Pesanan) {
                $nominal = $transaction->total;
                $transaction->status = 'dibayar';
                $transaction->save();
                $transaction->meja->update(['status' => 'tersedia']);
            } elseif ($transaction instanceof PreOrder) {
                $nominal = $transaction->total;
            } elseif ($transaction instanceof Reservasi) {
                $nominal = $transaction->total_biaya;
            }

            $pembayaran = Pembayaran::updateOrCreate(
                [
                    'paymentable_type' => get_class($transaction),
                    'paymentable_id' => $transaction->id,
                ],
                [
                    'metode' => 'tunai',
                    'status' => 'lunas',
                    'nominal' => $nominal,
                    'tanggal_bayar' => now(),
                ]
            );

            return $pembayaran;
        });
    }
}
