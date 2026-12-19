<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Yoisho Ramen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fffaf5;
            color: #3b2925;
        }

        header {
            background: #a82020;
            color: white;
            padding: 20px 7%;
        }

        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            color: #a82020;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: bold;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #88746d;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border: 1px solid #f0ded5;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .card h2 {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddc8be;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        input:focus,
        textarea:focus {
            border-color: #a82020;
        }

        .error {
            display: block;
            color: #c62828;
            margin-top: 6px;
            font-size: 13px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #f1e7e2;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-name {
            font-weight: bold;
        }

        .item-detail {
            color: #88746d;
            font-size: 13px;
            margin-top: 5px;
        }

        .item-price {
            font-weight: bold;
            white-space: nowrap;
        }

        .total {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #e8d8d0;
            margin-top: 15px;
            padding-top: 18px;
            font-size: 19px;
            font-weight: bold;
        }

        .total-price {
            color: #a82020;
        }

        .info {
            background: #fff3e9;
            color: #80533f;
            padding: 14px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #a82020;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }

        .btn:hover {
            background: #851919;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px 20px;
            }

            .container {
                margin-top: 25px;
            }

            .card {
                padding: 18px;
            }

            h1 {
                font-size: 24px;
            }

            .item {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <header>
        <a href="{{ route('customer.menu') }}">YOISHO RAMEN</a>
    </header>

    <div class="container">

        <a href="{{ route('customer.keranjang') }}" class="back">
            ← Kembali ke Keranjang
        </a>

        <h1>Checkout Pesanan</h1>
        <p class="subtitle">Lengkapi informasi dan periksa pesanan sebelum dikirim ke kasir.</p>

        @php
            $total = collect($keranjang)->sum(function ($item) {
                return $item['harga'] * $item['jumlah'];
            });
        @endphp

        <form action="{{ route('customer.checkout.konfirmasi') }}" method="POST">
            @csrf

            <!-- INFORMASI CUSTOMER -->
            <div class="card">
                <h2>Informasi Customer</h2>

                <div class="form-group">
                    <label for="nama_customer">Nama Customer</label>
                    <input type="text" id="nama_customer" name="nama_customer" value="{{ old('nama_customer') }}"
                        placeholder="Masukkan nama kamu" maxlength="100" required>

                    @error('nama_customer')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>
                    <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                        placeholder="Contoh: 081234567890" maxlength="20" required>

                    @error('no_hp')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <!-- INFORMASI MEJA -->
            <div class="card">
                <h2>Informasi Meja</h2>

                <div class="form-group">
                    <label for="nomor_meja">Nomor Meja</label>
                    <input type="text" id="nomor_meja" name="nomor_meja"
                        value="{{ old('nomor_meja', request('meja')) }}" placeholder="Masukkan nomor meja"
                        maxlength="20" required>

                    @error('nomor_meja')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <!-- CATATAN PESANAN -->
            <div class="card">
                <h2>Catatan Pesanan</h2>

                <div class="form-group">
                    <label for="catatan">Catatan (Opsional)</label>
                    <textarea id="catatan" name="catatan" maxlength="1000"
                        placeholder="Contoh: Tidak pedas, kuah dipisah, dan sebagainya.">{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <!-- RINGKASAN PESANAN -->
            <div class="card">
                <h2>Ringkasan Pesanan</h2>

                @foreach ($keranjang as $item)
                    <div class="item">
                        <div>
                            <div class="item-name">{{ $item['nama_menu'] }}</div>

                            <div class="item-detail">
                                {{ $item['jumlah'] }} × Rp{{ number_format($item['harga'], 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="item-price">
                            Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                <div class="total">
                    <span>Total Pesanan</span>

                    <span class="total-price">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="info">
                Setelah pesanan dikonfirmasi, silakan datang ke kasir untuk melakukan pembayaran.
                Pesanan akan diteruskan ke bagian kitchen setelah pembayaran berhasil.
            </div>

            <button type="submit" class="btn">
                Konfirmasi Pesanan
            </button>
        </form>

    </div>

</body>

</html>
