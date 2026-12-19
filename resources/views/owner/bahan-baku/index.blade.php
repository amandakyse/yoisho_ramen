<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Bahan Baku - Yoisho Ramen</title>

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

        .card {
            background: white;
            border: 1px solid #eee0d4;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(60, 30, 20, .04);
        }

        .card h3 {
            margin-bottom: 20px;
            color: #492c25;
            font-size: 17px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e5d5c8;
            border-radius: 8px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #8b2525;
        }

        button {
            cursor: pointer;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 11px 17px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-primary {
            background: #8b2525;
            color: white;
            margin-top: 18px;
        }

        .btn-primary:hover {
            background: #6f1c1c;
        }

        .btn-edit {
            background: #fff0d9;
            color: #a36516;
        }

        .btn-delete {
            background: #fde8e6;
            color: #a52a2a;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #e4f5e9;
            color: #23834b;
            transition: opacity .5s ease, transform .5s ease;
        }

        .alert-error {
            background: #fde8e6;
            color: #a52a2a;
        }

        .alert.hide {
            opacity: 0;
            transform: translateY(-10px);
            pointer-events: none;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #fff3e8;
            color: #8b2525;
            text-align: left;
            padding: 14px;
            font-size: 13px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #f0e3d9;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .low {
            background: #fde8e6;
            color: #a52a2a;
        }

        .safe {
            background: #e4f5e9;
            color: #23834b;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #806b60;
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

            .container {
                padding: 20px 14px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 16px;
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
                <h1>Pengelolaan Bahan Baku</h1>
                <p>Manajemen persediaan Yoisho Ramen Cianjur</p>
            </header>

            <main class="container">

                <section class="welcome">
                    <h2>Pengelolaan Bahan Baku</h2>
                    <p>
                        Kelola data dan pantau ketersediaan stok bahan baku
                        yang digunakan dalam proses produksi menu Yoisho Ramen.
                    </p>
                </section>

                @if (session('success'))
                    <div class="alert auto-hide-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error auto-hide-error">
                        <ul style="padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORM TAMBAH BAHAN -->
                <section class="card">

                    <h3>Tambah Bahan Baku</h3>

                    <form action="{{ route('owner.bahan-baku.store') }}" method="POST">
                        @csrf

                        <div class="form-grid">

                            <div class="form-group">
                                <label>Nama Bahan Baku</label>
                                <input type="text" name="nama_bahan" value="{{ old('nama_bahan') }}"
                                    placeholder="Contoh: Mie Ramen" required>
                            </div>

                            <div class="form-group">
                                <label>Satuan</label>
                                <input type="text" name="satuan" value="{{ old('satuan') }}"
                                    placeholder="Contoh: kg, liter, pack" required>
                            </div>

                            <div class="form-group">
                                <label>Jumlah Stok</label>
                                <input type="number" name="stok" min="0" step="0.01"
                                    value="{{ old('stok') }}" placeholder="Masukkan jumlah stok" required>
                            </div>

                            <div class="form-group">
                                <label>Stok Minimum</label>
                                <input type="number" name="stok_minimum" min="0" step="0.01"
                                    value="{{ old('stok_minimum') }}" placeholder="Masukkan stok minimum" required>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary">
                            + Simpan Bahan Baku
                        </button>

                    </form>

                </section>

                <!-- DAFTAR BAHAN -->
                <section class="card">

                    <h3>Daftar Bahan Baku</h3>

                    @if ($bahanBaku->count() > 0)

                        <div class="table-wrapper">

                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Bahan</th>
                                        <th>Satuan</th>
                                        <th>Stok Saat Ini</th>
                                        <th>Stok Minimum</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($bahanBaku as $index => $bahan)
                                        <tr>

                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $bahan->nama_bahan }}</td>
                                            <td>{{ $bahan->satuan }}</td>
                                            <td>{{ $bahan->stok }}</td>
                                            <td>{{ $bahan->stok_minimum }}</td>

                                            <td>
                                                @if ($bahan->stok <= $bahan->stok_minimum)
                                                    <span class="status low">Stok Menipis</span>
                                                @else
                                                    <span class="status safe">Stok Aman</span>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="actions">

                                                    <a href="{{ route('owner.bahan-baku.edit', $bahan->id_bahan) }}"
                                                        class="btn btn-edit">
                                                        Edit
                                                    </a>

                                                    <form
                                                        action="{{ route('owner.bahan-baku.destroy', $bahan->id_bahan) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus bahan baku ini?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-delete">
                                                            Hapus
                                                        </button>

                                                    </form>

                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>

                        </div>
                    @else
                        <div class="empty">
                            Belum ada data bahan baku.
                        </div>

                    @endif

                </section>

            </main>

            <footer>
                &copy; 2026 Yoisho Ramen Cianjur
            </footer>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.auto-hide-success').forEach(function(alert) {
                setTimeout(function() {
                    alert.classList.add('hide');

                    setTimeout(function() {
                        alert.remove();
                    }, 500);

                }, 3000);
            });

            document.querySelectorAll('.auto-hide-error').forEach(function(alert) {
                setTimeout(function() {
                    alert.classList.add('hide');

                    setTimeout(function() {
                        alert.remove();
                    }, 500);

                }, 5000);
            });

        });
    </script>

</body>

</html>
