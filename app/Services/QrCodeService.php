<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    /**
     * Generate SVG QR Code for a given table code.
     * The QR code will contain the direct link to the table's digital menu.
     */
    public function generateForMeja(string $kodeQr): string
    {
        $url = route('pelanggan.scan-meja', ['kode_qr' => $kodeQr]);
        return QrCode::size(250)->margin(1)->generate($url);
    }
}
