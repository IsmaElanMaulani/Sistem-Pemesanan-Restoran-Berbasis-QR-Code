<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Reservasi;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $pelangganUser;
    protected $pelangganUser2;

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

        $this->pelangganUser = User::create([
            'username' => 'pelanggan',
            'nama' => 'Pelanggan 1',
            'email' => 'pelanggan@test.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
        ]);

        $this->pelangganUser2 = User::create([
            'username' => 'pelanggan2',
            'nama' => 'Pelanggan 2',
            'email' => 'pelanggan2@test.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
        ]);
    }

    /**
     * Test successful reservation submission
     */
    public function test_customer_can_create_reservation()
    {
        $response = $this->actingAs($this->pelangganUser)
            ->post(route('pelanggan.reservasi.store'), [
                'jenis_event' => 'wedding',
                'tanggal' => now()->addDays(5)->format('Y-m-d'),
                'jam_mulai' => '10:00',
                'jam_selesai' => '14:00',
                'jumlah_tamu' => 200,
                'paket' => 'Gold',
            ]);

        $response->assertRedirect(route('pelanggan.dashboard'));
        
        $this->assertDatabaseHas('reservasi', [
            'user_id' => $this->pelangganUser->id,
            'jenis_event' => 'wedding',
            'paket' => 'Gold',
            'jumlah_tamu' => 200,
            'status' => 'menunggu',
            'total_biaya' => 25000000.00 // Gold wedding package
        ]);
    }

    /**
     * Test double booking prevention (collision)
     */
    public function test_double_booking_prevention()
    {
        $targetDate = now()->addDays(10)->format('Y-m-d');

        // 1. Create first confirmed reservation (10:00 - 14:00)
        $res1 = Reservasi::create([
            'user_id' => $this->pelangganUser->id,
            'jenis_event' => 'meeting',
            'tanggal' => $targetDate,
            'jam_mulai' => '10:00',
            'jam_selesai' => '14:00',
            'jumlah_tamu' => 50,
            'paket' => 'Standard',
            'status' => 'dikonfirmasi',
            'total_biaya' => 2000000,
        ]);

        // 2. Try booking overlapping time: 12:00 - 16:00 (overlaps by 2 hours)
        $response1 = $this->actingAs($this->pelangganUser2)
            ->from(route('pelanggan.reservasi.index'))
            ->post(route('pelanggan.reservasi.store'), [
                'jenis_event' => 'meeting',
                'tanggal' => $targetDate,
                'jam_mulai' => '12:00',
                'jam_selesai' => '16:00',
                'jumlah_tamu' => 30,
                'paket' => 'Standard',
            ]);

        $response1->assertRedirect(route('pelanggan.reservasi.index'));
        $response1->assertSessionHas('error');
        
        // Assert that the second reservation was NOT created
        $this->assertEquals(1, Reservasi::count());

        // 3. Try booking touching time: 14:00 - 18:00 (does not overlap, just touches end of first)
        $response2 = $this->actingAs($this->pelangganUser2)
            ->post(route('pelanggan.reservasi.store'), [
                'jenis_event' => 'meeting',
                'tanggal' => $targetDate,
                'jam_mulai' => '14:00',
                'jam_selesai' => '18:00',
                'jumlah_tamu' => 30,
                'paket' => 'Standard',
            ]);

        // Should redirect to dashboard (success)
        $response2->assertRedirect(route('pelanggan.dashboard'));
        $this->assertEquals(2, Reservasi::count());
    }

    /**
     * Test admin confirmation and cancellation
     */
    public function test_admin_can_confirm_and_cancel_reservation()
    {
        $res = Reservasi::create([
            'user_id' => $this->pelangganUser->id,
            'jenis_event' => 'meeting',
            'tanggal' => now()->addDays(5)->format('Y-m-d'),
            'jam_mulai' => '10:00',
            'jam_selesai' => '14:00',
            'jumlah_tamu' => 50,
            'paket' => 'Standard',
            'status' => 'menunggu',
            'total_biaya' => 2000000,
        ]);

        // 1. Confirm
        $confirmResponse = $this->actingAs($this->adminUser)
            ->post(route('admin.reservasi.confirm', $res->id));

        $confirmResponse->assertRedirect();
        $this->assertEquals('dikonfirmasi', $res->fresh()->status);

        // 2. Cancel
        $cancelResponse = $this->actingAs($this->adminUser)
            ->post(route('admin.reservasi.cancel', $res->id));

        $cancelResponse->assertRedirect();
        $this->assertEquals('batal', $res->fresh()->status);
    }
}
