<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\QrCodeMeja;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\PreOrder;
use App\Models\DetailPreOrder;
use App\Services\OrderQueueService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CustomerController extends Controller
{
    protected $orderQueueService;

    public function __construct(OrderQueueService $orderQueueService)
    {
        $this->orderQueueService = $orderQueueService;
    }

    /**
     * Scan QR Meja
     */
    public function scanMeja($kode_qr)
    {
        $meja = QrCodeMeja::where('kode_qr', $kode_qr)->first();
        
        if (!$meja) {
            return redirect()->route('login')->with('error', 'QR Code Meja tidak valid.');
        }

        // Set meja aktif di session
        session([
            'active_meja_id' => $meja->id,
            'active_meja_no' => $meja->no_meja,
            'active_meja_kode' => $meja->kode_qr
        ]);

        // Opsional: perbarui status meja jadi terpakai
        $meja->update(['status' => 'terpakai']);

        return redirect()->route('pelanggan.menu')->with('success', 'Selamat datang! Anda memesan di ' . $meja->no_meja);
    }

    /**
     * Menu Digital
     */
    public function menu(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('kategori');

        // Khusus dine-in, menu preorder disembunyikan
        // Khusus preorder, hanya tampilkan menu preorder
        $isPreorderRequest = $request->has('preorder') && $request->input('preorder') == 1;

        $query = Menu::query()->with('kategori');

        if ($isPreorderRequest) {
            $query->where('is_preorder', true);
        } else {
            $query->where('is_preorder', false);
        }

        if ($search) {
            $query->where('nama_menu', 'like', '%' . $search . '%');
        }

        if ($categoryId) {
            $query->where('kategori_menu_id', $categoryId);
        }

        $menus = $query->get();
        $categories = KategoriMenu::all();

        return view('pelanggan.menu', compact('menus', 'categories', 'isPreorderRequest'));
    }

    /**
     * Tampilkan Keranjang / Checkout Form
     */
    public function checkout()
    {
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('pelanggan.menu')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('pelanggan.checkout', compact('cart', 'total'));
    }

    /**
     * Submit Pesanan Dine-In
     */
    public function storeOrder(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('pelanggan.menu')->with('error', 'Keranjang kosong.');
        }

        $mejaId = session('active_meja_id');
        if (!$mejaId) {
            return redirect()->route('pelanggan.menu')->with('error', 'Silakan scan QR Code Meja terlebih dahulu.');
        }

        $meja = QrCodeMeja::find($mejaId);
        if (!$meja) {
            return redirect()->route('pelanggan.menu')->with('error', 'Meja tidak ditemukan.');
        }

        // Mulai transaksi DB
        DB::beginTransaction();
        try {
            // Hitung total dan kurangi stok
            $total = 0;
            $detailItems = [];

            foreach ($cart as $menuId => $item) {
                $menu = Menu::lockForUpdate()->find($menuId);
                
                if (!$menu || $menu->stok < $item['qty']) {
                    throw new \Exception('Stok menu ' . ($menu ? $menu->nama_menu : '') . ' tidak mencukupi atau menu tidak ditemukan.');
                }

                // Kurangi stok
                $menu->stok -= $item['qty'];
                $menu->save();

                $subtotal = $item['harga'] * $item['qty'];
                $total += $subtotal;

                $detailItems[] = [
                    'menu_id' => $menu->id,
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga'],
                    'subtotal' => $subtotal,
                ];
            }

            // Buat pesanan
            $kodePesanan = 'DINE-' . strtoupper(Str::random(6));
            $pesanan = Pesanan::create([
                'user_id' => Auth::id(),
                'qr_code_meja_id' => $meja->id,
                'kode_pesanan' => $kodePesanan,
                'total' => $total,
                'status' => 'menunggu',
                'estimasi_menit' => 15,
            ]);

            // Save detail
            foreach ($detailItems as $detail) {
                $pesanan->detailPesanan()->create($detail);
            }

            // Hitung estimasi waktu tunggu real-time FIFO
            $pesanan->estimasi_menit = $this->orderQueueService->calculateEstimatedTime($pesanan);
            $pesanan->save();

            // Clear session cart
            session()->forget('cart');

            DB::commit();

            return redirect()->route('pelanggan.track-order', $pesanan->kode_pesanan)
                ->with('success', 'Pesanan berhasil dibuat! Silakan menunggu konfirmasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Pelacakan Status Pesanan Dine-in
     */
    public function trackOrder($kode_pesanan)
    {
        $order = Pesanan::where('kode_pesanan', $kode_pesanan)
            ->with(['meja', 'detailPesanan.menu', 'pembayaran'])
            ->firstOrFail();

        $posisiAntrean = $this->orderQueueService->getQueuePosition($order);
        $estimasiWaktu = $this->orderQueueService->calculateEstimatedTime($order);

        return view('pelanggan.track-order', compact('order', 'posisiAntrean', 'estimasiWaktu'));
    }

    /**
     * Dashboard Pelanggan
     */
    public function dashboard()
    {
        $userId = Auth::id();
        $recentOrders = Pesanan::where('user_id', $userId)->with(['meja', 'pembayaran'])->latest()->take(5)->get();
        $recentPreorders = PreOrder::where('user_id', $userId)->with('pembayaran')->latest()->take(5)->get();
        
        return view('pelanggan.dashboard', compact('recentOrders', 'recentPreorders'));
    }

    // --- FITUR PRE-ORDER ---

    public function showPreorderForm()
    {
        // Hanya menu preorder
        $menus = Menu::where('is_preorder', true)->get();
        return view('pelanggan.preorder.create', compact('menus'));
    }

    public function storePreorder(Request $request)
    {
        $request->validate([
            'jadwal_kedatangan' => 'required|date_format:Y-m-d\TH:i|after:now',
            'items' => 'required|array',
            'items.*.menu_id' => 'required|exists:menu,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $total = 0;
            $detailItems = [];

            foreach ($request->items as $item) {
                $menu = Menu::lockForUpdate()->find($item['menu_id']);
                
                if (!$menu || !$menu->is_preorder) {
                    throw new \Exception('Menu bukan untuk Pre-Order.');
                }

                if ($menu->stok < $item['qty']) {
                    throw new \Exception('Stok menu ' . $menu->nama_menu . ' tidak mencukupi.');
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

            $kodeBooking = 'BK-' . strtoupper(Str::random(6));
            $preOrder = PreOrder::create([
                'user_id' => Auth::id(),
                'kode_booking' => $kodeBooking,
                'tanggal_pesan' => today(),
                'jadwal_kedatangan' => Carbon::parse($request->jadwal_kedatangan),
                'status' => 'menunggu',
                'total' => $total,
            ]);

            foreach ($detailItems as $detail) {
                $preOrder->detailPreOrder()->create($detail);
            }

            DB::commit();

            return redirect()->route('pelanggan.dashboard')->with('success', 'Pre-Order berhasil dibuat dengan Kode Booking: ' . $kodeBooking . '. Tunjukkan kode ini kepada kasir saat kedatangan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function apiTrackOrder($kode_pesanan)
    {
        $order = Pesanan::where('kode_pesanan', $kode_pesanan)->first();
        if (!$order) {
            return response()->json(['error' => 'Not found'], 404);
        }

        return response()->json([
            'status' => $order->status,
            'posisi' => $this->orderQueueService->getQueuePosition($order),
            'estimasi' => $this->orderQueueService->calculateEstimatedTime($order),
        ]);
    }
}
