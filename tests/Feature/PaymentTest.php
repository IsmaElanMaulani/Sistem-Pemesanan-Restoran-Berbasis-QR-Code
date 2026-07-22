<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\QrCodeMeja;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $meja;
    protected $menu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'username' => 'admin',
            'nama' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->meja = QrCodeMeja::create([
            'no_meja' => 'Meja VIP 1',
            'kode_qr' => 'MEJAVIP1',
            'status' => 'terpakai',
        ]);

        $kategori = KategoriMenu::create(['nama_kategori' => 'Makanan']);
        $this->menu = Menu::create([
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Sate Ayam Dusun',
            'deskripsi' => 'Sate ayam bumbu kacang',
            'harga' => 50000.00,
            'stok' => 20,
            'is_preorder' => false,
        ]);
    }

    /**
     * Test successful Midtrans settlement webhook callback
     */
    public function test_midtrans_callback_settlement_success()
    {
        // 1. Create a pending order
        $pesanan = Pesanan::create([
            'user_id' => null,
            'qr_code_meja_id' => $this->meja->id,
            'kode_pesanan' => 'ORD99999',
            'nama_pelanggan' => 'Andi',
            'status' => 'menunggu',
            'total' => 50000.00,
            'estimasi_menit' => 15,
        ]);

        $orderId = 'DINE_' . $pesanan->kode_pesanan . '_123456789';
        $statusCode = '200';
        $grossAmount = '50000.00';
        $serverKey = env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-dummy-key');
        
        // Generate valid signature
        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        // 2. Post callback notification (CSRF should be bypassed)
        $response = $this->postJson(route('payment.callback'), [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signatureKey,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['status' => 'lunas']);

        // Assert payment record is created as lunas
        $this->assertDatabaseHas('pembayaran', [
            'paymentable_type' => Pesanan::class,
            'paymentable_id' => $pesanan->id,
            'status' => 'lunas',
            'metode' => 'qris',
            'nominal' => 50000.00
        ]);

        // Assert order status updated to paid and table is back to available
        $this->assertEquals('dibayar', $pesanan->fresh()->status);
        $this->assertEquals('tersedia', $this->meja->fresh()->status);
    }

    /**
     * Test failed Midtrans webhook callback
     */
    public function test_midtrans_callback_failure()
    {
        $pesanan = Pesanan::create([
            'user_id' => null,
            'qr_code_meja_id' => $this->meja->id,
            'kode_pesanan' => 'ORD88888',
            'nama_pelanggan' => 'Andi',
            'status' => 'menunggu',
            'total' => 50000.00,
            'estimasi_menit' => 15,
        ]);

        $orderId = 'DINE_' . $pesanan->kode_pesanan . '_123456789';
        $statusCode = '400';
        $grossAmount = '50000.00';
        $serverKey = env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-dummy-key');
        
        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        $response = $this->postJson(route('payment.callback'), [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signatureKey,
            'transaction_status' => 'expire',
            'payment_type' => 'qris',
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['status' => 'gagal']);

        $this->assertDatabaseHas('pembayaran', [
            'paymentable_type' => Pesanan::class,
            'paymentable_id' => $pesanan->id,
            'status' => 'gagal'
        ]);

        // Order status shouldn't change to paid
        $this->assertEquals('menunggu', $pesanan->fresh()->status);
    }

    /**
     * Test callback rejects invalid signature key
     */
    public function test_midtrans_callback_invalid_signature_rejected()
    {
        $response = $this->postJson(route('payment.callback'), [
            'order_id' => 'DINE_DUMMY_123',
            'status_code' => '200',
            'gross_amount' => '1000.00',
            'signature_key' => 'wrong_signature_key_here',
            'transaction_status' => 'settlement',
        ]);

        $response->assertStatus(400);
    }
}
