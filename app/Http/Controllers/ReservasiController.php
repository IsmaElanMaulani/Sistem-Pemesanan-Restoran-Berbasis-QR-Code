<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    protected $reservationService;

    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    /**
     * Tampilkan halaman reservasi untuk pelanggan (dan tamu untuk sekedar melihat kalender)
     */
    public function index()
    {
        return view('pelanggan.reservasi.index');
    }

    /**
     * API data reservasi untuk FullCalendar JS
     */
    public function apiReservations()
    {
        $reservations = Reservasi::whereIn('status', ['menunggu', 'dikonfirmasi'])->get();

        $events = $reservations->map(function ($res) {
            // Gabungkan tanggal dan jam menjadi ISO 8601
            $start = $res->tanggal->format('Y-m-d') . 'T' . $res->jam_mulai;
            $end = $res->tanggal->format('Y-m-d') . 'T' . $res->jam_selesai;
            
            $color = $res->status === 'dikonfirmasi' ? '#10b981' : '#f59e0b'; // Hijau dikonfirmasi, Amber menunggu

            return [
                'id' => $res->id,
                'title' => strtoupper($res->jenis_event) . ' (' . ($res->status === 'dikonfirmasi' ? 'Terisi' : 'Booking Pending') . ')',
                'start' => $start,
                'end' => $end,
                'backgroundColor' => $color,
                'borderColor' => $color,
                'textColor' => '#ffffff',
                'allDay' => false
            ];
        });

        return response()->json($events);
    }

    /**
     * Proses pembuatan reservasi oleh pelanggan
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_event' => 'required|in:wedding,meeting',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'jumlah_tamu' => 'required|integer|min:1',
            'paket' => 'required|string|max:255',
        ]);

        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk membuat reservasi.');
        }

        // Tentukan biaya dasar paket (contoh simulasi harga paket)
        $biayaPaket = 0;
        if ($request->jenis_event === 'wedding') {
            // Wedding packages
            if ($request->paket === 'Silver') $biayaPaket = 15000000;
            elseif ($request->paket === 'Gold') $biayaPaket = 25000000;
            else $biayaPaket = 35000000; // Platinum
        } else {
            // Meeting packages
            if ($request->paket === 'Standard') $biayaPaket = 2000000;
            else $biayaPaket = 4500000; // Executive
        }

        // Total biaya = biaya paket dasar
        $totalBiaya = $biayaPaket;

        try {
            $reservation = $this->reservationService->createReservation([
                'user_id' => Auth::id(),
                'jenis_event' => $request->jenis_event,
                'tanggal' => $request->tanggal,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'jumlah_tamu' => $request->jumlah_tamu,
                'paket' => $request->paket,
                'total_biaya' => $totalBiaya,
            ]);

            return redirect()->route('pelanggan.dashboard')->with('success', 'Reservasi event ' . $reservation->jenis_event . ' berhasil diajukan untuk tanggal ' . $reservation->tanggal->format('d M Y') . '. Silakan tunggu konfirmasi Admin.');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Dashboard Reservasi untuk Admin
     */
    public function adminIndex()
    {
        $reservations = Reservasi::with('user')->latest()->get();
        return view('admin.reservasi.index', compact('reservations'));
    }

    /**
     * Konfirmasi Reservasi oleh Admin
     */
    public function confirm($id)
    {
        $res = Reservasi::findOrFail($id);
        
        // Sebelum konfirmasi, pastikan tidak bentrok dengan reservasi yang lain
        if ($this->reservationService->hasConflict($res->tanggal->format('Y-m-d'), $res->jam_mulai, $res->jam_selesai, $res->id)) {
            return back()->with('error', 'Tidak dapat mengonfirmasi. Ada reservasi lain pada slot waktu yang sama.');
        }

        $res->status = 'dikonfirmasi';
        $res->save();

        return back()->with('success', 'Reservasi berhasil dikonfirmasi.');
    }

    /**
     * Batalkan Reservasi oleh Admin
     */
    public function cancel($id)
    {
        $res = Reservasi::findOrFail($id);
        $res->status = 'batal';
        $res->save();

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
