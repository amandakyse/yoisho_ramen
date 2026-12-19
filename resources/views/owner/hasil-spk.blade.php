<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil SPK - Yoisho Ramen</title>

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

        .section-title {
            font-size: 18px;
            color: #492c25;
            margin-bottom: 8px;
        }

        .section-description {
            color: #806b60;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #fff2e4;
            color: #8b2525;
            text-align: left;
            padding: 13px;
            font-size: 12px;
            white-space: nowrap;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #f0e3d9;
            font-size: 12px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .availability {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .available {
            color: #23834b;
            background: #e4f5e9;
        }

        .limited {
            color: #a36516;
            background: #fff0d9;
        }

        .unavailable {
            color: #a52a2a;
            background: #fde8e6;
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
        // SPK hanya menampilkan tujuh menu ramen.
        $hasilRamen = $hasilSpk
            ->filter(function ($hasil) {
                return in_array((int) $hasil->id_menu, [1, 2, 3, 4, 5, 6, 7]);
            })
            ->sortBy('menu.nama_menu')
            ->values();

        $totalTersedia = $hasilRamen->where('status_ketersediaan', 'tersedia')->count();
        $totalTerbatas = $hasilRamen->where('status_ketersediaan', 'terbatas')->count();
        $totalTidakTersedia = $hasilRamen
            ->filter(function ($hasil) {
                return !in_array($hasil->status_ketersediaan, ['tersedia', 'terbatas']);
            })
            ->count();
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
                    <h1>Hasil SPK Ketersediaan Menu</h1>
                    <p>Sistem Pemesanan Yoisho Ramen Cianjur</p>
                </div>

                <div class="owner-info">
                    {{ session('pegawai_nama') }}
                </div>
            </header>

            <main class="container">

                <section class="welcome">
                    <h2>Hasil Perhitungan SPK</h2>
                    <p>
                        Informasi hasil perhitungan Fuzzy Tsukamoto untuk mendukung
                        penentuan ketersediaan tujuh menu ramen berdasarkan kapasitas
                        produksi dan estimasi permintaan.
                    </p>
                </section>

                <section class="summary">

                    <div class="summary-card">
                        <p>Menu Tersedia</p>
                        <h3>{{ $totalTersedia }}</h3>
                    </div>

                    <div class="summary-card">
                        <p>Menu Terbatas</p>
                        <h3>{{ $totalTerbatas }}</h3>
                    </div>

                    <div class="summary-card">
                        <p>Menu Tidak Tersedia</p>
                        <h3>{{ $totalTidakTersedia }}</h3>
                    </div>

                </section>

                <section class="section">

                    <h2 class="section-title">Detail Hasil SPK Menu Ramen</h2>

                    <p class="section-description">
                        Hasil perhitungan berdasarkan data kapasitas produksi,
                        estimasi permintaan, dan indeks ketersediaan menu.
                    </p>

                    @if ($hasilRamen->count() > 0)

                        <div class="table-wrapper">

                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Menu</th>
                                        <th>Kapasitas Produksi</th>
                                        <th>Estimasi Permintaan</th>
                                        <th>Indeks Ketersediaan</th>
                                        <th>Status Menu</th>
                                        <th>Waktu Perhitungan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($hasilRamen as $index => $hasil)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>

                                            <td>
                                                <strong>
                                                    {{ $hasil->menu->nama_menu ?? 'Menu tidak ditemukan' }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ number_format((float) $hasil->kapasitas_produksi, 0, ',', '.') }}
                                                porsi
                                            </td>

                                            <td>
                                                {{ number_format((float) $hasil->estimasi_permintaan, 0, ',', '.') }}
                                                porsi
                                            </td>

                                            <td>
                                                {{ number_format((float) $hasil->indeks_ketersediaan, 2, ',', '.') }}
                                            </td>

                                            <td>
                                                @if ($hasil->status_ketersediaan === 'tersedia')
                                                    <span class="availability available">
                                                        Tersedia
                                                    </span>
                                                @elseif ($hasil->status_ketersediaan === 'terbatas')
                                                    <span class="availability limited">
                                                        Terbatas
                                                    </span>
                                                @else
                                                    <span class="availability unavailable">
                                                        Tidak Tersedia
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                {{ $hasil->waktu_perhitungan ? \Carbon\Carbon::parse($hasil->waktu_perhitungan)->format('d/m/Y H:i') : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>
                    @else
                        <div class="empty">
                            <strong>Belum Ada Hasil Perhitungan SPK</strong>
                            Hasil perhitungan Fuzzy Tsukamoto akan ditampilkan
                            setelah estimasi permintaan disimpan.
                        </div>

                    @endif

                </section>

            </main>

            <footer>
                &copy; 2026 Yoisho Ramen Cianjur
            </footer>

        </div>

    </div>

</body>

</html>
