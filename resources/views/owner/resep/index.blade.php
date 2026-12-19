
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Resep Menu - Yoisho Ramen</title>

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

        /* SIDEBAR SAMA DENGAN DASHBOARD */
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

        /* MAIN CONTENT */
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

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h2 {
            color: #922923;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #806b60;
            font-size: 13px;
            line-height: 1.6;
        }

        /* SECTION SAMA DENGAN DASHBOARD */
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

        /* BUTTON */
        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
        }

        .btn-primary {
            background: #982923;
            color: white;
        }

        .btn-primary:hover {
            background: #7e211d;
        }

        .btn-edit {
            background: #fff0d9;
            color: #a36516;
        }

        .btn-delete {
            background: #fde8e6;
            color: #a52a2a;
        }

        /* TABLE SAMA DENGAN DASHBOARD */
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

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .empty {
            text-align: center;
            padding: 35px 15px;
            color: #806b60;
            font-size: 13px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #e4f5e9;
            color: #23834b;
            font-size: 12px;
        }

        .alert-error {
            background: #fde8e6;
            color: #a52a2a;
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

            .section {
                padding: 16px;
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
                    <h1>Pengelolaan Resep Menu</h1>
                    <p>Sistem Pemesanan Yoisho Ramen Cianjur</p>
                </div>

                <div class="owner-info">
                    {{ session('pegawai_nama') }}
                </div>
            </header>

            <main class="container">

                <section class="page-heading">
                    <h2>Pengelolaan Resep Menu</h2>
                    <p>
                        Kelola komposisi bahan baku yang digunakan
                        untuk setiap menu Yoisho Ramen.
                    </p>
                </section>

                @if (session('success'))
                    <div class="alert auto-hide">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error auto-hide">
                        <strong>Periksa kembali data:</strong>
                        <ul style="padding-left:20px; margin-top:8px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="section">

                    <div class="section-heading">
                        <h2 class="section-title">Daftar Resep Menu</h2>

                        <a href="{{ route('owner.resep.create') }}"
                            class="btn btn-primary">
                            + Tambah Resep Menu
                        </a>
                    </div>

                    @if ($resep->count() > 0)

                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Menu</th>
                                        <th>Bahan Baku</th>
                                        <th>Jumlah per Porsi</th>
                                        <th>Satuan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($resep as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>

                                            <td>
                                                {{ $item->menu->nama_menu ?? 'Menu tidak ditemukan' }}
                                            </td>

                                            <td>
                                                {{ $item->bahanBaku->nama_bahan ?? 'Bahan tidak ditemukan' }}
                                            </td>

                                            <td>{{ $item->jumlah_bahan }}</td>

                                            <td>
                                                {{ $item->bahanBaku->satuan ?? '-' }}
                                            </td>

                                            <td>
                                                <div class="actions">

                                                    <a href="{{ route('owner.resep.edit', $item->id_resep) }}"
                                                        class="btn btn-edit">
                                                        Edit
                                                    </a>

                                                    <form
                                                        action="{{ route('owner.resep.destroy', $item->id_resep) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus resep ini?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            class="btn btn-delete">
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
                            Belum ada data resep menu.
                            Silakan tambahkan resep terlebih dahulu.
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
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.auto-hide').forEach(function (alert) {
                setTimeout(function () {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';

                    setTimeout(function () {
                        alert.remove();
                    }, 500);
                }, 3000);
            });
        });
    </script>

</body>
</html>
