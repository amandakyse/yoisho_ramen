<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kitchen - Yoisho Ramen</title>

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
            --border: #d9a875;
            --white: #ffffff;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--peach);
            color: var(--brown);
        }

        header {
            background: var(--white);
            border-bottom: 3px solid var(--red);
            padding: 12px 5%;
        }

        .header-inner {
            max-width: 1450px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .brand h1 {
            color: var(--brown);
            font-size: 19px;
        }

        .brand p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .device-label {
            font-size: 12px;
            color: var(--brown);
            font-weight: bold;
        }

        .logout-button {
            background: var(--red);
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-button:hover {
            background: var(--red-dark);
        }

        main {
            flex: 1;
            width: 94%;
            max-width: 1450px;
            margin: 25px auto 35px;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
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
            margin-bottom: 10px;
        }

        .welcome h2 {
            color: var(--red);
            font-size: 25px;
            margin-bottom: 7px;
        }

        .welcome p {
            color: #694b38;
            font-size: 13px;
            line-height: 1.5;
        }

        .order-count {
            background: var(--red);
            color: white;
            padding: 10px 15px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            background: #e4f5e9;
            color: #23834b;
            font-size: 13px;
        }

        .alert.error {
            background: #fde8e6;
            color: #a52a2a;
        }

        .workspace {
            display: grid;
            grid-template-columns: minmax(250px, .8fr) minmax(450px, 1.7fr);
            gap: 15px;
            align-items: stretch;
        }

        .panel {
            background: var(--cream);
            border: 2px solid var(--border);
            border-radius: 14px;
            padding: 19px;
            box-shadow: 0 4px 10px rgba(100, 55, 20, .08);
            min-width: 0;
        }

        .panel-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .panel-title h3 {
            font-size: 17px;
            color: var(--brown);
        }

        .new-count {
            background: var(--yellow);
            color: var(--red);
            border-radius: 20px;
            padding: 7px 10px;
            font-size: 10px;
            font-weight: bold;
        }

        /* DAFTAR PESANAN */

        .order-list {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .order-list-item {
            width: 100%;
            border: 1.5px solid #dfc2a5;
            background: white;
            padding: 13px;
            border-radius: 10px;
            text-align: left;
            cursor: pointer;
            transition: .2s;
        }

        .order-list-item:hover {
            border-color: var(--red);
            transform: translateY(-1px);
        }

        .order-list-item.active {
            border: 2px solid var(--red);
            background: #fff3e5;
        }

        .list-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
        }

        .list-code {
            font-size: 13px;
            font-weight: bold;
            color: var(--brown);
            margin-bottom: 6px;
        }

        .list-info {
            font-size: 11px;
            color: var(--muted);
            line-height: 1.6;
        }

        .status {
            background: #d8edff;
            color: #2473a5;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .list-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 11px;
            padding-top: 9px;
            border-top: 1px solid #f0e4d7;
            font-size: 10px;
            color: var(--muted);
        }

        .select-label {
            color: var(--red);
            font-weight: bold;
        }

        /* DETAIL PESANAN */

        .detail-panel {
            display: flex;
            flex-direction: column;
        }

        .detail-placeholder {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 45px 15px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .placeholder-icon {
            font-size: 38px;
            margin-bottom: 13px;
        }

        .detail-placeholder strong {
            font-size: 15px;
            color: var(--brown);
            margin-bottom: 7px;
        }

        .order-detail {
            display: none;
            flex: 1;
        }

        .order-detail.active {
            display: flex;
            flex-direction: column;
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e7d4c1;
        }

        .detail-code {
            color: var(--red);
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .detail-info {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .detail-status {
            background: #d8edff;
            color: #2473a5;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .detail-section-title {
            font-size: 14px;
            font-weight: bold;
            margin: 18px 0 12px;
            color: var(--brown);
        }

        .menu-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border: 1px solid #e5d2bd;
            border-radius: 9px;
            overflow: hidden;
        }

        .menu-table th {
            background: var(--yellow);
            padding: 12px;
            font-size: 12px;
            text-align: left;
        }

        .menu-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #eee3d7;
            font-size: 12px;
        }

        .menu-table tr:last-child td {
            border-bottom: none;
        }

        .menu-table th:last-child,
        .menu-table td:last-child {
            text-align: center;
        }

        .menu-table td:last-child {
            font-weight: bold;
            color: var(--red);
        }

        .note-box {
            background: #fff0c9;
            border: 1px solid #e8cf87;
            border-radius: 9px;
            padding: 13px;
            margin-top: auto;
            margin-bottom: 14px;
            font-size: 11px;
            line-height: 1.6;
            color: #6d532a;
        }

        .note-box strong {
            color: var(--brown);
        }

        .finish-form {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 10px;
        }

        .finish-button,
        .report-button {
            width: 100%;
            padding: 13px 10px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .finish-button {
            background: var(--red);
            color: white;
            border: 1px solid var(--red);
        }

        .finish-button:hover {
            background: var(--red-dark);
        }

        .report-button {
            background: white;
            color: var(--brown);
            border: 1px solid #c9b5a3;
            cursor: default;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
            color: var(--muted);
        }

        .empty-icon {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .empty h3 {
            color: var(--brown);
            font-size: 16px;
            margin-bottom: 8px;
        }

        .empty p {
            font-size: 12px;
            line-height: 1.6;
        }

        footer {
            background: var(--red);
            color: white;
            text-align: center;
            padding: 17px;
            font-size: 11px;
        }

        @media (max-width: 800px) {
            .workspace {
                grid-template-columns: 1fr;
            }

            .detail-panel {
                min-height: 400px;
            }

            .welcome {
                align-items: flex-start;
            }
        }

        @media (max-width: 500px) {
            header {
                padding: 11px 4%;
            }

            .brand-logo {
                width: 39px;
                height: 39px;
            }

            .brand h1 {
                font-size: 15px;
            }

            .device-label {
                display: none;
            }

            .logout-button {
                padding: 9px 12px;
                font-size: 11px;
            }

            main {
                width: 92%;
                margin-top: 19px;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .panel {
                padding: 14px;
            }

            .finish-form {
                grid-template-columns: 1fr;
            }

            .menu-table th,
            .menu-table td {
                padding: 10px 7px;
                font-size: 11px;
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
                    <h1>Hai, Kitchen!</h1>
                    <p>Dashboard Pengelolaan Pesanan</p>
                </div>
            </div>

            <div class="header-right">
                <span class="device-label">Perangkat Kitchen</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">
                        Keluar
                    </button>
                </form>
            </div>

        </div>
    </header>

    <main>

        <section class="welcome">
            <div>
                <span class="welcome-label">● AREA KITCHEN</span>
                <h2>Selamat Datang, {{ session('pegawai_nama') }}!</h2>
                <p>Siapkan pesanan pelanggan yang sudah dibayar oleh kasir.</p>
            </div>

            <div class="order-count">
                {{ $pesanan->count() }} Pesanan Masuk
            </div>
        </section>

        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        <section class="workspace">

            <!-- KOLOM KIRI: DAFTAR PESANAN -->
            <div class="panel">

                <div class="panel-title">
                    <h3>Pesanan Masuk</h3>

                    <span class="new-count">
                        {{ $pesanan->count() }} Pesanan
                    </span>
                </div>

                @if ($pesanan->count() > 0)

                    <div class="order-list">

                        @foreach ($pesanan as $item)
                            <button type="button" class="order-list-item" data-order-id="{{ $item->id_pesanan }}">

                                <div class="list-top">

                                    <div>
                                        <div class="list-code">
                                            #{{ $item->nomor_pesanan }}
                                        </div>

                                        <div class="list-info">
                                            Meja {{ $item->nomor_meja }}<br>

                                            {{ \Carbon\Carbon::parse($item->waktu_pesanan)->format('d/m/Y H:i') }}
                                        </div>
                                    </div>

                                    <span class="status">
                                        Diproses
                                    </span>

                                </div>

                                <div class="list-bottom">
                                    <span>
                                        {{ $item->detailPesanan->sum('jumlah') }} item
                                    </span>

                                    <span class="select-label">
                                        Lihat Detail →
                                    </span>
                                </div>

                            </button>
                        @endforeach

                    </div>
                @else
                    <div class="empty">
                        <div class="empty-icon">🍜</div>
                        <h3>Belum Ada Pesanan</h3>
                        <p>Pesanan yang sudah dibayar Kasir akan muncul di sini.</p>
                    </div>

                @endif

            </div>

            <!-- KOLOM KANAN: DETAIL PESANAN -->
            <div class="panel detail-panel">

                <div class="panel-title">
                    <h3>Detail Pesanan</h3>
                </div>

                @if ($pesanan->count() > 0)

                    <div class="detail-placeholder" id="detailPlaceholder">
                        <div class="placeholder-icon">🧾</div>
                        <strong>Pilih Pesanan</strong>
                        Klik salah satu pesanan di sebelah kiri untuk melihat detail menu yang harus disiapkan.
                    </div>

                    @foreach ($pesanan as $item)
                        <div class="order-detail" data-detail-id="{{ $item->id_pesanan }}">

                            <div class="detail-header">

                                <div>
                                    <div class="detail-code">
                                        #{{ $item->nomor_pesanan }}
                                    </div>

                                    <div class="detail-info">
                                        Meja {{ $item->nomor_meja }}<br>

                                        Waktu:
                                        {{ \Carbon\Carbon::parse($item->waktu_pesanan)->format('d/m/Y H:i') }}
                                    </div>
                                </div>

                                <span class="detail-status">
                                    Sedang Diproses
                                </span>

                            </div>

                            <h4 class="detail-section-title">
                                Menu yang Harus Disiapkan
                            </h4>

                            <table class="menu-table">

                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($item->detailPesanan as $detail)
                                        <tr>
                                            <td>
                                                {{ $detail->menu->nama_menu ?? 'Menu tidak ditemukan' }}
                                            </td>

                                            <td>
                                                {{ $detail->jumlah }}x
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                            <div class="note-box">
                                <strong>Perhatian:</strong>
                                Periksa kembali seluruh menu sebelum menyelesaikan pesanan.
                                Jika ada bahan yang tidak tersedia, koordinasikan dengan Kasir.
                            </div>

                            <form action="{{ route('kitchen.selesai', $item->id_pesanan) }}" method="POST"
                                class="finish-form"
                                onsubmit="return confirm('Apakah seluruh menu pada pesanan ini sudah selesai disiapkan?')">
                                @csrf

                                <button type="button" class="report-button">
                                    Pesanan Sedang Diproses
                                </button>

                                <button type="submit" class="finish-button">
                                    Pesanan Selesai
                                </button>

                            </form>

                        </div>
                    @endforeach
                @else
                    <div class="empty">
                        <div class="empty-icon">🍜</div>
                        <h3>Belum Ada Pesanan</h3>
                        <p>Pesanan yang sudah dibayar oleh pelanggan akan muncul di halaman ini.</p>
                    </div>

                @endif

            </div>

        </section>

    </main>

    <footer>
        &copy; 2026 Yoisho Ramen Cianjur. All Rights Reserved.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const orderButtons = document.querySelectorAll('.order-list-item');
            const orderDetails = document.querySelectorAll('.order-detail');
            const placeholder = document.getElementById('detailPlaceholder');

            orderButtons.forEach(function(button) {

                button.addEventListener('click', function() {

                    const selectedId = this.dataset.orderId;

                    orderButtons.forEach(function(item) {
                        item.classList.remove('active');
                    });

                    orderDetails.forEach(function(detail) {
                        detail.classList.remove('active');
                    });

                    this.classList.add('active');

                    const selectedDetail = document.querySelector(
                        '.order-detail[data-detail-id="' + selectedId + '"]'
                    );

                    if (selectedDetail) {
                        selectedDetail.classList.add('active');
                        placeholder.style.display = 'none';
                    }

                });

            });

            // Menampilkan notifikasi sementara.
            document.querySelectorAll('.alert').forEach(function(alert) {

                setTimeout(function() {

                    alert.style.transition = 'opacity .4s ease';
                    alert.style.opacity = '0';

                    setTimeout(function() {
                        alert.remove();
                    }, 400);

                }, 3000);

            });

        });
    </script>

</body>

</html>
