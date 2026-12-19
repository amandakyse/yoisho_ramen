<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Yoisho Ramen</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            background: #f3f3f3;
            font-family: Arial, sans-serif;
            color: #222;
        }

        .receipt {
            width: 58mm;
            max-width: 100%;
            margin: 0 auto;
            padding: 5mm 3mm;
            background: white;
            font-size: 11px;
        }

        .header {
            text-align: center;
            margin-bottom: 12px;
        }

        .header h2 {
            margin: 0 0 5px;
            font-size: 18px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .divider {
            border-top: 1px dashed #333;
            margin: 9px 0;
        }

        .info {
            font-size: 10px;
            line-height: 1.7;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 5px;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .items th {
            text-align: left;
            padding: 5px 0;
            border-bottom: 1px dashed #333;
        }

        .items td {
            padding: 5px 0;
            vertical-align: top;
        }

        .items .right {
            text-align: right;
        }

        .menu-name {
            font-weight: bold;
            word-break: break-word;
        }

        .menu-detail {
            font-size: 9px;
            margin-top: 3px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 6px 0;
            font-size: 11px;
        }

        .grand-total {
            font-size: 13px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 10px;
            line-height: 1.6;
        }

        .actions {
            width: 58mm;
            max-width: 100%;
            margin: 15px auto;
            display: flex;
            gap: 8px;
        }

        .actions button,
        .actions a {
            flex: 1;
            padding: 10px 5px;
            border: none;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            font-size: 11px;
            cursor: pointer;
        }

        .print-button {
            background: #8b2525;
            color: white;
        }

        .back-button {
            background: #ddd;
            color: #222;
        }

        @media print {
            @page {
                size: 58mm auto;
                margin: 0;
            }

            body {
                padding: 0;
                margin: 0;
                background: white;
            }

            .receipt {
                width: 58mm;
                max-width: none;
                margin: 0;
                padding: 3mm;
            }

            .actions {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    @php
        $total = (float) $pesanan->total_harga;
        $bayar = (float) $pembayaran->jumlah_bayar;
        $kembalian = max(0, $bayar - $total);

        $rupiah = function ($angka) {
            return 'Rp ' . number_format((float) $angka, 0, ',', '.');
        };
    @endphp

    <div class="receipt">

        <div class="header">
            <h2>YOISHO RAMEN</h2>
            <p>Terima kasih telah berkunjung!</p>
            <p>Selamat menikmati hidangan kami.</p>
        </div>

        <div class="divider"></div>

        <div class="info">
            <div class="info-row">
                <span>No. Pesanan</span>
                <strong>{{ $pesanan->nomor_pesanan }}</strong>
            </div>

            <div class="info-row">
                <span>No. Meja</span>
                <strong>{{ $pesanan->nomor_meja }}</strong>
            </div>

            <div class="info-row">
                <span>Tanggal</span>
                <span>
                    {{ $pesanan->waktu_pesanan ? $pesanan->waktu_pesanan->format('d/m/Y H:i') : '-' }}
                </span>
            </div>

            <div class="info-row">
                <span>Customer</span>
                <span>
                    {{ $pesanan->customer->nama_customer ?? 'Pelanggan' }}
                </span>
            </div>

            <div class="info-row">
                <span>Pembayaran</span>
                <strong>{{ strtoupper($pembayaran->metode_pembayaran) }}</strong>
            </div>

            <div class="info-row">
                <span>Waktu Bayar</span>
                <span>
                    {{ $pembayaran->waktu_pembayaran ? $pembayaran->waktu_pembayaran->format('d/m/Y H:i') : '-' }}
                </span>
            </div>
        </div>

        <div class="divider"></div>

        <table class="items">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th class="right">Qty</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($pesanan->detailPesanan as $detail)
                    <tr>
                        <td>
                            <div class="menu-name">
                                {{ $detail->menu->nama_menu ?? 'Menu' }}
                            </div>
                            <div class="menu-detail">
                                {{ $rupiah($detail->harga_satuan) }} / item
                            </div>
                        </td>

                        <td class="right">
                            {{ $detail->jumlah }}
                        </td>

                        <td class="right">
                            {{ $rupiah($detail->subtotal) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <div class="total-row grand-total">
            <span>TOTAL</span>
            <span>{{ $rupiah($total) }}</span>
        </div>

        <div class="total-row">
            <span>Jumlah Bayar</span>
            <span>{{ $rupiah($bayar) }}</span>
        </div>

        @if (strtolower($pembayaran->metode_pembayaran) === 'tunai')
            <div class="total-row">
                <span>Kembalian</span>
                <span>{{ $rupiah($kembalian) }}</span>
            </div>
        @endif

        <div class="divider"></div>

        <div class="info-row">
            <span>Status Pembayaran</span>
            <strong>LUNAS</strong>
        </div>

        @if ($pesanan->catatan)
            <div class="divider"></div>
            <div class="info">
                <strong>Catatan:</strong>
                <p>{{ $pesanan->catatan }}</p>
            </div>
        @endif

        <div class="divider"></div>

        <div class="footer">
            <strong>TERIMA KASIH</strong>
            <p>Atas kunjungan Anda.</p>
            <p>YOISHO RAMEN</p>
        </div>

    </div>

    <div class="actions">
        <button class="print-button" onclick="window.print()">
            Cetak Struk
        </button>

        <a href="{{ route('kasir.dashboard') }}" class="back-button">
            Kembali
        </a>
    </div>

</body>

</html>
