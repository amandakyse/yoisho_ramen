<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Yoisho Ramen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff8ef;
            color: #3b2925;
        }

        header {
            background: #922b2b;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        header h2 {
            color: white;
            margin-bottom: 4px;
        }

        header a {
            color: #922b2b;
            background: #fff8ef;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 950px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .container h2 {
            color: #922b2b;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #88766d;
            margin-bottom: 25px;
        }

        .alert {
            padding: 13px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
            background: #e4f5e9;
            color: #23834b;
            font-size: 14px;
            font-weight: bold;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        .alert.error {
            background: #ffe5e5;
            color: #b42323;
        }

        .alert.hide {
            opacity: 0;
            transform: translateY(-8px);
        }

        .cart-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 15px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .item-info {
            flex: 1;
        }

        .item-info h3 {
            margin-bottom: 8px;
        }

        .item-info p {
            color: #922b2b;
            font-weight: bold;
        }

        .quantity-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .quantity-area form {
            display: inline;
        }

        .quantity-btn {
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 7px;
            background: #922b2b;
            color: white;
            font-size: 19px;
            cursor: pointer;
            transition: 0.2s;
        }

        .quantity-btn:hover {
            background: #6f1c1c;
        }

        .quantity-number {
            font-weight: bold;
            min-width: 20px;
            text-align: center;
        }

        .subtotal {
            min-width: 125px;
            text-align: right;
            color: #922b2b;
            font-weight: bold;
        }

        .delete-form {
            margin-top: 13px;
        }

        .delete-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border: 1px solid #e7b7b7;
            border-radius: 7px;
            background: #fff0f0;
            color: #b42323;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .delete-btn:hover {
            background: #b42323;
            color: white;
            border-color: #b42323;
        }

        .delete-btn svg {
            width: 16px;
            height: 16px;
        }

        .summary {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .checkout {
            display: block;
            width: 100%;
            text-align: center;
            background: #922b2b;
            color: white;
            padding: 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .checkout:hover {
            background: #6f1c1c;
        }

        .empty {
            background: white;
            text-align: center;
            padding: 55px 20px;
            border-radius: 12px;
        }

        .empty a {
            display: inline-block;
            margin-top: 20px;
            color: white;
            background: #922b2b;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
        }

        /* POPUP KONFIRMASI */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(35, 20, 15, 0.55);
            display: none;
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 999;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            width: 100%;
            max-width: 390px;
            background: #fffaf3;
            border-radius: 17px;
            padding: 30px 25px;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.2);
            animation: popupIn 0.25s ease;
        }

        @keyframes popupIn {
            from {
                opacity: 0;
                transform: translateY(15px) scale(0.96);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 18px;
            background: #fbe5e2;
            color: #922b2b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-icon svg {
            width: 29px;
            height: 29px;
        }

        .modal-box h3 {
            color: #922b2b;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .modal-box p {
            color: #806b60;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
        }

        .modal-actions button {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .cancel-btn {
            background: white;
            color: #6c5148;
            border: 1px solid #dfcfc3;
        }

        .cancel-btn:hover {
            background: #f4ece4;
        }

        .confirm-delete-btn {
            background: #922b2b;
            color: white;
            border: 1px solid #922b2b;
        }

        .confirm-delete-btn:hover {
            background: #711d1d;
        }

        @media (max-width: 650px) {
            header {
                padding: 18px 5%;
            }

            .cart-card {
                flex-wrap: wrap;
                gap: 15px;
            }

            .quantity-area {
                order: 3;
            }

            .subtotal {
                min-width: auto;
                margin-left: auto;
            }
        }
    </style>
</head>

<body>

    <header>
        <div>
            <h2>YOISHO RAMEN</h2>
            <small>Japanese Food & Restaurant</small>
        </div>

        <a href="{{ route('customer.menu') }}">Kembali ke Menu</a>
    </header>

    <div class="container">

        <h2>Keranjang Belanja</h2>
        <p class="subtitle">Periksa kembali menu pesanan kamu.</p>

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

        @if (count($keranjang) > 0)

            @foreach ($keranjang as $id => $item)
                <div class="cart-card">

                    <div class="item-info">
                        <h3>{{ $item['nama_menu'] }}</h3>

                        <p>
                            Rp {{ number_format($item['harga'], 0, ',', '.') }}
                        </p>

                        <form action="{{ route('customer.keranjang.hapus', $id) }}" method="POST" class="delete-form"
                            onsubmit="return openDeleteModal(event, this)">
                            @csrf

                            <button type="submit" class="delete-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18" />
                                    <path d="M8 6V4h8v2" />
                                    <path d="M19 6l-1 14H6L5 6" />
                                    <path d="M10 11v5M14 11v5" />
                                </svg>
                                Hapus Menu
                            </button>
                        </form>
                    </div>

                    <div class="quantity-area">

                        <form action="{{ route('customer.keranjang.ubah', $id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="aksi" value="kurang">
                            <button type="submit" class="quantity-btn">−</button>
                        </form>

                        <span class="quantity-number">
                            {{ $item['jumlah'] }}
                        </span>

                        <form action="{{ route('customer.keranjang.ubah', $id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="aksi" value="tambah">
                            <button type="submit" class="quantity-btn">+</button>
                        </form>

                    </div>

                    <div class="subtotal">
                        Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                    </div>

                </div>
            @endforeach

            @php
                $total = collect($keranjang)->sum(function ($item) {
                    return $item['harga'] * $item['jumlah'];
                });
            @endphp

            <div class="summary">
                <div class="total">
                    <span>Total Pesanan</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <a href="{{ route('customer.checkout') }}" class="checkout">
                    Lanjut ke Checkout
                </a>
            </div>
        @else
            <div class="empty">
                <h3>Keranjang Kamu Masih Kosong</h3>
                <p>Yuk, pilih menu favoritmu terlebih dahulu!</p>

                <a href="{{ route('customer.menu') }}">
                    Pilih Menu
                </a>
            </div>

        @endif

    </div>

    <!-- POPUP KONFIRMASI HAPUS -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">

            <div class="modal-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M3 6h18" />
                    <path d="M8 6V4h8v2" />
                    <path d="M19 6l-1 14H6L5 6" />
                    <path d="M10 11v5M14 11v5" />
                </svg>
            </div>

            <h3>Hapus Menu?</h3>

            <p>
                Apakah kamu yakin ingin menghapus menu ini dari keranjang?
                Menu yang dihapus tidak akan masuk ke pesanan.
            </p>

            <div class="modal-actions">
                <button type="button" class="cancel-btn" onclick="closeDeleteModal()">
                    Batal
                </button>

                <button type="button" class="confirm-delete-btn" onclick="confirmDelete()">
                    Ya, Hapus
                </button>
            </div>

        </div>
    </div>

    <script>
        let selectedDeleteForm = null;

        function openDeleteModal(event, form) {
            event.preventDefault();

            selectedDeleteForm = form;

            document.getElementById('deleteModal').classList.add('show');

            return false;
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
            selectedDeleteForm = null;
        }

        function confirmDelete() {
            if (selectedDeleteForm) {
                selectedDeleteForm.submit();
            }
        }

        document.getElementById('deleteModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeDeleteModal();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });

        const alertBox = document.getElementById('success-alert');
        const errorBox = document.getElementById('error-alert');

        [alertBox, errorBox].forEach(function(alert) {
            if (alert) {
                setTimeout(() => {
                    alert.classList.add('hide');

                    setTimeout(() => {
                        alert.remove();
                    }, 400);

                }, 2500);
            }
        });
    </script>

</body>

</html>
