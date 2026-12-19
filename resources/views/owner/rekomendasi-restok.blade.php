<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Restok - Yoisho Ramen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff8ef;
            color: #382820;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #f5c99e;
            padding: 25px 17px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .brand {
            text-align: center;
            padding: 10px 5px 28px;
            border-bottom: 1px solid rgba(130, 70, 40, .2);
        }

        .brand h2 {
            color: #972822;
            font-size: 21px;
            letter-spacing: .5px;
        }

        .brand p {
            font-size: 11px;
            margin-top: 6px;
            color: #76503d;
        }

        .nav-title {
            font-size: 10px;
            font-weight: bold;
            color: #89634c;
            margin: 25px 10px 12px;
            letter-spacing: 1px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #583b2e;
            padding: 13px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-menu a:hover {
            background: #ffe5c8;
        }

        .nav-menu a.active {
            background: #982923;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .sidebar-bottom button {
            width: 100%;
            border: none;
            background: #fff5e9;
            color: #972822;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #982923;
            color: white;
            padding: 19px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 20px;
        }

        .topbar p {
            font-size: 12px;
            color: #f7d9c8;
            margin-top: 5px;
        }

        .owner-info {
            background: rgba(255, 255, 255, .15);
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12px;
        }

        .container {
            padding: 30px;
            max-width: 1500px;
            width: 100%;
            margin: 0 auto;
            flex: 1;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #922923;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #806b60;
            font-size: 13px;
            line-height: 1.6;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border: 1px solid #eee0d4;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(60, 30, 20, .04);
        }

        .summary-card p {
            font-size: 12px;
            color: #806b60;
            margin-bottom: 10px;
        }

        .summary-card h3 {
            color: #982923;
            font-size: 27px;
        }

        .section {
            background: white;
            border: 1px solid #eee0d4;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 10px rgba(60, 30, 20, .04);
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
            flex-wrap: wrap;
        }

        .section-title {
            font-size: 18px;
            color: #492c25;
        }

        .section-description {
            color: #806b60;
            font-size: 12px;
            line-height: 1.6;
            margin-top: -8px;
            margin-bottom: 18px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #fff2e4;
            color: #8b2525;
            text-align: left;
            padding: 13px;
            font-size: 12px;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #f0e3d9;
            font-size: 12px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .priority {
            font-weight: bold;
            font-size: 12px;
        }

        .priority-high {
            color: #a52a2a;
        }

        .priority-normal {
            color: #a36516;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .status-empty {
            color: #a52a2a;
            background: #fde8e6;
        }

        .status-low {
            color: #a36516;
            background: #fff0d9;
        }

        .empty {
            text-align: center;
            padding: 35px 15px;
            color: #806b60;
            font-size: 13px;
        }

        .empty strong {
            display: block;
            color: #492c25;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .info-box {
            background: #fff3e8;
            border-left: 4px solid #982923;
            padding: 16px;
            border-radius: 8px;
            color: #654b40;
            font-size: 12px;
            line-height: 1.8;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #982923;
            color: white;
            font-size: 12px;
        }

        @media(max-width: 1000px) {
            .sidebar {
                width: 210px;
            }

            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 650px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 14px;
            }

            .brand {
                padding: 8px 5px 14px;
            }

            .nav-title {
                margin-top: 15px;
            }

            .nav-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-menu a {
                padding: 11px;
                text-align: center;
                font-size: 11px;
            }

            .sidebar-bottom {
                padding-top: 12px;
            }

            .topbar {
                padding: 16px;
            }

            .topbar h1 {
                font-size: 17px;
            }

            .container {
                padding: 20px 14px;
            }

            .summary {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .summary-card {
                padding: 15px;
            }

            .summary-card h3 {
                font-size: 23px;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .section {
                padding: 16px;
            }
        }

        @media(max-width: 360px) {
            .summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    @php
        $totalRestok = $bahanMenipis->count();

        $prioritasTinggi = $bahanMenipis
            ->filter(function ($bahan) {
                return (float) $bahan->stok <= 0;
            })
            ->count();

        $prioritasBerikutnya = $totalRestok - $prioritasTinggi;
    @endphp

    <div class="layout">

        <aside class="sidebar">

            <div class="brand">
                <h2>YOISHO RAMEN</h2>
                <p>OWNER MANAGEMENT SYSTEM</p>
            </div>

            <div class="nav-title">MENU UTAMA</div>

            <nav class="nav-menu">

                <a href="{{ route('owner.dashboard') }}"
                    class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                    Dashboard Stok
                </a>

                <a href="{{ route('owner.bahan-baku.index') }}"
                    class="{{ request()->routeIs('owner.bahan-baku.*') ? 'active' : '' }}">
                    Stok Bahan Baku
                </a>

                <a href="{{ route('owner.resep.index') }}"
                    class="{{ request()->routeIs('owner.resep.*') ? 'active' : '' }}">
                    Resep Menu
                </a>

                <a href="{{ route('owner.estimasi.index') }}"
                    class="{{ request()->routeIs('owner.estimasi.*') ? 'active' : '' }}">
                    Estimasi Permintaan
                </a>

                <a href="{{ route('owner.rekomendasi-restok') }}"
                    class="{{ request()->routeIs('owner.rekomendasi-restok') ? 'active' : '' }}">
                    Rekomendasi Restok
                </a>

                <a href="{{ route('owner.input-stok') }}"
                    class="{{ request()->routeIs('owner.input-stok*') ? 'active' : '' }}">
                    Input Stok Masuk
                </a>

                <a href="{{ route('owner.hasil-spk') }}"
                    class="{{ request()->routeIs('owner.hasil-spk') ? 'active' : '' }}">
                    Hasil SPK
                </a>

            </nav>

            <div class="sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Keluar dari Sistem</button>
                </form>
            </div>

        </aside>

        <div class="main-content">

            <header class="topbar">
                <div>
                    <h1>Rekomendasi Restok</h1>
                    <p>Sistem Pemesanan Yoisho Ramen Cianjur</p>
                </div>

                <div class="owner-info">
                    {{ session('pegawai_nama') }}
                </div>
            </header>

            <main class="container">

                <section class="welcome">
                    <h2>Rekomendasi Pengadaan Bahan Baku</h2>
                    <p>
                        Pantau bahan baku yang perlu ditambah berdasarkan
                        perbandingan stok saat ini dengan batas minimum
                        yang telah ditentukan.
                    </p>
                </section>

                <section class="summary">

                    <div class="summary-card">
                        <p>Total Bahan Perlu Restok</p>
                        <h3>{{ $totalRestok }}</h3>
                    </div>

                    <div class="summary-card">
                        <p>Prioritas Tinggi (Stok Habis)</p>
                        <h3>{{ $prioritasTinggi }}</h3>
                    </div>

                    <div class="summary-card">
                        <p>Prioritas Berikutnya</p>
                        <h3>{{ $prioritasBerikutnya }}</h3>
                    </div>

                </section>

                <section class="section">

                    <div class="section-heading">
                        <h2 class="section-title">Daftar Rekomendasi Restok</h2>
                    </div>

                    <p class="section-description">
                        Bahan baku ditampilkan ketika stok saat ini sama
                        dengan atau lebih rendah dari stok minimum.
                        Prioritas tinggi diberikan pada bahan yang stoknya
                        sudah habis.
                    </p>

                    @if ($bahanMenipis->count() > 0)

                        <div class="table-wrapper">

                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Bahan</th>
                                        <th>Stok Saat Ini</th>
                                        <th>Stok Minimum</th>
                                        <th>Kekurangan</th>
                                        <th>Prioritas</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($bahanMenipis as $index => $bahan)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>

                                            <td>{{ $bahan->nama_bahan }}</td>

                                            <td>
                                                {{ number_format($bahan->stok, 2, ',', '.') }}
                                                {{ $bahan->satuan }}
                                            </td>

                                            <td>
                                                {{ number_format($bahan->stok_minimum, 2, ',', '.') }}
                                                {{ $bahan->satuan }}
                                            </td>

                                            <td>
                                                {{ number_format(max(0, $bahan->stok_minimum - $bahan->stok), 2, ',', '.') }}
                                                {{ $bahan->satuan }}
                                            </td>

                                            <td>
                                                @if ((float) $bahan->stok <= 0)
                                                    <span class="priority priority-high">
                                                        Prioritas 1
                                                    </span>
                                                @else
                                                    <span class="priority priority-normal">
                                                        Prioritas 2
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                @if ((float) $bahan->stok <= 0)
                                                    <span class="status status-empty">
                                                        Stok Habis
                                                    </span>
                                                @else
                                                    <span class="status status-low">
                                                        Stok Menipis
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>
                    @else
                        <div class="empty">
                            <strong>Stok Bahan Baku Aman</strong>
                            Belum ada bahan baku yang perlu dilakukan restok.
                        </div>

                    @endif

                </section>

                <section class="section">

                    <div class="section-heading">
                        <h2 class="section-title">Informasi Prioritas Restok</h2>
                    </div>

                    <div class="info-box">
                        <p>
                            <strong>Prioritas 1:</strong>
                            Bahan baku dengan stok nol dan perlu segera dilakukan pengadaan.
                        </p>

                        <p style="margin-top: 12px;">
                            <strong>Prioritas 2:</strong>
                            Bahan baku dengan stok yang sudah mencapai atau berada di bawah batas minimum.
                        </p>
                    </div>

                </section>

            </main>

            <footer>
                &copy; 2026 Yoisho Ramen Cianjur
            </footer>

        </div>

    </div>

</body>

</html>
