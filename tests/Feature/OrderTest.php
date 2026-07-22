<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\QrCodeMeja;
use App\Models\Pesanan;
use App\Models\PreOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $kasirUser;
    protected $pelangganUser;
    protected $kategori;
    protected $menuDineIn;
    protected $menuPreOrder;
    protected $meja;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup users
        $this->adminUser = User::create([
            'username' => 'admin',
            'nama' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->kasirUser = User::create([
            'username' => 'kasir',
            'nama' => 'Kasir',
            'email' => 'kasir@test.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        $this->pelangganUser = User::create([
            'username' => 'pelanggan',
            'nama' => 'Pelanggan',
            'email' => 'pelanggan@test.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
        ]);

        // Setup master data
        $this->kategori = KategoriMenu::create([
            'nama_kategori' => 'Makanan',
            'deskripsi' => 'Makanan berat',
        ]);

        $this->menuDineIn = Menu::create([
            'kategori_menu_id' => $this->kategori->id,
            'nama_menu' => 'Nasi Goreng',
            'harga' => 20000,
            'stok' => 10,
            'is_preorder' => false,
        ]);

        $this->menuPreOrder = Menu::create([
            'kategori_menu_id' => $this->kategori->id,
            'nama_menu' => 'Nasi Tumpeng',
            'harga' => 100000,
            'stok' => 5,
            'is_preorder' => true,
        ]);

        $this->meja = QrCodeMeja::create([
            'no_meja' => 'Meja 01',
            'kode_qr' => 'MEJA01',
            'status' => 'tersedia',
        ]);
    }

    /**
     * Test Dine-In Order Flow: scan QR -> add to cart -> checkout
     */
    public function test_customer_can_place_dine_in_order()
    {
        // 1. Scan QR Meja
        $response = $this->get(route('pelanggan.scan-meja', $this->meja->kode_qr));
        $response->assertRedirect(route('pelanggan.menu'));
        $this->assertEquals($this->meja->id, session('active_meja_id'));

        // 2. Add item to cart
        $cartResponse = $this->post('/cart/add', [
            'menu_id' => $this->menuDineIn->id,
            'qty' => 2,
        ]);
        $cartResponse->assertStatus(200);
        $this->assertArrayHasKey($this->menuDineIn->id, session('cart'));

        // 3. Checkout Dine-In
        $checkoutResponse = $this->actingAs($this->pelangganUser)
            ->post(route('pelanggan.checkout.store'), [
                'catatan' => 'Pedas sedang',
            ]);

        // Verify redirect to track order
        $order = Pesanan::first();
        $this->assertNotNull($order);
        $checkoutResponse->assertRedirect(route('pelanggan.track-order', $order->kode_pesanan));

        // Verify database records
        $this->assertDatabaseHas('pesanan', [
            'kode_pesanan' => $order->kode_pesanan,
            'user_id' => $this->pelangganUser->id,
            'total' => 40000.00,
            'status' => 'menunggu',
        ]);

        $this->assertDatabaseHas('detail_pesanan', [
            'pesanan_id' => $order->id,
            'menu_id' => $this->menuDineIn->id,
            'qty' => 2,
            'harga_satuan' => 20000.00,
        ]);

        // Verify stock is decremented
        $this->menuDineIn->refresh();
        $this->assertEquals(8, $this->menuDineIn->stok);
    }

    /**
     * Test Pre-Order Flow: place preorder -> cashier check-in
     */
    public function test_preorder_and_cashier_checkin()
    {
        // 1. Make Pre-order booking
        $preorderResponse = $this->actingAs($this->pelangganUser)
            ->post(route('pelanggan.preorder.store'), [
                'jadwal_kedatangan' => now()->addHours(2)->format('Y-m-d\TH:i'),
                'items' => [
                    [
                        'menu_id' => $this->menuPreOrder->id,
                        'qty' => 1,
                    ]
                ]
            ]);

        $preorderResponse->assertRedirect(route('pelanggan.dashboard'));

        $preOrder = PreOrder::first();
        $this->assertNotNull($preOrder);
        $this->assertEquals('menunggu', $preOrder->status);
        $this->assertEquals(100000.00, $this->menuPreOrder->fresh()->harga); // Check price placeholder

        // Verify stock decremented
        $this->assertEquals(4, $this->menuPreOrder->fresh()->stok);

        // 2. Cashier check-in verification
        $checkinResponse = $this->actingAs($this->kasirUser)
            ->post(route('kasir.checkin.store'), [
                'kode_booking' => $preOrder->kode_booking,
            ]);

        $checkinResponse->assertRedirect(route('kasir.dashboard'));
        
        $preOrder->refresh();
        $this->assertEquals('checkin', $preOrder->status);
        $this->assertDatabaseHas('checkin_preorder', [
            'pre_order_id' => $preOrder->id,
            'kasir_id' => $this->kasirUser->id,
        ]);
    }
}
