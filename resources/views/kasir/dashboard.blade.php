<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - Yoisho Ramen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --red: #a51f1f;
            --red-dark: #811717;
            --peach: #f5c18d;
            --peach-light: #ffe0bd;
            --yellow: #ffe69a;
            --cream: #fff8e9;
            --brown: #493126;
            --muted: #806b5e;
            --white: #fff;
            --border: #d9a875;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--peach);
            color: var(--brown);
        }

        header {
            background: var(--red);
            color: white;
            padding: 13px 5%;
            box-shadow: 0 3px 8px rgba(70, 20, 10, .15);
        }

        .header-inner {
            max-width: 1450px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 45px;
            height: 45px;
            object-fit: contain;
            background: white;
            border-radius: 9px;
            padding: 3px;
        }

        .brand h1 {
            font-size: 20px;
            letter-spacing: .4px;
        }

        .brand p {
            color: #f8d8c7;
            font-size: 11px;
            margin-top: 4px;
        }

        .logout {
            background: var(--cream);
            color: var(--red);
            border: none;
            padding: 11px 21px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout:hover {
            background: var(--yellow);
        }

        main {
            flex: 1;
            width: 94%;
            max-width: 1450px;
            margin: 25px auto 35px;
        }

        .welcome {
            margin-bottom: 22px;
        }

        .welcome-label {
            display: inline-block;
            background: var(--cream);
            color: var(--red);
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .welcome h2 {
            color: var(--red);
            font-size: 26px;
            margin-bottom: 7px;
        }

        .welcome p {
            color: #694b38;
            font-size: 13px;
            line-height: 1.5;
        }

        .alert {
            background: #e1f4e5;
            color: #267342;
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 13px;
        }

        .alert.error,
        .validation-errors {
            background: #fde8e6;
            color: #a52a2a;
        }

        .validation-errors {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 12px;
        }

        .validation-errors ul {
            padding-left: 20px;
            margin-top: 6px;
        }

        /* TIGA KOLOM UTAMA */

        .workspace {
            display: grid;
            grid-template-columns: minmax(205px, .9fr) minmax(380px, 1.65fr) minmax(270px, 1.2fr);
            gap: 15px;
            align-items: stretch;
        }

        .panel {
            background: var(--cream);
            border: 2px solid #d9a875;
            border-radius: 14px;
            padding: 19px;
            box-shadow: 0 4px 10px rgba(100, 55, 20, .08);
            min-width: 0;
        }

        .panel h3 {
            color: var(--brown);
            font-size: 17px;
            margin-bottom: 7px;
        }

        .panel-description {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
            margin-bottom: 17px;
        }

        /* PENCARIAN */

        .search-panel {
            background: #fff0dc;
        }

        .search-input,
        .payment-input {
            width: 100%;
            padding: 13px;
            border: 1.5px solid #c9a58a;
            border-radius: 9px;
            background: white;
            color: var(--brown);
            font-size: 12px;
            outline: none;
        }

        .search-input:focus,
        .payment-input:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(165, 31, 31, .08);
        }

        .primary-button {
            width: 100%;
            padding: 13px;
            background: var(--red);
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 11px;
            transition: .2s;
        }

        .primary-button:hover {
            background: var(--red-dark);
        }

        .search-help {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
            margin-top: 13px;
        }

        .no-payment {
            display: none;
            color: #a52a2a;
            background: #fde8e6;
            padding: 10px;
            border-radius: 7px;
            font-size: 11px;
            line-height: 1.5;
            margin-top: 12px;
        }

        /* DETAIL PESANAN */

        .detail-panel {
            background: #fffaf0;
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .detail-header h3 {
            font-size: 16px;
            color: var(--red);
            margin-bottom: 6px;
        }

        .table-number {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .order-status {
            background: #fff0bd;
            color: #93610c;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .order-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            background: white;
        }

        .order-table th {
            background: var(--yellow);
            color: var(--brown);
            padding: 13px 9px;
            text-align: left;
            white-space: nowrap;
        }

        .order-table td {
            padding: 13px 9px;
            border-bottom: 1px solid #eee1d3;
            vertical-align: middle;
        }

        .order-table th:nth-child(2),
        .order-table td:nth-child(2) {
            text-align: center;
        }

        .order-table th:last-child,
        .order-table td:last-child {
            text-align: right;
        }

        .menu-name {
            font-weight: bold;
            color: var(--brown);
        }

        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            background: var(--yellow);
            border: 1px solid #e4c76c;
            border-radius: 9px;
            padding: 16px;
            margin-top: 17px;
            font-size: 14px;
            font-weight: bold;
        }

        .total-box strong {
            color: var(--red);
            font-size: 17px;
        }

        /* TOMBOL CETAK STRUK */

        .receipt-button {
            display: block;
            text-align: center;
            margin-top: 15px;
            padding: 12px;
            background: #267342;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: bold;
            transition: .2s;
        }

        .receipt-button:hover {
            background: #1d5933;
        }

        /* PEMBAYARAN */

        .payment-panel {
            background: #fff0dc;
        }

        .payment-methods {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 9px;
            margin-bottom: 20px;
        }

        .method-option {
            position: relative;
        }

        .method-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .method-option label {
            display: block;
            padding: 11px 8px;
            text-align: center;
            border: 1.5px solid #c9a58a;
            border-radius: 25px;
            background: white;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .method-option input:checked+label {
            background: var(--red);
            color: white;
            border-color: var(--red);
        }

        .method-option label:hover {
            border-color: var(--red);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .payment-note {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
            margin-top: 12px;
        }

        /* PESAN KOSONG */

        .initial-state,
        .empty-state {
            text-align: center;
            padding: 45px 13px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .initial-state .icon {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .initial-state strong,
        .empty-state strong {
            display: block;
            color: var(--brown);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .empty-state {
            display: none;
            color: #a52a2a;
        }

        .order-result {
            display: none;
        }

        .order-result.show {
            display: block;
        }

        footer {
            background: var(--red);
            color: white;
            text-align: center;
            padding: 18px;
            font-size: 11px;
            margin-top: auto;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .workspace {
                grid-template-columns: minmax(180px, .8fr) minmax(300px, 1.5fr);
            }

            .payment-panel {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 650px) {
            main {
                width: 92%;
                margin-top: 20px;
            }

            .workspace {
                grid-template-columns: 1fr;
            }

            .payment-panel {
                grid-column: auto;
            }

            .welcome h2 {
                font-size: 22px;
            }

            .brand h1 {
                font-size: 16px;
            }

            .brand-logo {
                width: 39px;
                height: 39px;
            }

            .logout {
                padding: 9px 12px;
                font-size: 11px;
            }

            .panel {
                padding: 16px;
            }

            .initial-state,
            .empty-state {
                padding: 30px 10px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="header-inner">

            <div class="brand">
                <img src="{{ asset('assets/images/logo-yoisho.jpg') }}" alt="Logo Yoisho" class="brand-logo">

                <div>
                    <h1>YOISHO! RAMEN</h1>
                    <p>Dashboard Kasir</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">Keluar</button>
            </form>

        </div>
    </header>

    <main>

        <section class="welcome">
            <span class="welcome-label">● AREA KASIR</span>
            <h2>Hai, Kasir!</h2>
            <p>Cari pesanan pelanggan, periksa detail pesanan, dan proses pembayaran di sini.</p>
        </section>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="validation-errors">
                <strong>Pembayaran belum berhasil:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="workspace">

            <!-- KOLOM PENCARIAN -->
            <div class="panel search-panel">

                <h3>Cari Pesanan</h3>
                <p class="panel-description">Masukkan kode pesanan pelanggan.</p>

                <form id="searchForm">
                    <input type="text" id="searchCode" class="search-input" placeholder="Masukkan kode pesanan"
                        autocomplete="off">

                    <button type="submit" class="primary-button">
                        Cari Pesanan
                    </button>
                </form>

                <div class="no-payment" id="searchError">
                    Pesanan tidak ditemukan. Periksa kembali kode pesanan.
                </div>

                <p class="search-help">
                    Gunakan kode pesanan yang diberikan pelanggan setelah checkout.
                </p>

            </div>

            <!-- KOLOM DETAIL PESANAN -->
            <div class="panel detail-panel">

                <h3>Detail Pesanan</h3>

                <div class="initial-state" id="initialState">
                    <div class="icon">🧾</div>
                    <strong>Belum Ada Pesanan Dipilih</strong>
                    Masukkan kode pesanan pada kolom pencarian untuk menampilkan detail pesanan.
                </div>

                <div class="empty-state" id="emptyState">
                    <strong>Pesanan Tidak Ditemukan</strong>
                    Periksa kembali kode pesanan yang dimasukkan.
                </div>

                @foreach ($pesanan as $item)
                    <div class="order-result" data-code="{{ strtolower($item->nomor_pesanan) }}"
                        data-id="{{ $item->id_pesanan }}">

                        <div class="detail-header">
                            <div>
                                <h3>{{ $item->nomor_pesanan }}</h3>

                                <div class="table-number">
                                    Meja {{ $item->nomor_meja }}<br>
                                    {{ \Carbon\Carbon::parse($item->waktu_pesanan)->format('d/m/Y H:i') }}
                                </div>
                            </div>

                            @if ($item->pembayaran && $item->pembayaran->status_pembayaran === 'berhasil')
                                <span class="order-status" style="background:#dff4e3;color:#267342;">
                                    Sudah Dibayar
                                </span>
                            @else
                                <span class="order-status">
                                    Menunggu Pembayaran
                                </span>
                            @endif
                        </div>

                        <div class="table-wrapper">
                            <table class="order-table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($item->detailPesanan as $detail)
                                        <tr>
                                            <td class="menu-name">
                                                {{ $detail->menu->nama_menu ?? 'Menu tidak ditemukan' }}
                                            </td>

                                            <td>{{ $detail->jumlah }}x</td>

                                            <td>
                                                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="total-box">
                            <span>Total</span>
                            <strong>
                                Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                            </strong>
                        </div>

                        @if ($item->pembayaran && $item->pembayaran->status_pembayaran === 'berhasil')
                            <a href="{{ route('kasir.struk', $item->id_pesanan) }}" target="_blank"
                                class="receipt-button">
                                🧾 Cetak Struk
                            </a>
                        @endif

                    </div>
                @endforeach

            </div>

            <!-- KOLOM PEMBAYARAN -->
            <div class="panel payment-panel">

                <h3>Pembayaran</h3>
                <p class="panel-description">Pilih metode dan masukkan jumlah pembayaran.</p>

                <div class="initial-state" id="paymentInitial">
                    <div class="icon">💳</div>
                    Pilih pesanan terlebih dahulu untuk memproses pembayaran.
                </div>

                @foreach ($pesanan as $item)
                    @if ($item->status_pesanan === 'menunggu_pembayaran')
                        <form action="{{ route('kasir.bayar', $item->id_pesanan) }}" method="POST"
                            class="order-result payment-form" data-payment-id="{{ $item->id_pesanan }}">
                            @csrf

                            <div class="payment-methods">

                                <div class="method-option">
                                    <input type="radio" name="metode_pembayaran" value="tunai"
                                        id="tunai_{{ $item->id_pesanan }}" required>
                                    <label for="tunai_{{ $item->id_pesanan }}">Tunai</label>
                                </div>

                                <div class="method-option">
                                    <input type="radio" name="metode_pembayaran" value="qris"
                                        id="qris_{{ $item->id_pesanan }}" required>
                                    <label for="qris_{{ $item->id_pesanan }}">QRIS</label>
                                </div>

                            </div>

                            <div class="form-group">
                                <label for="jumlah_{{ $item->id_pesanan }}">
                                    Jumlah Dibayar
                                </label>

                                <input type="number" name="jumlah_bayar" id="jumlah_{{ $item->id_pesanan }}"
                                    class="payment-input" min="{{ $item->total_harga }}" step="any"
                                    placeholder="Masukkan jumlah pembayaran" required>
                            </div>

                            <div class="form-group">
                                <label for="kembalian_{{ $item->id_pesanan }}">
                                    Kembalian
                                </label>

                                <input type="text" id="kembalian_{{ $item->id_pesanan }}"
                                    class="payment-input change-display" value="Rp 0" readonly>
                            </div>

                            <button type="submit" class="primary-button">
                                Proses Pembayaran
                            </button>

                            <p class="payment-note">
                                Pastikan pembayaran pelanggan sudah diterima sebelum menekan tombol proses.
                            </p>

                        </form>
                    @endif
                @endforeach

            </div>

        </section>

    </main>

    <footer>
        &copy; 2026 Yoisho Ramen Cianjur. All Rights Reserved.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchForm = document.getElementById('searchForm');
            const searchCode = document.getElementById('searchCode');
            const searchError = document.getElementById('searchError');

            const initialState = document.getElementById('initialState');
            const emptyState = document.getElementById('emptyState');
            const paymentInitial = document.getElementById('paymentInitial');

            const orderResults = document.querySelectorAll('.order-result[data-code]');
            const paymentForms = document.querySelectorAll('.payment-form');

            function sembunyikanSemua() {
                orderResults.forEach(function(item) {
                    item.classList.remove('show');
                });

                paymentForms.forEach(function(form) {
                    form.classList.remove('show');
                });
            }

            function cariPesanan(kode) {
                const keyword = kode.trim().toLowerCase();

                sembunyikanSemua();

                searchError.style.display = 'none';
                initialState.style.display = 'none';
                emptyState.style.display = 'none';
                paymentInitial.style.display = 'none';

                if (!keyword) {
                    initialState.style.display = 'block';
                    paymentInitial.style.display = 'block';
                    return;
                }

                let ditemukan = false;

                orderResults.forEach(function(item) {
                    if (item.dataset.code.includes(keyword)) {
                        item.classList.add('show');

                        const idPesanan = item.dataset.id;

                        const formPembayaran = document.querySelector(
                            '.payment-form[data-payment-id="' + idPesanan + '"]'
                        );

                        if (formPembayaran) {
                            formPembayaran.classList.add('show');
                        }

                        ditemukan = true;
                    }
                });

                if (!ditemukan) {
                    emptyState.style.display = 'block';
                    paymentInitial.style.display = 'block';
                    searchError.style.display = 'block';
                } else {
                    // Jika pesanan sudah dibayar, tampilkan informasi
                    // bahwa pembayaran tidak perlu diproses ulang.
                    const adaFormPembayaran = Array.from(paymentForms).some(function(form) {
                        return form.classList.contains('show');
                    });

                    if (!adaFormPembayaran) {
                        paymentInitial.innerHTML =
                            '<div class="icon">✅</div>' +
                            '<strong>Pesanan Sudah Dibayar</strong>' +
                            'Pembayaran telah berhasil. Gunakan tombol Cetak Struk pada detail pesanan.';
                        paymentInitial.style.display = 'block';
                    }
                }
            }

            searchForm.addEventListener('submit', function(event) {
                event.preventDefault();
                cariPesanan(searchCode.value);
            });

            searchCode.addEventListener('input', function() {
                if (this.value.trim() === '') {
                    sembunyikanSemua();
                    emptyState.style.display = 'none';
                    searchError.style.display = 'none';
                    initialState.style.display = 'block';

                    paymentInitial.innerHTML =
                        '<div class="icon">💳</div>' +
                        'Pilih pesanan terlebih dahulu untuk memproses pembayaran.';

                    paymentInitial.style.display = 'block';
                }
            });

            // Menghitung kembalian otomatis berdasarkan total tagihan.
            paymentForms.forEach(function(form) {
                const jumlahInput = form.querySelector('[name="jumlah_bayar"]');
                const changeDisplay = form.querySelector('.change-display');

                jumlahInput.addEventListener('input', function() {
                    const dibayar = parseFloat(this.value) || 0;
                    const minimal = parseFloat(this.min) || 0;
                    const kembalian = Math.max(0, dibayar - minimal);

                    changeDisplay.value = 'Rp ' + kembalian.toLocaleString('id-ID');
                });

                form.addEventListener('submit', function(event) {
                    const metode = form.querySelector(
                        '[name="metode_pembayaran"]:checked'
                    );

                    const jumlah = parseFloat(jumlahInput.value) || 0;
                    const minimal = parseFloat(jumlahInput.min) || 0;

                    if (!metode || jumlah < minimal) {
                        event.preventDefault();
                        alert('Periksa metode dan jumlah pembayaran terlebih dahulu.');
                        return;
                    }

                    const konfirmasi = confirm(
                        'Proses pembayaran pesanan ini? Pastikan pembayaran sudah diterima.'
                    );

                    if (!konfirmasi) {
                        event.preventDefault();
                    }
                });
            });

            // Menghilangkan notifikasi setelah beberapa detik.
            document.querySelectorAll('.alert').forEach(function(alert) {
                setTimeout(function() {
                    alert.style.transition = 'opacity .4s';
                    alert.style.opacity = '0';

                    setTimeout(function() {
                        alert.remove();
                    }, 400);
                }, 3500);
            });

        });
    </script>

</body>

</html>
