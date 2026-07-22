<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\PreOrder;
use App\Models\Reservasi;
use App\Services\PaymentGateway;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $paymentGateway;
    protected $paymentService;

    public function __construct(PaymentGateway $paymentGateway, PaymentService $paymentService)
    {
        $this->paymentGateway = $paymentGateway;
        $this->paymentService = $paymentService;
    }

    /**
     * Redirect to Midtrans Payment page
     */
    public function pay($type, $id)
    {
        $model = null;
        if ($type === 'dine-in') {
            $model = Pesanan::findOrFail($id);
        } elseif ($type === 'pre-order') {
            $model = PreOrder::findOrFail($id);
        } elseif ($type === 'reservasi') {
            $model = Reservasi::findOrFail($id);
        } else {
            return back()->with('error', 'Tipe transaksi tidak valid.');
        }

        try {
            $result = $this->paymentGateway->createTransaction($model);
            
            // Redirect ke halaman pembayaran Midtrans Snap
            return redirect($result['redirect_url']);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pembayaran ke gateway: ' . $e->getMessage());
        }
    }

    /**
     * Webhook Callback handler from Midtrans
     */
    public function callback(Request $request)
    {
        $payload = $request->all();
        
        Log::info('Midtrans Webhook Callback Received:', $payload);

        try {
            $result = $this->paymentService->processCallback($payload);
            
            return response()->json([
                'success' => true,
                'message' => 'Status pembayaran berhasil diproses.',
                'status' => $result['status']
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans Webhook Callback Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
