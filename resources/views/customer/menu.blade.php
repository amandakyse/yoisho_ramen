<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Yoisho Ramen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff8f0;
            color: #302522;
        }

        header {
            background: #8b2525;
            color: white;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            font-size: 25px;
        }

        header p {
            font-size: 12px;
            margin-top: 5px;
            color: #f7d9c8;
        }

        .cart-button {
            background: #fff5e9;
            color: #8b2525;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            width: 86%;
            max-width: 1200px;
            margin: 35px auto;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #8b2525;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #806b60;
            font-size: 14px;
        }

        .search-box {
            margin-bottom: 25px;
        }

        .search-box input {
            width: 100%;
            padding: 15px;
            border: 1px solid #e5d5c8;
            border-radius: 10px;
            font-size: 14px;
        }

        .section-title {
            font-size: 21px;
            margin-bottom: 18px;
            color: #492c25;
        }

        .categories {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .category {
            padding: 10px 18px;
            border: 1px solid #d9b9a8;
            border-radius: 30px;
            color: #8b2525;
            text-decoration: none;
            font-size: 13px;
            background: white;
        }

        .category.active,
        .category:hover {
            background: #8b2525;
            color: white;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 22px;
        }

        .menu-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #f0e3d9;
            box-shadow: 0 4px 12px rgba(60, 30, 20, 0.06);
        }

        .menu-image {
            width: 100%;
            height: 175px;
            background: #f1e1d3;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9b7865;
            font-size: 14px;
        }

        .menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menu-info {
            padding: 17px;
        }

        .menu-info h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .description {
            font-size: 12px;
            color: #8b7b73;
            min-height: 32px;
        }

        .menu-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            gap: 8px;
        }

        .price {
            color: #8b2525;
            font-weight: bold;
            font-size: 16px;
        }

        .status {
            font-size: 11px;
            color: #23834b;
            background: #e4f5e9;
            padding: 6px 9px;
            border-radius: 20px;
        }

        .add-button {
            width: 100%;
            margin-top: 15px;
            padding: 11px;
            background: #8b2525;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .add-button:hover {
            background: #6f1c1c;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #e4f5e9;
            color: #23834b;
        }

        .alert.error {
            background: #fde8e6;
            color: #a52a2a;
        }

        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 12px;
            color: #806b60;
        }

        footer {
            text-align: center;
            padding: 30px;
            margin-top: 50px;
            background: #8b2525;
            color: white;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            .container {
                width: 90%;
                margin-top: 25px;
            }

            .welcome h2 {
                font-size: 23px;
            }

            .menu-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .menu-image {
                height: 125px;
            }

            .menu-info {
                padding: 12px;
            }

            .menu-info h3 {
                font-size: 14px;
            }

            .price {
                font-size: 13px;
            }
        }

        @media (max-width: 350px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <header>
        <div>
            <h1>YOISHO RAMEN</h1>
            <p>Japanese Food & Restaurant</p>
        </div>

        <a href="{{ route('customer.keranjang') }}" class="cart-button">
            Keranjang ({{ collect(session('keranjang', []))->sum('jumlah') }})
        </a>
    </header>

    <main class="container">

        <section class="welcome">
            <h2>Selamat Datang di Yoisho Ramen!</h2>
            <p>Pilih menu favoritmu dan nikmati hidangan kami.</p>
        </section>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('customer.menu') }}" method="GET" class="search-box">
            <input type="text" name="search" placeholder="Cari menu favoritmu..." value="{{ request('search') }}">
        </form>

        <h3 class="section-title">Kategori Menu</h3>

        <div class="categories">
            <a href="{{ route('customer.menu') }}" class="category {{ !request('kategori') ? 'active' : '' }}">
                Semua
            </a>

            @foreach ($kategori as $item)
                <a href="{{ route('customer.menu', ['kategori' => $item->id_kategori]) }}"
                    class="category {{ request('kategori') == $item->id_kategori ? 'active' : '' }}">
                    {{ $item->nama_kategori }}
                </a>
            @endforeach
        </div>

        <h3 class="section-title">Daftar Menu</h3>

        <div class="menu-grid">

            @forelse ($menu as $item)
                <div class="menu-card">

                    <div class="menu-image">
                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_menu }}">
                        @else
                            Foto Menu
                        @endif
                    </div>

                    <div class="menu-info">
                        <h3>{{ $item->nama_menu }}</h3>

                        <p class="description">
                            {{ $item->deskripsi ?? 'Menu pilihan Yoisho Ramen.' }}
                        </p>

                        <div class="menu-bottom">
                            <span class="price">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </span>

                            <span class="status">Tersedia</span>
                        </div>

                        <form action="{{ route('customer.keranjang.tambah', $item->id_menu) }}" method="POST">
                            @csrf
                            <button type="submit" class="add-button">
                                + Tambah ke Keranjang
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <div class="empty">
                    Belum ada menu yang tersedia.
                </div>
            @endforelse

        </div>

    </main>

    <footer>
        &copy; 2026 Yoisho Ramen Cianjur
    </footer>

</body>

</html>
