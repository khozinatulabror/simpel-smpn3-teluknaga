<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | SIMPEL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #0d47a1;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 18px;
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }

        .background-image {
            position: absolute;
            inset: -12px;
            z-index: -2;
            background-image: url('{{ asset('images/sekolah.png') }}');
            background-size: cover;
            background-position: center;
            filter: blur(5px);
            transform: scale(1.04);
        }

        .background-overlay {
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(
                135deg,
                rgba(7, 35, 78, 0.88),
                rgba(13, 71, 161, 0.72),
                rgba(10, 35, 75, 0.86)
            );
        }

        .decoration {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            filter: blur(2px);
            z-index: -1;
            pointer-events: none;
        }

        .decoration-one {
            top: -140px;
            left: -100px;
        }

        .decoration-two {
            bottom: -170px;
            right: -90px;
            width: 450px;
            height: 450px;
        }

        .login-card {
            width: 100%;
            max-width: 465px;
            padding: 42px 42px 35px;
            background: rgba(255, 255, 255, 0.97);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 24px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.30);
            animation: fadeIn 0.7s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* LOGO SEKOLAH TANPA KOTAK PUTIH */
        .brand-icon {
            width: 82px;
            height: 82px;
            margin: 0 auto 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            padding: 0;
            border: none;
            border-radius: 0;
            box-shadow: none;
            overflow: visible;
        }

        .brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: transparent;
        }

        /* NAMA SEKOLAH BERWARNA HITAM */
        .school-name {
            color: #263238;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 9px;
        }

        .login-title {
            text-align: center;
            color: #1e293b;
            font-size: 29px;
            font-weight: 800;
            margin: 0;
        }

        .login-subtitle {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-top: 9px;
            margin-bottom: 30px;
        }

        .form-label {
            display: block;
            color: #334155;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 21px;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 17px;
            pointer-events: none;
        }

        .form-control-custom {
            width: 100%;
            height: 54px;
            padding: 0 16px 0 47px;
            border: 1px solid #dbe2ea;
            border-radius: 12px;
            background: #f8fafc;
            color: #1e293b;
            font-size: 15px;
            outline: none;
            transition: all 0.25s ease;
        }

        .form-control-custom:focus {
            border-color: #1976d2;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(25, 118, 210, 0.12);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .password-toggle:hover {
            color: #0d47a1;
        }

        .login-button {
            width: 100%;
            height: 55px;
            border: none;
            border-radius: 12px;
            margin-top: 8px;
            background: linear-gradient(135deg, #0d47a1, #1976d2);
            color: white;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(13, 71, 161, 0.23);
            transition: all 0.25s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(13, 71, 161, 0.30);
            background: linear-gradient(135deg, #08377e, #1565c0);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .alert-custom {
            padding: 12px 14px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 13px;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .back-link {
            display: block;
            text-align: center;
            color: #64748b;
            font-size: 13px;
            text-decoration: none;
            margin-top: 24px;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #0d47a1;
        }

        .login-footer {
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #edf0f4;
        }

        @media (max-width: 480px) {
            .login-page {
                padding: 20px 14px;
            }

            .login-card {
                padding: 34px 24px 28px;
                border-radius: 20px;
            }

            .login-title {
                font-size: 25px;
            }
        }

        @media (max-height: 650px) {
            .login-page {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    <div class="background-image"></div>
    <div class="background-overlay"></div>

    <div class="decoration decoration-one"></div>
    <div class="decoration decoration-two"></div>

    <div class="login-card">

        <!-- LOGO SEKOLAH -->
        <div class="brand-icon">
            <img
                src="{{ asset('images/logo sekolah.jpg') }}"
                alt="Logo SMP Negeri 3 Teluknaga"
            >
        </div>

        <div class="school-name">
            SMP Negeri 3 Teluknaga
        </div>

        <h1 class="login-title">Selamat Datang</h1>

        <p class="login-subtitle">
            Silakan masuk untuk mengelola administrasi sekolah
        </p>

        @if (session('success'))
            <div class="alert-custom alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert-custom alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-custom alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST">
            @csrf

            <div>
                <label for="email" class="form-label">
                    Email Administrator
                </label>

                <div class="input-wrapper">
                    <span class="input-icon">✉</span>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control-custom"
                        placeholder="Masukkan email admin"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                    >
                </div>
            </div>

            <div>
                <label for="password" class="form-label">
                    Password
                </label>

                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control-custom"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                    >
                        LIHAT
                    </button>
                </div>
            </div>

            <button type="submit" class="login-button">
                Masuk ke Dashboard &nbsp; →
            </button>

        </form>

        <a href="{{ route('beranda') }}" class="back-link">
            ← Kembali ke halaman utama
        </a>

        <div class="login-footer">
            SIMPEL — Sistem Informasi dan Pelayanan Sekolah
            <br>
            © {{ date('Y') }} SMP Negeri 3 Teluknaga
        </div>

    </div>
</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const button = document.querySelector('.password-toggle');

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'SEMBUNYIKAN';
        } else {
            password.type = 'password';
            button.textContent = 'LIHAT';
        }
    }
</script>

</body>
</html>
