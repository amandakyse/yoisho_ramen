<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pegawai - Yoisho Ramen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fff5e9;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(80, 30, 20, 0.12);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            color: #922b25;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .logo p {
            color: #806b60;
            font-size: 14px;
        }

        .login-title {
            text-align: center;
            color: #382722;
            font-size: 22px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #49352e;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 13px;
            border: 1px solid #e3d6cc;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #a5322a;
        }

        .error-message {
            color: #c62828;
            font-size: 13px;
            margin-top: 6px;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #922b25;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #741f1b;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #9b8980;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="logo">
            <h1>YOISHO RAMEN</h1>
            <p>Japanese Food & Restaurant</p>
        </div>

        <h2 class="login-title">Login Pegawai</h2>

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username"
                    value="{{ old('username') }}" required>
                @error('username')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-login">
                Masuk
            </button>
        </form>

        <div class="footer">
            &copy; 2026 Yoisho Ramen Cianjur
        </div>

    </div>

</body>

</html>
