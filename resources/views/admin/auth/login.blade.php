<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Aplikasi Aktivitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ede0d4, #e6ccb2);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
            width: 400px;
            padding: 30px 35px;
        }

        .login-card h3 {
            text-align: center;
            margin-bottom: 25px;
            color: #3e2723;
            font-weight: 600;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-login {
            background-color: #6d4c41;
            color: #fff;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-login:hover {
            background-color: #4e342e;
            transform: scale(1.02);
        }

        .btn-back {
            background-color: #d7ccc8;
            color: #3e2723;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background-color: #bcaaa4;
            transform: scale(1.02);
        }

        .error-message {
            color: #b71c1c;
            font-size: 0.9rem;
        }

        .footer-text {
            text-align: center;
            margin-top: 15px;
            font-size: 0.85rem;
            color: #5d4037;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h3>Selamat Datang</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Login gagal!</strong><br>
                {{ $errors->first('email') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email"
                    class="form-control" placeholder="Masukkan email..." required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" name="password" id="password"
                    class="form-control" placeholder="Masukkan password..." required>
            </div>

            <button type="submit" class="btn btn-login w-100 mt-2">Masuk</button>
        </form>

        <a href="{{ route('beranda') }}" class="btn btn-back w-100 mt-3">← Kembali ke Beranda</a>

        <div class="footer-text mt-3">
            &copy; {{ date('Y') }} Adi Punya | Semua hak dilindungi.
        </div>
    </div>
</body>
</html>
