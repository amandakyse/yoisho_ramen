<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Resep Menu - Yoisho Ramen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff8ef;
            color: #302522;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 210px;
            min-width: 210px;
            background: #f4c28f;
            padding: 25px 9px;
        }

        .brand {
            text-align: center;
            padding: 5px 5px 25px;
            border-bottom: 1px solid rgba(139, 37, 37, .18);
            margin-bottom: 20px;
        }

        .brand h2 {
            color: #8b2525;
            font-size: 19px;
            margin-bottom: 5px;
        }

        .brand p {
            color: #806b60;
            font-size: 10px;
        }

        .menu-label {
            color: #806b60;
            font-size: 10px;
            font-weight: bold;
            margin: 20px 12px 10px;
        }

        .nav-link {
            display: block;
            text-decoration: none;
            color: #49352b;
            font-size: 12px;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #a32620;
            color: white;
        }

        .logout {
            width: 100%;
            border: none;
            background: transparent;
            color: #49352b;
            text-align: left;
            font-size: 12px;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        .logout:hover {
            background: #a32620;
            color: white;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background: #a32620;
            color: white;
            padding: 16px 25px;
            min-height: 72px;
        }

        .topbar h1 {
            font-size: 19px;
            margin-bottom: 5px;
        }

        .topbar p {
            font-size: 11px;
            color: #f9e2d6;
        }

        .content {
            width: 100%;
            max-width: 1500px;
            margin: auto;
            padding: 28px 35px;
        }

        .back {
            display: inline-block;
            color: #8b2525;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .page-title {
            color: #8b2525;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #806b60;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border: 1px solid #eadfd3;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 10px rgba(60, 30, 20, .035);
        }

        .card h3 {
            color: #492c25;
            font-size: 15px;
            margin-bottom: 20px;
        }

        .info {
            background: #fff0df;
            border-left: 4px solid #a32620;
            padding: 14px 16px;
            border-radius: 7px;
            margin-bottom: 22px;
            font-size: 12px;
            line-height: 1.7;
            color: #654b40;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 12px;
            color: #49352b;
        }

        select,
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e5d5c8;
            border-radius: 7px;
            font-size: 12px;
            background: white;
            color: #302522;
        }

        select:focus,
        input:focus {
            outline: none;
            border-color: #a32620;
        }

        input[readonly] {
            background: #faf6f1;
            color: #806b60;
        }

        .required {
            color: #a52a2a;
        }

        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
        }

        .btn-primary {
            background: #a32620;
            color: white;
        }

        .btn-primary:hover {
            background: #84201c;
        }

        .btn-back {
            background: #f1e6da;
            color: #49352b;
        }

        .btn-back:hover {
            background: #e8d6c5;
        }

        .error-box {
            background: #fde8e6;
            color: #a52a2a;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
            line-height: 1.7;
        }

        footer {
            text-align: center;
            padding: 18px;
            background: #a32620;
            color: white;
            font-size: 11px;
            margin-top: 25px;
        }

        @media (max-width: 800px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
            }

            .content {
                padding: 22px 16px;
            }

            .topbar {
                padding: 16px;
            }
        }

        @media (max-width: 480px) {
            .card {
                padding: 18px;
            }

            .button-group {
                flex-direction: column-reverse;
            }

            .button-group .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="layout">

        <aside class="sidebar">

            <div class="brand">
                <h2>YOISHO RAMEN</h2>
                <p>OWNER MANAGEMENT SYSTEM</p>
            </div>

            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('owner.dashboard') }}"
                class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                Dashboard Stok
            </a>

            <a href="{{ route('owner.bahan-baku.index') }}"
                class="nav-link {{ request()->routeIs('owner.bahan-baku.*') ? 'active' : '' }}">
                Stok Bahan Baku
            </a>

            <a href="{{ route('owner.resep.index') }}"
                class="nav-link {{ request()->routeIs('owner.resep.*') ? 'active' : '' }}">
                Resep Menu
            </a>

            <a href="{{ route('owner.estimasi.index') }}"
                class="nav-link {{ request()->routeIs('owner.estimasi.*') ? 'active' : '' }}">
                Estimasi Permintaan
            </a>

            <a href="{{ route('owner.rekomendasi-restok') }}"
                class="nav-link {{ request()->routeIs('owner.rekomendasi-restok') ? 'active' : '' }}">
                Rekomendasi Restok
            </a>

            <a href="{{ route('owner.input-stok') }}"
                class="nav-link {{ request()->routeIs('owner.input-stok*') ? 'active' : '' }}">
                Input Stok Masuk
            </a>

            <a href="{{ route('owner.hasil-spk') }}"
                class="nav-link {{ request()->routeIs('owner.hasil-spk') ? 'active' : '' }}">
                Hasil SPK
            </a>

            <div class="menu-label">AKUN</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">
                    Keluar dari Sistem
                </button>
            </form>

        </aside>

        <main class="main">

            <header class="topbar">
                <h1>Tambah Resep Menu</h1>
                <p>Sistem Pemesanan Yoisho Ramen Cianjur</p>
            </header>

            <div class="content">

                <a href="{{ route('owner.resep.index') }}" class="back">
                    ← Kembali ke Daftar Resep
                </a>

                <h2 class="page-title">Tambah Resep Menu</h2>

                <p class="subtitle">
                    Hubungkan menu dengan bahan baku yang digunakan
                    untuk membuat satu porsi menu Yoisho Ramen.
                </p>

                <section class="card">

                    <h3>Form Tambah Resep</h3>

                    <div class="info">
                        <strong>Informasi:</strong><br>
                        Masukkan jumlah bahan baku yang dibutuhkan untuk
                        menghasilkan satu porsi menu. Satuan mengikuti
                        satuan bahan baku yang sudah terdaftar.
                    </div>

                    @if ($errors->any())
                        <div class="error-box">
                            <strong>Periksa kembali data:</strong>
                            <ul style="padding-left: 20px; margin-top: 8px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('owner.resep.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="id_menu">
                                Pilih Menu <span class="required">*</span>
                            </label>

                            <select name="id_menu" id="id_menu" required>
                                <option value="">-- Pilih Menu --</option>

                                @foreach ($menu as $item)
                                    <option value="{{ $item->id_menu }}"
                                        {{ old('id_menu') == $item->id_menu ? 'selected' : '' }}>
                                        {{ $item->nama_menu }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="id_bahan">
                                Pilih Bahan Baku <span class="required">*</span>
                            </label>

                            <select name="id_bahan" id="id_bahan" required>
                                <option value="">-- Pilih Bahan Baku --</option>

                                @foreach ($bahanBaku as $bahan)
                                    <option value="{{ $bahan->id_bahan }}" data-satuan="{{ $bahan->satuan }}"
                                        {{ old('id_bahan') == $bahan->id_bahan ? 'selected' : '' }}>
                                        {{ $bahan->nama_bahan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jumlah_bahan">
                                Jumlah Bahan per Porsi <span class="required">*</span>
                            </label>

                            <input type="number" name="jumlah_bahan" id="jumlah_bahan"
                                value="{{ old('jumlah_bahan') }}" min="0.01" step="0.01"
                                placeholder="Contoh: 1 atau 0.25" required>
                        </div>

                        <div class="form-group">
                            <label for="satuan">Satuan Bahan Baku</label>

                            <input type="text" id="satuan"
                                placeholder="Satuan otomatis muncul setelah memilih bahan" readonly>
                        </div>

                        <div class="button-group">

                            <a href="{{ route('owner.resep.index') }}" class="btn btn-back">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Resep
                            </button>

                        </div>

                    </form>

                </section>

            </div>

            <footer>
                &copy; 2026 Yoisho Ramen Cianjur. All Rights Reserved.
            </footer>

        </main>

    </div>

    <script>
        const pilihanBahan = document.getElementById('id_bahan');
        const satuanInput = document.getElementById('satuan');

        function tampilkanSatuan() {
            const pilihan = pilihanBahan.options[pilihanBahan.selectedIndex];
            satuanInput.value = pilihan.dataset.satuan || '';
        }

        pilihanBahan.addEventListener('change', tampilkanSatuan);
        tampilkanSatuan();
    </script>

</body>

</html>
