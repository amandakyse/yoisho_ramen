<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estimasi Permintaan - Yoisho Ramen</title>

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
        }

        .topbar h1 {
            font-size: 20px;
        }

        .topbar p {
            font-size: 12px;
            color: #f7d9c8;
            margin-top: 5px;
        }

        .container {
            padding: 30px;
            max-width: 1500px;
            margin: auto;
        }

        .welcome {
            margin-bottom: 22px;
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

        .info {
            background: #fff0c9;
            border-left: 5px solid #e9a52d;
            border-radius: 8px;
            padding: 17px;
            margin-bottom: 25px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #e2f4df;
            color: #27632c;
            font-size: 13px;
        }

        .alert-error {
            background: #ffe1df;
            color: #8b2420;
        }

        .category-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 25px;
        }

        .filter-btn {
            border: 1px solid #e5c9b5;
            background: white;
            color: #754c39;
            padding: 11px 18px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .filter-btn:hover {
            background: #ffe5c8;
        }

        .filter-btn.active {
            background: #982923;
            color: white;
            border-color: #982923;
        }

        .category-heading {
            color: #922923;
            font-size: 19px;
            margin-bottom: 17px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .menu-card {
            background: white;
            border: 1px solid #eee0d4;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(60, 30, 20, .04);
        }

        .menu-card h3 {
            font-size: 16px;
            margin-bottom: 9px;
        }

        .category {
            display: inline-block;
            background: #fff0d5;
            color: #9e5420;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            margin-bottom: 18px;
        }

        .field-label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .input-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        input {
            width: 100%;
            min-width: 0;
            padding: 12px;
            border: 1px solid #decfc1;
            border-radius: 7px;
            font-size: 13px;
            outline: none;
        }

        input:focus {
            border-color: #a52b25;
        }

        .unit {
            color: #806e62;
            font-size: 12px;
        }

        .current {
            font-size: 11px;
            color: #82736a;
            margin-top: 10px;
        }

        .btn {
            width: 100%;
            border: none;
            background: #a52b25;
            color: white;
            padding: 12px;
            border-radius: 7px;
            font-weight: bold;
            font-size: 12px;
            cursor: pointer;
            margin-top: 17px;
        }

        .btn:hover {
            background: #81201c;
        }

        .empty {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            color: #806e62;
            grid-column: 1 / -1;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #982923;
            color: white;
            font-size: 12px;
            margin-top: 30px;
        }

        @media(max-width: 1100px) {
            .menu-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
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

            .container {
                padding: 20px 14px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .filter-btn {
                padding: 10px 13px;
            }
        }
    </style>
</head>

<body>

    <div class="layout">

        <!-- SIDEBAR OWNER -->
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

        <!-- KONTEN UTAMA -->
        <div class="main-content">

            <header class="topbar">
                <h1>Estimasi Permintaan Menu</h1>
                <p>Pengelolaan data estimasi permintaan Yoisho Ramen</p>
            </header>

            <main class="container">

                <section class="welcome">
                    <h2>Estimasi Permintaan Menu</h2>
                    <p>
                        Masukkan perkiraan jumlah porsi setiap menu yang
                        diperkirakan akan dipesan pelanggan. Data ini digunakan
                        dalam perhitungan SPK Fuzzy Tsukamoto.
                    </p>
                </section>

                <div class="info">
                    <strong>Informasi:</strong><br>
                    Estimasi permintaan menggunakan rentang 0–200 porsi
                    sesuai simulasi perhitungan Fuzzy Tsukamoto pada proyek.
                    Isi berdasarkan perkiraan permintaan untuk periode yang sama.
                </div>

                @if (session('success'))
                    <div class="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-error">
                        {{ session('warning') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @php
                    $daftarKategori = $menu
                        ->pluck('kategori')
                        ->filter()
                        ->unique('id_kategori')
                        ->sortBy('nama_kategori');
                @endphp

                <!-- FILTER KATEGORI -->
                <div class="category-filter">

                    <button type="button" class="filter-btn active" data-filter="semua">
                        Semua Menu
                    </button>

                    @foreach ($daftarKategori as $kategori)
                        <button type="button" class="filter-btn" data-filter="kategori-{{ $kategori->id_kategori }}">
                            {{ $kategori->nama_kategori }}
                        </button>
                    @endforeach

                </div>

                <h3 class="category-heading" id="categoryHeading">
                    Semua Menu
                </h3>

                <!-- DAFTAR MENU -->
                <div class="menu-grid">

                    @forelse($menu as $item)
                        <div class="menu-card" data-category="kategori-{{ $item->id_kategori }}">

                            <h3>{{ $item->nama_menu }}</h3>

                            <span class="category">
                                {{ $item->kategori->nama_kategori ?? 'Tanpa kategori' }}
                            </span>

                            <form action="{{ route('owner.estimasi.update', $item->id_menu) }}" method="POST">

                                @csrf

                                <label class="field-label">
                                    Estimasi Permintaan
                                </label>

                                <div class="input-group">

                                    <input type="number" name="estimasi_permintaan" min="0" max="200"
                                        step="0.01"
                                        value="{{ old('estimasi_permintaan', $item->estimasi_permintaan) }}"
                                        placeholder="Contoh: 15" required>

                                    <span class="unit">Porsi</span>

                                </div>

                                <div class="current">
                                    Estimasi tersimpan:
                                    {{ $item->estimasi_permintaan !== null ? $item->estimasi_permintaan . ' porsi' : 'Belum diisi' }}
                                </div>

                                <button type="submit" class="btn">
                                    Simpan Estimasi
                                </button>

                            </form>

                        </div>

                    @empty

                        <div class="empty">
                            Belum ada data menu.
                        </div>
                    @endforelse

                </div>

            </main>

            <footer>
                &copy; 2026 Yoisho Ramen Cianjur
            </footer>

        </div>

    </div>

    <!-- FILTER KATEGORI -->
    <script>
        const filterButtons = document.querySelectorAll('.filter-btn');
        const menuCards = document.querySelectorAll('.menu-card');
        const categoryHeading = document.getElementById('categoryHeading');

        filterButtons.forEach(button => {

            button.addEventListener('click', function() {

                const filter = this.dataset.filter;

                filterButtons.forEach(item => {
                    item.classList.remove('active');
                });

                this.classList.add('active');

                menuCards.forEach(card => {

                    const cocok = filter === 'semua' ||
                        card.dataset.category === filter;

                    card.style.display = cocok ? 'block' : 'none';

                });

                categoryHeading.textContent =
                    filter === 'semua' ?
                    'Semua Menu' :
                    this.textContent.trim();

            });

        });
    </script>

</body>

</html>
