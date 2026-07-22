<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminMejaController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::user()->role === 'kasir') {
            return redirect()->route('kasir.dashboard');
        }
        return redirect()->route('pelanggan.dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Guest & Customer Dine-In Scan QR
Route::get('/meja/{kode_qr}', [CustomerController::class, 'scanMeja'])->name('pelanggan.scan-meja');

// Digital Menu & Cart Ajax Routes
Route::get('/menu', [CustomerController::class, 'menu'])->name('pelanggan.menu');
Route::get('/cart', [CartController::class, 'index']);

// Reservasi Event (Guest-friendly view)
Route::get('/reservasi', [ReservasiController::class, 'index'])->name('pelanggan.reservasi.index');
Route::get('/api/reservations', [ReservasiController::class, 'apiReservations'])->name('api.reservations');
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/update', [CartController::class, 'update']);
Route::post('/cart/remove', [CartController::class, 'remove']);

// Checkout & Order Tracking (Dine-In)
Route::get('/checkout', [CustomerController::class, 'checkout'])->name('pelanggan.checkout');
Route::post('/checkout', [CustomerController::class, 'storeOrder'])->name('pelanggan.checkout.store');
Route::get('/pesanan/{kode_pesanan}', [CustomerController::class, 'trackOrder'])->name('pelanggan.track-order');
Route::get('/api/order/track/{kode_pesanan}', [CustomerController::class, 'apiTrackOrder']);

// Customer Auth-only Routes
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('pelanggan.dashboard');
    Route::get('/preorder/create', [CustomerController::class, 'showPreorderForm'])->name('pelanggan.preorder.create');
    Route::post('/preorder', [CustomerController::class, 'storePreorder'])->name('pelanggan.preorder.store');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('pelanggan.reservasi.store');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Laporan Penjualan
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/laporan/export', [AdminController::class, 'exportLaporan'])->name('admin.laporan.export');
    
    // CRUD Kategori
    Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('admin.kategori.index');
    Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('admin.kategori.store');
    Route::put('/kategori/{id}', [AdminKategoriController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/kategori/{id}', [AdminKategoriController::class, 'destroy'])->name('admin.kategori.destroy');

    // CRUD Menu
    Route::get('/menu', [AdminMenuController::class, 'index'])->name('admin.menu.index');
    Route::post('/menu', [AdminMenuController::class, 'store'])->name('admin.menu.store');
    Route::put('/menu/{id}', [AdminMenuController::class, 'update'])->name('admin.menu.update');
    Route::delete('/menu/{id}', [AdminMenuController::class, 'destroy'])->name('admin.menu.destroy');

    // CRUD Meja
    Route::get('/meja', [AdminMejaController::class, 'index'])->name('admin.meja.index');
    Route::post('/meja', [AdminMejaController::class, 'store'])->name('admin.meja.store');
    Route::put('/meja/{id}', [AdminMejaController::class, 'update'])->name('admin.meja.update');
    Route::delete('/meja/{id}', [AdminMejaController::class, 'destroy'])->name('admin.meja.destroy');

    // Reservasi Admin Management
    Route::get('/reservasi', [ReservasiController::class, 'adminIndex'])->name('admin.reservasi.index');
    Route::post('/reservasi/{id}/confirm', [ReservasiController::class, 'confirm'])->name('admin.reservasi.confirm');
    Route::post('/reservasi/{id}/cancel', [ReservasiController::class, 'cancel'])->name('admin.reservasi.cancel');
});

// Kasir Routes
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->group(function () {
    Route::get('/dashboard', [KasirController::class, 'dashboard'])->name('kasir.dashboard');
    Route::post('/order/{id}/update-status', [KasirController::class, 'updateStatus']);
    
    // Pre-order Checkin
    Route::get('/checkin', [KasirController::class, 'showCheckinForm'])->name('kasir.checkin.show');
    Route::post('/checkin', [KasirController::class, 'checkin'])->name('kasir.checkin.store');

    // Manual Walk-In Order
    Route::get('/manual-order', [KasirController::class, 'showManualOrder'])->name('kasir.manual-order.index');
    Route::post('/manual-order', [KasirController::class, 'storeManualOrder'])->name('kasir.manual-order.store');

    // Cetak Struk Kasir
    Route::get('/order/{id}/print', [KasirController::class, 'printReceipt'])->name('kasir.order.print');
});

// Real-Time Queue Polling Endpoint for Kasir
Route::get('/api/kasir/queue', [KasirController::class, 'apiQueue'])->middleware(['auth', 'role:kasir']);

// Payment routes
Route::post('/api/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/pembayaran/pay/{type}/{id}', [PaymentController::class, 'pay'])->name('payment.pay')->middleware('auth');
