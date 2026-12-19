<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Digital - Yoisho Ramen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --red: #a20d0d;
            --red-dark: #850909;
            --yellow: #ffe69a;
            --cream: #fff8df;
            --white: #ffffff;
            --brown: #493126;
            --muted: #806f60;
            --border: #e8d6a9;
        }

        body {
            background: var(--cream);
            color: var(--brown);
            padding-bottom: 95px;
        }

        header {
            background: var(--yellow);
            padding: 16px 5%;
            border-bottom: 2px solid #e8ce78;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .header-inner {
            max-width: 1100px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            max-width: 42px;
            max-height: 42px;
            object-fit: contain;
            flex-shrink: 0;
            display: block;
            border-radius: 50%;
        }

        .brand h1 {
            color: var(--red);
            font-size: 19px;
        }

        .brand p {
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
        }

        .cart-button {
            background: var(--red);
            color: white;
            padding: 11px 15px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .container {
            width: 92%;
            max-width: 1100px;
            margin: 25px auto;
        }

        .welcome {
            margin-bottom: 20px;
        }

        .welcome h2 {
            color: var(--red);
            font-size: 23px;
            margin-bottom: 7px;
        }

        .welcome p {
            font-size: 13px;
            color: var(--muted);
        }

        .search-box {
            margin: 18px 0;
        }

        .search-box input {
            width: 100%;
            padding: 13px 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            font-size: 14px;
            outline: none;
        }

        .search-box input:focus {
            border-color: var(--red);
        }

        .section-title {
            font-size: 18px;
            margin: 22px 0 13px;
        }

        .categories {
            display: flex;
            gap: 9px;
            overflow-x: auto;
            padding-bottom: 10px;
            scrollbar-width: thin;
        }

        .category {
            text-decoration: none;
            white-space: nowrap;
            padding: 9px 17px;
            border: 1px solid #d8bd82;
            border-radius: 25px;
            background: white;
            color: var(--red);
            font-size: 12px;
        }

        .category.active,
        .category:hover {
            background: var(--red);
            color: white;
            border-color: var(--red);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
        }

        .menu-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 3px 9px rgba(80, 45, 15, 0.07);
        }

        .menu-image {
            height: 155px;
            background: #f4dfc2;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-placeholder {
            color: #9b795b;
            font-size: 13px;
        }

        .menu-info {
            padding: 13px;
        }

        .menu-info h3 {
            font-size: 15px;
            margin-bottom: 6px;
            min-height: 35px;
        }

        .description {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
            min-height: 32px;
        }

        .menu-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
        }

        .price {
            color: var(--red);
            font-weight: bold;
            font-size: 14px;
        }

        .status {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            white-space: nowrap;
        }

        .status.available {
            background: #dff2df;
            color: #28733b;
        }

        .status.limited {
            background: #fff0bd;
            color: #926400;
        }

        .status.unavailable {
            background: #f7dddd;
            color: #a52b2b;
        }

        .status.not-calculated {
            background: #e8e8e8;
            color: #666666;
        }

        .add-button {
            width: 100%;
            padding: 11px 7px;
            margin-top: 12px;
            border: none;
            border-radius: 8px;
            background: var(--red);
            color: white;
            font-weight: bold;
            font-size: 12px;
            cursor: pointer;
        }

        .add-button:hover {
            background: var(--red-dark);
        }

        .add-button:disabled {
            background: #b9aaa0;
            cursor: not-allowed;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 15px;
            background: #e1f3e4;
            color: #28733b;
            font-size: 13px;
            transition: opacity .4s;
        }

        .alert.error {
            background: #fbe3e1;
            color: #a52b2b;
        }

        .alert.hide {
            opacity: 0;
        }

        .empty {
            grid-column: 1 / -1;
            text-align: center;
            background: white;
            padding: 40px 15px;
            border-radius: 12px;
            color: var(--muted);
        }

        .bottom-cart {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 20;
            background: var(--red);
            padding: 12px 5%;
            box-shadow: 0 -3px 12px rgba(0, 0, 0, .12);
        }

        .bottom-cart-inner {
            max-width: 1100px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            color: white;
        }

        .cart-summary {
            font-size: 12px;
            font-weight: bold;
        }

        .cart-summary small {
            display: block;
            font-weight: normal;
            margin-top: 4px;
            opacity: .85;
        }

        .view-cart {
            background: var(--yellow);
            color: var(--red);
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: var(--muted);
            font-size: 11px;
        }

        @media (max-width: 700px) {
            .menu-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .menu-image {
                height: 125px;
            }

            .menu-info {
                padding: 10px;
            }

            .menu-info h3 {
                font-size: 13px;
            }

            .price {
                font-size: 12px;
            }

            .status {
                font-size: 9px;
                padding: 5px 7px;
            }

            .add-button {
                font-size: 11px;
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
        <div class="header-inner">
            <div class="brand">
                <img src="{{ asset('assets/images/logo-yoisho.jpg') }}" alt="Logo Yoisho" class="brand-logo">

                <div>
                    <h1>YOISHO! Ramen</h1>
                    <p>Japanese Food & Restaurant</p>
                </div>
            </div>

            <a href="{{ route('customer.keranjang') }}" class="cart-button">
                Keranjang ({{ collect(session('keranjang', []))->sum('jumlah') }})
            </a>
        </div>
    </header>

    <main class="container">

        <section class="welcome">
            <h2>Pilih Menu Favoritmu!</h2>
            <p>Pilih berbagai menu favoritmu dan pesan langsung melalui menu digital Yoisho!</p>
        </section>

        @if (session('success'))
            <div class="alert" id="success-alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert error" id="error-alert">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('customer.menu') }}" method="GET" class="search-box">
            @if (request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif

            <input type="text" name="search" placeholder="Cari ramen, sushi, minuman..."
                value="{{ request('search') }}">
        </form>

        <h3 class="section-title">Kategori Menu</h3>

        <div class="categories">
            <a href="{{ route('customer.menu', request()->only('search')) }}"
                class="category {{ !request('kategori') ? 'active' : '' }}">
                Semua
            </a>

            @foreach ($kategori as $item)
                <a href="{{ route('customer.menu', array_merge(request()->only('search'), ['kategori' => $item->id_kategori])) }}"
                    class="category {{ request('kategori') == $item->id_kategori ? 'active' : '' }}">
                    {{ $item->nama_kategori }}
                </a>
            @endforeach
        </div>

        <h3 class="section-title">Daftar Menu</h3>

        <div class="menu-grid">

            @forelse ($menu as $item)
                @php
                    // SPK hanya berlaku untuk tujuh menu ramen
                    $menuRamen = in_array((int) $item->id_menu, [1, 2, 3, 4, 5, 6, 7], true);

                    if (!$menuRamen) {
                        $statusClass = 'available';
                        $statusLabel = 'Tersedia';
                        $bolehDipesan = true;
                    } else {
                        $status = strtolower(
                            str_replace([' ', '-'], '_', $item->status_ketersediaan ?? 'belum_dihitung'),
                        );

                        if (in_array($status, ['tersedia', 'available'])) {
                            $statusClass = 'available';
                            $statusLabel = 'Tersedia';
                            $bolehDipesan = true;
                        } elseif (in_array($status, ['terbatas', 'limited'])) {
                            $statusClass = 'limited';
                            $statusLabel = 'Terbatas';
                            $bolehDipesan = true;
                        } elseif (in_array($status, ['habis', 'tidak_tersedia', 'not_available'])) {
                            $statusClass = 'unavailable';
                            $statusLabel = 'Habis';
                            $bolehDipesan = false;
                        } else {
                            $statusClass = 'not-calculated';
                            $statusLabel = 'Belum Dihitung';
                            $bolehDipesan = false;
                        }
                    }

                    // Pemetaan gambar berdasarkan nama menu
                    $gambarMenu = [
                        'tomyum ramen' => 'tomyum-ramen.png',
                        'tantan ramen' => 'tantan-ramen.png',
                        'miso ramen' => 'miso-ramen.png',
                        'kare ramen' => 'kare-ramen.png',
                        'chizu ramen' => 'chizu-ramen.png',
                        'brown buttercorn ramen' => 'brown-buttercorn-ramen.png',
                        'hakata ramen' => 'hakata-ramen.png',

                        // Tiga menu Ikura Dry Ramen
                        'ikura dry ramen chizu' => 'ikura-dry-ramen-chizu.png',
                        'ikura dry ramen original' => 'ikura-dry-ramen-original.png',
                        'ikura dry ramen spicy' => 'ikura-dry-ramen-spicy.png',

                        // Alternatif nama jika database memakai nama tanpa "Ikura"
                        'dry ramen chizu' => 'ikura-dry-ramen-chizu.png',
                        'dry ramen original' => 'ikura-dry-ramen-original.png',
                        'dry ramen spicy' => 'ikura-dry-ramen-spicy.png',

                        // SUSHI
                        'california roll' => 'california-roll.png',
                        'crispy california roll' => 'crispy-california-roll.png',
                        'dragon roll' => 'dragon-roll.png',
                        'spicy chicken roll' => 'spicy-chicken-roll.png',
                        'tempura roll' => 'tempura-shrimp-roll.png',

                        // RICE MENU
                        'beef enoki roll' => 'beef-enoki-roll.png',
                        'champignon beef teriyaki' => 'beef-teriyaki-mushroom.png',
                        'karage donburi' => 'chicken-karaage-rice.png',
                        'katsu donburi' => 'chicken-katsu-don.png',
                        'tamago katsu' => 'chicken-katsu-rice.png',

                        // TENDON RICE
                        'medium tendon' => 'ebi-tempura-don.png',
                        'super ozawa tendon' => 'special-ebi-tempura-don.png',
                        'tori tendon' => 'chicken-tempura-don.png',

                        // TOPPING
                        'chicken karage' => 'chicken-karaage.png',
                        'chicken katsu' => 'chicken-katsu.png',
                        'crispy enoki' => 'crispy-enoki-mushroom.png',
                        'ebi furai' => 'ebi-furai.png',
                        'sosis goreng' => 'japanese-sausage.png',

                        // SIDE DISH & DESSERT
                        'caramel pudding' => 'japanese-purin.png',
                        'choco crumble pudding' => 'chocolate-pudding.png',
                        'corn ribs' => 'spicy-corn-ribs.png',
                        'crispy enoki' => 'crispy-enoki-mushroom.png',
                        'dimsum mix' => 'assorted-dimsum.png',
                        'japanese corndog' => 'japanese-sausage.png',
                        'moza japanese corndog' => 'mozzarella-corn-dog.png',
                        'sosis goreng' => 'japanese-sausage.png',

                        // MILKBASE
                        'mathca' => 'iced-matcha-latte.png',
                        'milky banana' => 'iced-banana-milk.png',
                        'milky melon' => 'honeydew-melon-milk.png',
                        'milky strawberry' => 'strawberry-milk.png',
                        'red velvet' => 'red-velvet-milk.png',
                        'swiss choco' => 'chocolate-milk.png',

                        // REFRESHER
                        'lychee squash' => 'lychee-sparkling.png',
                        'mango squash' => 'mango-sparkling.png',
                        'ocean blue' => 'blue-ocean-sparkling.png',
                        'orange squash' => 'orange-sparkling.png',
                        'strawberry squash' => 'strawberry-sparkling.png',

                        // TEA & WATER
                        'iced tea' => 'hot-tea.png',
                        'lemon tea' => 'iced-lemon-tea-2.png',
                        'lychee tea' => 'iced-lychee-tea.png',
                        'mineral water' => 'mineral-water.png',
                        'peach tea' => 'iced-peach-tea.png',
                        'plain tea' => 'hot-tea.png',

                        // COFFEE
                        'americano' => 'iced-americano.png',
                        'ikura' => 'iced-coffee-milk.png',
                        'ikura aren' => 'iced-palm-sugar-coffee.png',
                        'ikura hazelnut' => 'iced-hazelnut-latte.png',
                        'ikura signature' => 'signature-iced-coffee.png',
                    ];

                    $namaMenu = strtolower(trim($item->nama_menu));
                    $namaGambar = $gambarMenu[$namaMenu] ?? null;
                @endphp

                <article class="menu-card">

                    <div class="menu-image">
                        @if ($namaGambar)
                            <img src="{{ asset('assets/images/' . $namaGambar) }}" alt="{{ $item->nama_menu }}"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <span class="image-placeholder" style="display:none;">Foto Menu</span>
                        @elseif ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_menu }}"
                                loading="lazy">
                        @else
                            <span class="image-placeholder">Foto Menu</span>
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

                            <span class="status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <form action="{{ route('customer.keranjang.tambah', $item->id_menu) }}" method="POST">
                            @csrf

                            <button type="submit" class="add-button" {{ !$bolehDipesan ? 'disabled' : '' }}>
                                {{ $bolehDipesan ? '+ Tambah Pesanan' : $statusLabel }}
                            </button>
                        </form>

                    </div>

                </article>

            @empty

                <div class="empty">
                    <h3>Menu Tidak Ditemukan</h3>
                    <p>Coba cari dengan nama menu lainnya.</p>
                </div>
            @endforelse

        </div>

    </main>

    <footer>
        &copy; 2026 Yoisho Ramen Cianjur
    </footer>

    <div class="bottom-cart">
        <div class="bottom-cart-inner">

            <div class="cart-summary">
                🛒 {{ collect(session('keranjang', []))->sum('jumlah') }} Item
                <small>Pesanan favoritmu</small>
            </div>

            <a href="{{ route('customer.keranjang') }}" class="view-cart">
                Lihat Keranjang →
            </a>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                setTimeout(function() {
                    alert.classList.add('hide');

                    setTimeout(function() {
                        alert.remove();
                    }, 400);

                }, 2500);
            });
        });
    </script>

</body>

</html>
