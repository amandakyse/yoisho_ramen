<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Stok Masuk - Yoisho Ramen</title>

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
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #49352c;
        }

        input,
        select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dfd0c1;
            border-radius: 8px;
            background: white;
            color: #382820;
            font-size: 13px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #982923;
            box-shadow: 0 0 0 2px rgba(152, 41, 35, .08);
        }

        input[readonly] {
            background: #faf7f3;
            color: #806b60;
        }

        .form-help {
            font-size: 11px;
            color: #89796f;
            margin-top: 6px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            text-decoration: none;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-primary {
            background: #982923;
            color: white;
        }

        .btn-primary:hover {
            background: #7e211d;
        }

        .btn-secondary {
            background: #f3e8dc;
            color: #563d30;
        }

        .btn-secondary:hover {
            background: #ead9c8;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            background: #e8f5ec;
            color: #267044;
            border: 1px solid #cce8d4;
        }

        .alert-error {
            background: #fde8e6;
            color: #a52a2a;
            border: 1px solid #f4ceca;
        }

        .info-box {
            background: #fff3d0;
            border: 1px solid #ead79b;
            border-left: 4px solid #d6a22c;
            padding: 16px;
            border-radius: 8px;
            color: #654b30;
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

            .welcome h2 {
                font-size: 21px;
            }

            .section {
                padding: 16px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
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
                    <h1>Input Stok Masuk</h1>
                    <p>Sistem Pemesanan Yoisho Ramen Cianjur</p>
                </div>

                <div class="owner-info">
                    {{ session('pegawai_nama') }}
                </div>
            </header>

            <main class="container">

                <section class="welcome">
                    <h2>Penambahan Stok Bahan Baku</h2>
                    <p>
                        Catat bahan baku yang baru diterima untuk memperbarui
                        persediaan bahan baku Yoisho Ramen.
                    </p>
                </section>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        <strong>Periksa kembali data:</strong>
                        <ul style="padding-left: 20px; margin-top: 7px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="section">

                    <h3 class="section-title">Form Stok Masuk</h3>

                    <p class="section-description">
                        Pilih bahan baku yang diterima, lalu masukkan jumlah
                        stok tambahan sesuai satuan bahan baku.
                    </p>

                    <form action="{{ route('owner.input-stok.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="id_bahan">Pilih Bahan Baku</label>

                            <select name="id_bahan" id="id_bahan" required>
                                <option value="">-- Pilih Bahan Baku --</option>

                                @foreach ($bahanBaku as $bahan)
                                    <option value="{{ $bahan->id_bahan }}" data-stok="{{ $bahan->stok }}"
                                        data-satuan="{{ $bahan->satuan }}"
                                        {{ old('id_bahan') == $bahan->id_bahan ? 'selected' : '' }}>
                                        {{ $bahan->nama_bahan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="stok_sekarang">Stok Saat Ini</label>

                            <input type="text" id="stok_sekarang" placeholder="Pilih bahan baku terlebih dahulu"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label for="jumlah_masuk">Jumlah Stok Masuk</label>

                            <input type="number" name="jumlah_masuk" id="jumlah_masuk"
                                value="{{ old('jumlah_masuk') }}" min="0.01" step="0.01"
                                placeholder="Masukkan jumlah stok" required>

                            <p class="form-help">
                                Masukkan jumlah tambahan stok sesuai satuan bahan baku.
                            </p>
                        </div>

                        <div class="form-group">
                            <label for="stok_akhir">Perkiraan Stok Setelah Penambahan</label>

                            <input type="text" id="stok_akhir" placeholder="Akan dihitung otomatis" readonly>
                        </div>

                        <div class="button-group">
                            <button type="submit" class="btn btn-primary">
                                Simpan Stok Masuk
                            </button>

                            <a href="{{ route('owner.bahan-baku.index') }}" class="btn btn-secondary">
                                Lihat Data Bahan Baku
                            </a>
                        </div>

                    </form>

                </section>

                <section class="section">

                    <h3 class="section-title">Informasi Penambahan Stok</h3>

                    <div class="info-box">
                        <strong>Perhatian:</strong><br>
                        Jumlah stok masuk akan ditambahkan ke stok yang sudah ada.
                        Sistem tidak mengganti atau menghapus stok sebelumnya.
                        Setelah penambahan berhasil, data stok terbaru dapat
                        dilihat pada halaman Stok Bahan Baku.
                    </div>

                </section>

            </main>

            <footer>
                &copy; 2026 Yoisho Ramen Cianjur
            </footer>

        </div>

    </div>

    <script>
        const pilihanBahan = document.getElementById('id_bahan');
        const stokSekarang = document.getElementById('stok_sekarang');
        const jumlahMasuk = document.getElementById('jumlah_masuk');
        const stokAkhir = document.getElementById('stok_akhir');

        function hitungStok() {
            const pilihan = pilihanBahan.options[pilihanBahan.selectedIndex];

            if (!pilihan.value) {
                stokSekarang.value = '';
                stokAkhir.value = '';
                return;
            }

            const stok = parseFloat(pilihan.dataset.stok) || 0;
            const satuan = pilihan.dataset.satuan || '';
            const tambahan = parseFloat(jumlahMasuk.value) || 0;

            stokSekarang.value = stok.toFixed(2) + ' ' + satuan;
            stokAkhir.value = (stok + tambahan).toFixed(2) + ' ' + satuan;
        }

        pilihanBahan.addEventListener('change', hitungStok);
        jumlahMasuk.addEventListener('input', hitungStok);

        hitungStok();

        // Notifikasi otomatis hilang setelah 3 detik
        document.querySelectorAll('.alert').forEach(function(alert) {
            setTimeout(function() {
                alert.classList.add('hide');

                setTimeout(function() {
                    alert.remove();
                }, 500);
            }, 3000);
        });
    </script>

</body>

</html>
