<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - Yoisho Ramen</title>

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
            margin: auto;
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
            grid-template-columns: repeat(4, minmax(0, 1fr));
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

        .summary-card small {
            display: block;
            color: #927b6e;
            font-size: 11px;
            margin-top: 7px;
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
            min-width: 600px;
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

        .stock-low,
        .availability {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .stock-low,
        .unavailable {
            color: #a52a2a;
            background: #fde8e6;
        }

        .available {
            color: #23834b;
            background: #e4f5e9;
        }

        .limited {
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

        .quick-menu {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .quick-card {
            display: block;
            padding: 20px;
            border: 1px solid #eee0d4;
            border-radius: 10px;
            text-decoration: none;
            background: #fffaf5;
            transition: .2s;
        }

        .quick-card:hover {
            border-color: #982923;
            transform: translateY(-2px);
        }

        .quick-card h3 {
            color: #982923;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .quick-card p {
            color: #806b60;
            font-size: 12px;
            line-height: 1.5;
        }

        .quick-card span {
            display: inline-block;
            color: #982923;
            font-size: 11px;
            font-weight: bold;
            margin-top: 13px;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #982923;
            color: white;
            font-size: 12px;
        }

        @media(max-width: 1000px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar {
                width: 210px;
            }

            .quick-menu {
                grid-template-columns: repeat(2, 1fr);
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

            .quick-menu {
                grid-template-columns: 1fr;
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
        $daftarHasilSpk = collect($hasilSpk ?? []);

        $jumlahTersedia = $daftarHasilSpk
            ->filter(function ($hasil) {
                return in_array(strtolower($hasil->status_ketersediaan ?? ''), ['tersedia', 'available']);
            })
            ->count();

        $jumlahTerbatas = $daftarHasilSpk
            ->filter(function ($hasil) {
                return in_array(strtolower($hasil->status_ketersediaan ?? ''), ['terbatas', 'limited']);
            })
            ->count();

        $jumlahTidakTersedia = $daftarHasilSpk
            ->filter(function ($hasil) {
                return in_array(strtolower($hasil->status_ketersediaan ?? ''), [
                    'tidak_tersedia',
                    'not_available',
                    'habis',
                ]);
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
                    <h1>Dashboard Owner</h1>
                    <p>Sistem Pemesanan Yoisho Ramen Cianjur</p>
                </div>

                <div class="owner-info">
                    {{ session('pegawai_nama') }}
                </div>
            </header>

            <main class="container">

                <section class="welcome">
                    <h2>Selamat Datang, {{ session('pegawai_nama') }}!</h2>
                    <p>
                        Pantau kondisi stok bahan baku, ketersediaan menu,
                        dan informasi operasional Yoisho Ramen.
                    </p>
                </section>

                <!-- RINGKASAN -->
                <section class="summary">

                    <div class="summary-card">
                        <p>Total Menu</p>
                        <h3>{{ $totalMenu }}</h3>
                        <small>Seluruh menu yang terdaftar</small>
                    </div>

                    <div class="summary-card">
                        <p>Total Bahan Baku</p>
                        <h3>{{ $totalBahan }}</h3>
                        <small>Jenis bahan baku terdaftar</small>
                    </div>

                    <div class="summary-card">
                        <p>Stok Bahan Menipis</p>
                        <h3>{{ $stokMenipis->count() }}</h3>
                        <small>Bahan yang perlu diperhatikan</small>
                    </div>

                    <div class="summary-card">
                        <p>Total Pesanan</p>
                        <h3>{{ $totalPesanan }}</h3>
                        <small>Pesanan yang tercatat</small>
                    </div>

                </section>

                <!-- RINGKASAN KETERSEDIAAN MENU -->
                <section class="section">

                    <div class="section-heading">
                        <h2 class="section-title">Ringkasan Ketersediaan Menu</h2>
                        <a href="{{ route('owner.hasil-spk') }}"
                            style="color:#982923;font-size:12px;font-weight:bold;text-decoration:none;">
                            Lihat Hasil SPK →
                        </a>
                    </div>

                    <p class="section-description">
                        Ringkasan hasil perhitungan Fuzzy Tsukamoto untuk tujuh menu ramen.
                    </p>

                    <div class="summary">

                        <div class="summary-card">
                            <p>Menu Tersedia</p>
                            <h3>{{ $jumlahTersedia }}</h3>
                        </div>

                        <div class="summary-card">
                            <p>Menu Terbatas</p>
                            <h3>{{ $jumlahTerbatas }}</h3>
                        </div>

                        <div class="summary-card">
                            <p>Menu Tidak Tersedia</p>
                            <h3>{{ $jumlahTidakTersedia }}</h3>
                        </div>

                        <div class="summary-card">
                            <p>Total Menu Dihitung</p>
                            <h3>{{ $daftarHasilSpk->count() }}</h3>
                        </div>

                    </div>

                </section>

                <!-- PERINGATAN STOK -->
                <section class="section">

                    <div class="section-heading">
                        <h2 class="section-title">Peringatan Stok Bahan Baku</h2>

                        <a href="{{ route('owner.rekomendasi-restok') }}"
                            style="color:#982923;font-size:12px;font-weight:bold;text-decoration:none;">
                            Lihat Rekomendasi Restok →
                        </a>
                    </div>

                    @if ($stokMenipis->count() > 0)

                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Bahan</th>
                                        <th>Stok Saat Ini</th>
                                        <th>Stok Minimum</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($stokMenipis as $index => $bahan)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $bahan->nama_bahan }}</td>
                                            <td>{{ $bahan->stok }} {{ $bahan->satuan }}</td>
                                            <td>{{ $bahan->stok_minimum }} {{ $bahan->satuan }}</td>
                                            <td>
                                                <span class="stock-low">Stok Menipis</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty">
                            <strong>Belum Ada Peringatan Stok</strong>
                            Semua bahan baku berada di atas batas stok minimum.
                        </div>

                    @endif

                </section>

                <!-- AKSES CEPAT -->
                <section class="section">

                    <h2 class="section-title" style="margin-bottom:8px;">
                        Akses Cepat
                    </h2>

                    <p class="section-description">
                        Pilih halaman untuk mengelola persediaan dan memantau sistem.
                    </p>

                    <div class="quick-menu">

                        <a href="{{ route('owner.bahan-baku.index') }}" class="quick-card">
                            <h3>Stok Bahan Baku</h3>
                            <p>Lihat dan kelola data persediaan bahan baku.</p>
                            <span>Kelola Stok →</span>
                        </a>

                        <a href="{{ route('owner.rekomendasi-restok') }}" class="quick-card">
                            <h3>Rekomendasi Restok</h3>
                            <p>Lihat bahan baku yang sudah mencapai batas minimum.</p>
                            <span>Lihat Rekomendasi →</span>
                        </a>

                        <a href="{{ route('owner.input-stok') }}" class="quick-card">
                            <h3>Input Stok Masuk</h3>
                            <p>Catat penambahan stok bahan baku yang diterima.</p>
                            <span>Tambah Stok →</span>
                        </a>

                        <a href="{{ route('owner.resep.index') }}" class="quick-card">
                            <h3>Resep Menu</h3>
                            <p>Kelola komposisi bahan baku untuk setiap menu.</p>
                            <span>Kelola Resep →</span>
                        </a>

                        <a href="{{ route('owner.estimasi.index') }}" class="quick-card">
                            <h3>Estimasi Permintaan</h3>
                            <p>Kelola perkiraan permintaan menu ramen.</p>
                            <span>Atur Estimasi →</span>
                        </a>

                        <a href="{{ route('owner.hasil-spk') }}" class="quick-card">
                            <h3>Hasil SPK</h3>
                            <p>Lihat kapasitas produksi, indeks, dan status ketersediaan ramen.</p>
                            <span>Lihat Hasil SPK →</span>
                        </a>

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
