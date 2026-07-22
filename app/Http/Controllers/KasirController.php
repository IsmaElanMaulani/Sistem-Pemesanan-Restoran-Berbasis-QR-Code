<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Menu;
use App\Models\QrCodeMeja;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\PreOrder;
use App\Models\CheckinPreOrder;
use App\Services\OrderQueueService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KasirController extends Controller
{
    protected $orderQueueService;
    protected $paymentService;

    public function __construct(OrderQueueService $orderQueueService, PaymentService $paymentService)
    {
        $this->orderQueueService = $orderQueueService;
        $this->paymentService = $paymentService;
    }

    /**
     * Dashboard FIFO Queue
     */
    public function dashboard()
    {
        $queue = $this->orderQueueService->getCashierQueue();
        return view('kasir.dashboard', compact('queue'));
    }

    /**
     * API for Real-Time AJAX Polling (Kasir Dashboard)
     */
    public function apiQueue()
    {
        $queue = $this->orderQueueService->getCashierQueue();
        return response()->json(['queue' => $queue]);
    }

    /**
     * Update Status Pesanan (Dine-in / Pre-order)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|in:dine-in,pre-order',
            'status' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            if ($request->type === 'dine-in') {
                $order = Pesanan::findOrFail($id);
                $oldStatus = $order->status;
                $order->status = $request->status;
                $order->save();

                // Jika status diubah jadi dibayar, catat pembayaran tunai
                if ($request->status === 'dibayar') {
                    $this->paymentService->payCash($order);
                }
            } else {
                $order = PreOrder::findOrFail($id);
                $order->status = $request->status; // checkin -> diproses -> selesai -> batal
                $order->save();
                
                if ($request->status === 'selesai') {
                    $this->paymentService->payCash($order);
                }
            }

            DB::commit();
            return back()->with('success', 'Status pesanan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Form Check-In Pre-Order
     */
    public function showCheckinForm()
    {
        return view('kasir.checkin');
    }

    /**
     * Proses Check-In Pre-Order (Verify Booking Code)
     */
    public function checkin(Request $request)
    {
        $request->validate([
            'kode_booking' => 'required|string',
        ]);

        $booking = PreOrder::where('kode_booking', strtoupper($request->kode_booking))->first();

        if (!$booking) {
            return back()->with('error', 'Kode booking tidak valid atau tidak ditemukan.')->withInput();
        }

        if ($booking->status !== 'menunggu') {
            return back()->with('error', 'Booking ini sudah check-in atau statusnya sudah diubah (' . $booking->status . ').')->withInput();
        }

        DB::beginTransaction();
        try {
            // Catat checkin
            CheckinPreOrder::create([
                'pre_order_id' => $booking->id,
                'kasir_id' => Auth::id(),
                'waktu_checkin' => now(),
                'status_checkin' => 'Sukses',
            ]);

            // Update status Pre-Order ke checkin (masuk ke antrean dapur FIFO)
            $booking->status = 'checkin';
            $booking->save();

            DB::commit();

            return redirect()->route('kasir.dashboard')->with('success', 'Check-in berhasil untuk Booking ' . $booking->kode_booking . '. Pesanan diteruskan ke dapur.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Manual Order Index (Form input manual kasir)
     */
    public function showManualOrder()
    {
        $menus = Menu::where('is_preorder', false)->get();
        $tables = QrCodeMeja::where('status', 'tersedia')->get();
        return view('kasir.manual-order', compact('menus', 'tables'));
    }

    /**
     * Simpan Manual Order Kasir
     */
    public function storeManualOrder(Request $request)
    {
        $request->validate([
            'qr_code_meja_id' => 'required|exists:qr_code_meja,id',
            'items' => 'required|array',
            'items.*.menu_id' => 'required|exists:menu,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $meja = QrCodeMeja::findOrFail($request->qr_code_meja_id);

        DB::beginTransaction();
        try {
            $total = 0;
            $detailItems = [];

            foreach ($request->items as $item) {
                $menu = Menu::lockForUpdate()->find($item['menu_id']);
                
                if (!$menu || $menu->stok < $item['qty']) {
                    throw new \Exception('Stok menu ' . ($menu ? $menu->nama_menu : '') . ' tidak mencukupi.');
                }

                $menu->stok -= $item['qty'];
                $menu->save();

                $subtotal = $menu->harga * $item['qty'];
                $total += $subtotal;

                $detailItems[] = [
                    'menu_id' => $menu->id,
                    'qty' => $item['qty'],
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $subtotal,
                ];
            }

            $kodePesanan = 'DINE-' . strtoupper(Str::random(6));
            
            // Buat pesanan langsung dengan status 'diproses' / 'menunggu'
            $pesanan = Pesanan::create([
                'user_id' => null, // Manual input kasir, no user attached
                'qr_code_meja_id' => $meja->id,
                'kode_pesanan' => $kodePesanan,
                'total' => $total,
                'status' => 'diproses', // Kasir input biasanya langsung dimasak
                'estimasi_menit' => 15,
            ]);

            foreach ($detailItems as $detail) {
                $pesanan->detailPesanan()->create($detail);
            }

            // Tandai meja terpakai
            $meja->update(['status' => 'terpakai']);

            DB::commit();

            return redirect()->route('kasir.dashboard')->with('success', 'Pesanan manual meja ' . $meja->no_meja . ' berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Cetak Struk Kasir (Thermal 58mm/80mm)
     */
    public function printReceipt($id)
    {
        $order = Pesanan::with(['meja', 'detailPesanan.menu', 'pembayaran'])->findOrFail($id);
        return view('kasir.print', compact('order'));
    }
}
