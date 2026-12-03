<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Soope Food</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

       body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;

            background-image:
                linear-gradient(
                rgba(0, 0, 0, 0.25),
                rgba(0, 0, 0, 0.25)
                ),
                url('images/shoppe2d.jpg');

                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;

                display: flex;
                justify-content: center;
                align-items: center;
            }

        .circle {
            position: fixed;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }

        .circle-one {
            width: 350px;
            height: 350px;
            top: -100px;
            left: -100px;
        }

        .circle-two {
            width: 450px;
            height: 450px;
            bottom: -180px;
            right: -100px;
        }

        .login-card {
            width: 420px;
            max-width: calc(100% - 30px);
            background: white;
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .brand-title {
            color: #e63946;
            font-size: 32px;
            font-weight: bold;
        }

        .account-info {
            background: #fff1f2;
            border: 1px solid #ffd5d9;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 22px;
        }

        .account-info p {
            margin: 5px 0;
            font-size: 13px;
            color: #444;
        }

        .form-control {
            padding: 11px;
            border-radius: 9px;
        }

        .login-button {
            background: #e63946;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 9px;
            font-weight: bold;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #bd2634;
            color: white;
        }

        .footer-text {
            font-size: 12px;
            color: #888;
        }
    </style>
</head>

<body>

    <div class="circle circle-one"></div>
    <div class="circle circle-two"></div>

    <div class="login-card">

        <div class="text-center mb-4">
            <h2 class="brand-title">Soope Food</h2>
            <p class="text-secondary mb-0">Login Administrator</p>
            <small class="text-muted">Silakan masuk ke akun administrator</small>
        </div>

        <!-- INFORMASI AKUN -->
        <div class="account-info">
            <h6 class="fw-bold text-danger mb-2">
                Informasi Akun Admin
            </h6>

            <p>
                <strong>Email:</strong> samawal@example.com
            </p>

            <p>
                <strong>Password:</strong> samawal123
            </p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                Periksa kembali email dan password.
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form action="{{ url('/actionlogin') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit" class="btn login-button w-100">
                Login Administrator
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="footer-text mb-0">
                &copy; 2026 Soope Food. All Rights Reserved.
            </p>
        </div>

    </div>

</body>
</html>
