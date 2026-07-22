<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=device-width">
    <title>Struk Pembayaran - {{ $order->kode_pesanan }}</title>
    <style>
        @page {
            size: 58mm auto;
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            line-height: 1.4;
            color: #000000;
            width: 58mm;
            padding: 4mm;
            margin: 0;
            box-sizing: border-box;
            background-color: #ffffff;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .separator {
            border-top: 1px dashed #000000;
            margin: 6px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 2px 0;
            vertical-align: top;
        }
        .item-row td {
            font-size: 10px;
        }
        .total-row td {
            font-weight: bold;
        }
        .footer {
            margin-top: 15px;
            font-size: 9px;
        }
        /* Mode cetak langsung menyembunyikan scrollbars & element browser lainnya */
        @media print {
            body {
                width: 58mm;
                padding: 2mm;
            }
        }
    </style>
</head>
<body>
    <div class="text-center">
        <div class="title">DUSUN MAHKOTA</div>
        <div>Restoran & Cafe Berbasis QR</div>
        <div class="separator"></div>
    </div>

    <!-- Metadata -->
    <table>
        <tr>
            <td>Nomor:</td>
            <td class="text-right">{{ $order->kode_pesanan }}</td>
        </tr>
        <tr>
            <td>Tanggal:</td>
            <td class="text-right">{{ $order->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Meja:</td>
            <td class="text-right">{{ $order->meja->no_meja }}</td>
        </tr>
        <tr>
            <td>Kasir:</td>
            <td class="text-right">{{ Auth::user()->nama }}</td>
        </tr>
        <tr>
            <td>Status:</td>
            <td class="text-right" style="font-weight: bold; text-transform: uppercase;">
                {{ $order->pembayaran ? $order->pembayaran->status : 'BELUM DIBAYAR' }}
            </td>
        </tr>
        @if($order->pembayaran)
        <tr>
            <td>Metode:</td>
            <td class="text-right" style="text-transform: uppercase;">
                {{ $order->pembayaran->metode }}
            </td>
        </tr>
        @endif
    </table>

    <div class="separator"></div>

    <!-- Items -->
    <table>
        @foreach($order->detailPesanan as $item)
            <tr class="item-row">
                <td colspan="2">{{ $item->menu->nama }}</td>
            </tr>
            <tr class="item-row">
                <td>{{ $item->qty }} x Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-right">Rp{{ number_format($item->qty * $item->harga_satuan, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="separator"></div>

    <!-- Totals -->
    <table>
        <tr class="total-row">
            <td>TOTAL:</td>
            <td class="text-right">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
        </tr>
        @if($order->pembayaran)
        <tr>
            <td>BAYAR:</td>
            <td class="text-right">Rp{{ number_format($order->pembayaran->nominal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>KEMBALI:</td>
            <td class="text-right">Rp{{ number_format($order->pembayaran->nominal - $order->total, 0, ',', '.') }}</td>
        </tr>
        @endif
    </table>

    <div class="separator"></div>

    <div class="text-center footer">
        Terima kasih atas kunjungan Anda!<br>
        Dusun Mahkota - Restoran & Cafe
    </div>

    <!-- Auto Print Script -->
    <script>
        window.onload = function() {
            window.print();
            // Setelah mencetak, tutup window otomatis jika dibuka via target="_blank"
            setTimeout(function() {
                window.close();
            }, 1000);
        }
    </script>
</body>
</html>
