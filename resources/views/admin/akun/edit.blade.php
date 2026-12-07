<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Akun Admin | SIMPEL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #0d47a1;
            --secondary: #1976d2;
            --background: #f4f7fb;
            --text: #263238;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 260px;
            background: linear-gradient(180deg, #0d47a1, #082f6b);
            color: white;
            padding: 25px 18px;
            z-index: 1000;
            transition: .3s;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 28px;
            border-bottom: 1px solid rgba(255,255,255,.17);
        }

        .brand img { width: 48px; height: 48px; object-fit: contain; }
        .brand h4 { margin: 0; font-size: 19px; font-weight: 800; letter-spacing: 1px; }
        .brand small { color: #c8ddff; font-size: 11px; }

        .menu-title {
            margin: 28px 10px 12px;
            color: #a9c9f5;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            color: #e4efff;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .menu-link:hover, .menu-link.active {
            background: rgba(255,255,255,.16);
            color: white;
        }

        .menu-link.active { border-left: 3px solid white; font-weight: 700; }
        .menu-icon { width: 22px; text-align: center; font-size: 17px; }

        .sidebar-bottom {
            margin-top: 35px;
            padding: 15px 10px;
            border-top: 1px solid rgba(255,255,255,.17);
            color: #c8ddff;
            font-size: 11px;
            line-height: 1.7;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: rgba(255,255,255,.10);
            color: white;
            padding: 12px;
            border-radius: 10px;
            text-align: left;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-button:hover { background: rgba(255,255,255,.2); }

        .main-content { margin-left: 260px; min-height: 100vh; }

        .topbar {
            min-height: 76px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 32px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }

        .topbar h5 { margin: 0; font-size: 17px; font-weight: 750; }
        .topbar small { color: #8793a4; font-size: 12px; }

        .admin-profile { display: flex; align-items: center; gap: 11px; }

        .admin-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #e7f0ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .admin-info strong { display: block; font-size: 13px; }
        .admin-info small { font-size: 11px; }

        .content { padding: 32px; }

        .page-heading { margin-bottom: 23px; }
        .page-heading h3 { font-size: 22px; font-weight: 800; margin: 0 0 5px; }
        .page-heading p { margin: 0; color: #8290a3; font-size: 13px; }

        .form-card {
            background: white;
            border: 1px solid #edf1f6;
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,.035);
            max-width: 850px;
        }

        .form-card-header {
            padding: 22px 25px;
            border-bottom: 1px solid #edf1f6;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .form-icon {
            width: 48px;
            height: 48px;
            background: #fff4df;
            color: #c17a08;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .form-card-header h5 { margin: 0 0 4px; font-size: 15px; font-weight: 800; }
        .form-card-header p { margin: 0; color: #8290a3; font-size: 12px; }

        .form-body { padding: 26px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #334155;
        }

        .required { color: #dc3545; }

        .form-control-custom {
            display: block;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dfe6ef;
            border-radius: 10px;
            font-size: 13px;
            color: #263238;
            background: white;
            outline: none;
            transition: .2s;
        }

        .form-control-custom:focus {
            border-color: #1976d2;
            box-shadow: 0 0 0 3px rgba(25,118,210,.10);
        }

        .form-control-custom.is-invalid { border-color: #dc3545; }

        .form-text {
            display: block;
            margin-top: 7px;
            font-size: 11px;
            color: #8290a3;
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 11px;
            margin-top: 6px;
        }

        .password-wrapper { position: relative; }
        .password-wrapper .form-control-custom { padding-right: 48px; }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #8290a3;
            cursor: pointer;
            font-size: 17px;
        }

        .account-info {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #f8faff;
            border: 1px solid #e6edf7;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 25px;
        }

        .account-avatar {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: #e7f0ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            font-weight: 800;
        }

        .account-info strong { display: block; font-size: 13px; }
        .account-info small { color: #8290a3; font-size: 11px; }

        .info-box {
            background: #f0f6ff;
            border: 1px solid #dbeafe;
            border-radius: 11px;
            padding: 14px 16px;
            color: #315b91;
            font-size: 12px;
            line-height: 1.7;
            margin-top: 22px;
        }

        .form-actions {
            padding: 19px 26px;
            border-top: 1px solid #edf1f6;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-secondary-custom, .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-secondary-custom {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .btn-secondary-custom:hover { background: #e2e8f0; color: #334155; }

        .btn-primary-custom {
            background: linear-gradient(120deg, #0d47a1, #1976d2);
            color: white;
            border: none;
        }

        .btn-primary-custom:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(13,71,161,.2);
        }

        .footer {
            padding: 25px 0 5px;
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
        }

        .mobile-toggle {
            display: none;
            border: none;
            background: transparent;
            color: var(--primary);
            font-size: 24px;
        }

        .overlay { display: none; }

        @media(max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .mobile-toggle { display: block; }
            .overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 999;
            }
        }

        @media(max-width: 576px) {
            .topbar { padding: 12px 17px; }
            .content { padding: 20px 15px; }
            .admin-info { display: none; }
            .page-heading h3 { font-size: 19px; }
            .form-body { padding: 20px; }
            .form-actions { padding: 17px 20px; }
            .form-actions a, .form-actions button { flex: 1; }
        }
    </style>
</head>

<body>

@php
    $adminName = session('admin_name', 'Administrator');
@endphp

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo sekolah.jpg') }}" alt="Logo Sekolah">
        <div>
            <h4>SIMPEL</h4>
            <small>SMP Negeri 3 Teluknaga</small>
        </div>
    </div>

    <div class="menu-title">MENU UTAMA</div>
    <a href="{{ route('admin.dashboard') }}" class="menu-link">
        <span class="menu-icon">▦</span> Dashboard
    </a>

    <div class="menu-title">MANAJEMEN KONTEN</div>
    <a href="{{ route('admin.berita.index') }}" class="menu-link">
        <span class="menu-icon">▤</span> Artikel / Berita
    </a>
    <a href="{{ route('admin.profil.index') }}" class="menu-link">
        <span class="menu-icon">▧</span> Profil Sekolah
    </a>
    <a href="{{ route('admin.layanan.index') }}" class="menu-link">
        <span class="menu-icon">▣</span> Layanan Administrasi
    </a>
    <a href="{{ route('admin.galeri.index') }}" class="menu-link">
        <span class="menu-icon">▨</span> Galeri Sekolah
    </a>

    <div class="menu-title">PENGATURAN</div>
    <a href="{{ route('admin.akun.index') }}" class="menu-link active">
        <span class="menu-icon">♙</span> Kelola Akun Admin
    </a>

    <div class="sidebar-bottom">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                ↪ &nbsp; Keluar dari Admin
            </button>
        </form>
        <div class="mt-3">
            SIMPEL v1.0<br>
            Sistem Informasi dan Pelayanan Sekolah
        </div>
    </div>
</aside>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<main class="main-content">

    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="mobile-toggle" onclick="toggleSidebar()">☰</button>
            <div>
                <h5>Edit Akun Administrator</h5>
                <small>Pengaturan akun pengguna sistem</small>
            </div>
        </div>

        <div class="admin-profile">
            <div class="admin-avatar">
                {{ strtoupper(substr($adminName, 0, 1)) }}
            </div>
            <div class="admin-info">
                <strong>{{ $adminName }}</strong>
                <small>Administrator</small>
            </div>
        </div>
    </header>

    <section class="content">

        <div class="page-heading">
            <h3>Edit Akun Admin</h3>
            <p>Perbarui informasi akun administrator yang terdaftar di SIMPEL.</p>
        </div>

        <form action="{{ route('admin.akun.update', $akun->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-card">

                <div class="form-card-header">
                    <div class="form-icon">✎</div>
                    <div>
                        <h5>Informasi Akun Administrator</h5>
                        <p>Perbarui nama, email, atau password administrator.</p>
                    </div>
                </div>

                <div class="form-body">

                    <div class="account-info">
                        <div class="account-avatar">
                            {{ strtoupper(substr($akun->name, 0, 1)) }}
                        </div>
                        <div>
                            <strong>{{ $akun->name }}</strong>
                            <small>Administrator SIMPEL</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="name">
                            Nama Lengkap <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control-custom @error('name') is-invalid @enderror"
                            value="{{ old('name', $akun->name) }}"
                            placeholder="Masukkan nama administrator"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="email">
                            Alamat Email <span class="required">*</span>
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control-custom @error('email') is-invalid @enderror"
                            value="{{ old('email', $akun->email) }}"
                            placeholder="contoh@email.com"
                            required
                        >

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="password">
                            Password Baru
                        </label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control-custom @error('password') is-invalid @enderror"
                                placeholder="Kosongkan jika tidak ingin mengubah password"
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword('password', this)"
                            >◉</button>
                        </div>

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="form-text">
                            Isi hanya jika ingin mengganti password. Minimal 8 karakter.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="password_confirmation">
                            Konfirmasi Password Baru
                        </label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control-custom"
                                placeholder="Ulangi password baru"
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword('password_confirmation', this)"
                            >◉</button>
                        </div>
                    </div>

                    <div class="info-box">
                        <strong>ⓘ Informasi perubahan akun</strong><br>
                        Jika password baru dikosongkan, password lama tetap digunakan.
                        Pastikan alamat email yang digunakan belum terdaftar pada akun lain.
                    </div>

                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.akun.index') }}" class="btn-secondary-custom">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn-primary-custom">
                        ✓ Simpan Perubahan
                    </button>
                </div>

            </div>
        </form>

        <div class="footer">
            © {{ date('Y') }} SIMPEL - SMP Negeri 3 Teluknaga.
            Seluruh hak cipta dilindungi.
        </div>

    </section>
</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('overlay').classList.toggle('show');
    }

    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = '◎';
        } else {
            input.type = 'password';
            button.textContent = '◉';
        }
    }
</script>

</body>
</html>
