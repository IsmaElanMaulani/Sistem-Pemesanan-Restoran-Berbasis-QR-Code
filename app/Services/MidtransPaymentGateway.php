<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\PreOrder;
use App\Models\Reservasi;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransPaymentGateway implements PaymentGateway
{
    public function __construct()
    {
        Config::$serverKey = env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-dummy-key');
        Config::$isProduction = (bool) env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = (bool) env('MIDTRANS_IS_SANITIZED', true);
        Config::$is3ds = (bool) env('MIDTRANS_IS_3DS', true);
    }

    public function createTransaction($transaction): array
    {
        // 1. Tentukan prefix, kode, deskripsi, dan nominal
        $grossAmount = 0;
        $orderId = '';
        $itemDetails = [];

        if ($transaction instanceof Pesanan) {
            $orderId = 'DINE_' . $transaction->kode_pesanan . '_' . time();
            $grossAmount = (int) $transaction->total;
            $itemDetails[] = [
                'id' => $transaction->kode_pesanan,
                'price' => $grossAmount,
                'quantity' => 1,
                'name' => 'Pesanan Dine-In ' . $transaction->meja->no_meja
            ];
        } elseif ($transaction instanceof PreOrder) {
            $orderId = 'PRE_' . $transaction->kode_booking . '_' . time();
            $grossAmount = (int) $transaction->total;
            $itemDetails[] = [
                'id' => $transaction->kode_booking,
                'price' => $grossAmount,
                'quantity' => 1,
                'name' => 'Pre-Order Restoran Dusun Mahkota'
            ];
        } elseif ($transaction instanceof Reservasi) {
            $orderId = 'RES_' . $transaction->id . '_' . time();
            $grossAmount = (int) $transaction->total_biaya;
            $itemDetails[] = [
                'id' => 'RES-' . $transaction->id,
                'price' => $grossAmount,
                'quantity' => 1,
                'name' => 'Reservasi Event: ' . ucfirst($transaction->jenis_event)
            ];
        } else {
            throw new \Exception('Tipe transaksi tidak didukung.');
        }

        // 2. Siapkan parameter Snap Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $transaction->user ? $transaction->user->nama : 'Guest Customer',
                'email' => $transaction->user ? $transaction->user->email : 'customer@dusunmahkota.com',
                'phone' => $transaction->user ? $transaction->user->no_hp : '',
            ]
        ];

        // 3. Generate token & URL
        $snapToken = Snap::getSnapToken($params);
        $redirectUrl = Snap::getRedirectUrl($params);

        return [
            'token' => $snapToken,
            'redirect_url' => $redirectUrl,
            'order_id' => $orderId
        ];
    }

    public function handleNotification(array $payload): array
    {
        $serverKey = env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-dummy-key');
        
        // Validasi signature key untuk keamanan (wajib di production/sandbox)
        $orderId = $payload['order_id'] ?? '';
        $statusCode = $payload['status_code'] ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';
        $signatureKey = $payload['signature_key'] ?? '';

        $localSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($localSignature !== $signatureKey) {
            throw new \Exception('Tanda tangan (Signature) Midtrans tidak valid.');
        }

        $transactionStatus = $payload['transaction_status'] ?? '';
        $paymentType = $payload['payment_type'] ?? 'gateway';
        $fractionalAmount = (float) $grossAmount;

        $status = 'pending';
        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            $status = 'lunas';
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'])) {
            $status = 'gagal';
        }

        return [
            'order_id' => $orderId,
            'status' => $status,
            'metode' => $paymentType === 'qris' ? 'qris' : 'gateway',
            'nominal' => $fractionalAmount,
        ];
    }
}
