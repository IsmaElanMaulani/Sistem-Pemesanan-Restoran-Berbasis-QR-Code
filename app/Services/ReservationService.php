<?php

namespace App\Services;

use App\Models\Reservasi;
use Illuminate\Support\Facades\DB;

class ReservationService
{
    /**
     * Check if there is a reservation conflict on a specific date and time range.
     * Returns true if there is an overlap, false otherwise.
     */
    public function hasConflict(string $tanggal, string $jamMulai, string $jamSelesai, ?int $excludeId = null): bool
    {
        $query = Reservasi::where('tanggal', $tanggal)
            ->whereIn('status', ['menunggu', 'dikonfirmasi'])
            ->where(function ($q) use ($jamMulai, $jamSelesai) {
                $q->where('jam_mulai', '<', $jamSelesai)
                  ->where('jam_selesai', '>', $jamMulai);
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Create a reservation within a DB Transaction with lock to prevent race conditions.
     */
    public function createReservation(array $data): Reservasi
    {
        return DB::transaction(function () use ($data) {
            // Apply a write lock on the date to prevent concurrent bookings
            // We lock existing reservations for that date
            Reservasi::where('tanggal', $data['tanggal'])
                ->lockForUpdate()
                ->get();

            // Perform logical overlap check
            if ($this->hasConflict($data['tanggal'], $data['jam_mulai'], $data['jam_selesai'])) {
                throw new \Exception('Jadwal bentrok dengan reservasi lain yang sudah terdaftar. Silakan pilih tanggal atau jam lain.');
            }

            return Reservasi::create([
                'user_id' => $data['user_id'],
                'jenis_event' => $data['jenis_event'],
                'tanggal' => $data['tanggal'],
                'jam_mulai' => $data['jam_mulai'],
                'jam_selesai' => $data['jam_selesai'],
                'jumlah_tamu' => $data['jumlah_tamu'],
                'paket' => $data['paket'],
                'status' => 'menunggu', // Default status
                'total_biaya' => $data['total_biaya'],
            ]);
        });
    }
}
