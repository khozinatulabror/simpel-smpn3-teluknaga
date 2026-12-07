<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SIMPEL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #0d47a1;
            --secondary: #1976d2;
            --background: #f4f7fb;
            --text: #263238;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 260px;
            background: linear-gradient(180deg, #0d47a1, #082f6b);
            color: white;
            padding: 25px 18px;
            z-index: 1000;
            transition: transform .3s ease;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 28px;
            border-bottom: 1px solid rgba(255,255,255,.17);
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            background: transparent;
            border-radius: 0;
            padding: 0;
            box-shadow: none;
        }

        .brand h4 {
            margin: 0;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #ffffff;
        }

        .brand small {
            color: #c8ddff;
            font-size: 11px;
        }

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

        .menu-link:hover,
        .menu-link.active {
            background: rgba(255,255,255,.16);
            color: white;
        }

        .menu-link.active {
            border-left: 3px solid #ffffff;
            font-weight: 700;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: 35px;
            padding: 15px 10px;
            border-top: 1px solid rgba(255,255,255,.17);
            color: #c8ddff;
            font-size: 11px;
            line-height: 1.7;
        }

        /* KONTEN UTAMA */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        /* HEADER */
        .topbar {
            min-height: 76px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 32px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }

        .topbar h5 {
            margin: 0;
            font-size: 17px;
            font-weight: 750;
        }

        .topbar small {
            color: #8793a4;
            font-size: 12px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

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
            font-size: 16px;
        }

        .admin-info strong {
            display: block;
            font-size: 13px;
        }

        .admin-info small {
            font-size: 11px;
        }

        .content {
            padding: 32px;
        }

        /* SAMBUTAN */
        .welcome-box {
            background: linear-gradient(120deg, #0d47a1, #1976d2);
            border-radius: 18px;
            padding: 27px 30px;
            color: white;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(13,71,161,.16);
        }

        .welcome-box::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 35px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -50px;
            top: -100px;
        }

        .welcome-box h3 {
            font-size: 23px;
            font-weight: 800;
            margin: 0 0 8px;
        }

        .welcome-box p {
            margin: 0;
            color: #dceaff;
            font-size: 13px;
        }

        /* JUDUL BAGIAN */
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .section-heading h5 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
        }

        .section-heading small {
            color: #8793a4;
        }

        /* KARTU STATISTIK */
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
            border: 1px solid #edf1f6;
            box-shadow: 0 4px 15px rgba(0,0,0,.025);
            transition: .25s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,.07);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .stat-icon {
            width: 47px;
            height: 47px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            font-size: 21px;
        }

        .icon-blue {
            background: #e7f0ff;
            color: #0d47a1;
        }

        .icon-green {
            background: #e5f8ef;
            color: #15945a;
        }

        .icon-orange {
            background: #fff2e3;
            color: #e58a19;
        }

        .icon-purple {
            background: #f0eaff;
            color: #8055d6;
        }

        .stat-number {
            font-size: 29px;
            font-weight: 800;
            color: #263238;
            margin-bottom: 3px;
        }

        .stat-label {
            color: #8290a3;
            font-size: 12px;
        }

        /* MENU PENGELOLAAN */
        .management-card {
            display: block;
            height: 100%;
            padding: 22px;
            background: white;
            border: 1px solid #edf1f6;
            border-radius: 15px;
            text-decoration: none;
            color: var(--text);
            transition: .25s;
        }

        .management-card:hover {
            transform: translateY(-4px);
            border-color: #b9d3f8;
            box-shadow: 0 10px 25px rgba(13,71,161,.08);
            color: var(--primary);
        }

        .management-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: #eaf2ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .management-card h6 {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .management-card p {
            font-size: 12px;
            color: #8290a3;
            margin: 0;
            line-height: 1.6;
        }

        .coming-soon {
            display: inline-block;
            font-size: 10px;
            color: #64748b;
            background: #f1f5f9;
            padding: 4px 8px;
            border-radius: 20px;
            margin-top: 12px;
        }

        /* LOGOUT */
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

        .logout-button:hover {
            background: rgba(255,255,255,.2);
        }

        /* RESPONSIVE */
        .mobile-toggle {
            display: none;
            border: none;
            background: transparent;
            color: var(--primary);
            font-size: 24px;
        }

        .overlay {
            display: none;
        }

        .footer {
            padding: 25px 0 5px;
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
        }

        @media(max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block;
            }

            .overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 999;
            }
        }

        @media(max-width: 576px) {
            .topbar {
                padding: 12px 17px;
            }

            .content {
                padding: 20px 15px;
            }

            .welcome-box {
                padding: 23px 20px;
            }

            .welcome-box h3 {
                font-size: 20px;
            }

            .admin-info {
                display: none;
            }
        }
    </style>
</head>

<body>

@php
    $adminName = session('admin_name', 'Administrator');
@endphp

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

    <div class="brand">
        <img
            src="{{ asset('images/logo sekolah.jpg') }}"
            alt="Logo SMP Negeri 3 Teluknaga"
        >

        <div>
            <h4>SIMPEL</h4>
            <small>SMP Negeri 3 Teluknaga</small>
        </div>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="{{ route('admin.dashboard') }}"
       class="menu-link active">
        <span class="menu-icon">▦</span>
        Dashboard
    </a>

    <div class="menu-title">MANAJEMEN KONTEN</div>

    <!-- MENU BERITA -->
    <a href="{{ route('admin.berita.index') }}" class="menu-link">
        <span class="menu-icon">▤</span>
        Artikel / Berita
    </a>

    <!-- MENU PROFIL SEKOLAH -->
    <a href="{{ route('admin.profil.index') }}" class="menu-link">
        <span class="menu-icon">▧</span>
        Profil Sekolah
    </a>

    <!-- MENU LAYANAN -->
    <a href="{{ route('admin.layanan.index') }}" class="menu-link">
        <span class="menu-icon">▣</span>
        Layanan Administrasi
    </a>

    <!-- MENU GALERI -->
    <a href="{{ route('admin.galeri.index') }}" class="menu-link">
        <span class="menu-icon">▨</span>
        Galeri Sekolah
    </a>

    <div class="menu-title">PENGATURAN</div>

    <a href="{{ route('admin.akun.index') }}" class="menu-link">
        <span class="menu-icon">⚙</span>
        Pengaturan Sistem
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

<!-- KONTEN UTAMA -->
<main class="main-content">

    <!-- HEADER -->
    <header class="topbar">

        <div class="d-flex align-items-center gap-3">

            <button class="mobile-toggle" onclick="toggleSidebar()">
                ☰
            </button>

            <div>
                <h5>Dashboard Admin</h5>
                <small>Panel pengelolaan website sekolah</small>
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

    <!-- ISI DASHBOARD -->
    <section class="content">

        <!-- SAMBUTAN -->
        <div class="welcome-box">

            <h3>
                Selamat Datang, {{ $adminName }}! 👋
            </h3>

            <p>
                Selamat bekerja. Kelola informasi dan administrasi
                SMP Negeri 3 Teluknaga melalui panel SIMPEL.
            </p>

        </div>

        <!-- STATISTIK -->
        <div class="section-heading">
            <div>
                <h5>Ringkasan Data</h5>
                <small>Informasi data website saat ini</small>
            </div>
        </div>

        <div class="row g-3 mb-4">

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon icon-blue">▣</div>
                    </div>

                    <div class="stat-number">
                        {{ $jumlahLayanan }}
                    </div>

                    <div class="stat-label">
                        Total Layanan Administrasi
                    </div>

                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon icon-green">♙</div>
                    </div>

                    <div class="stat-number">
                        {{ $jumlahAdmin }}
                    </div>

                    <div class="stat-label">
                        Total Administrator
                    </div>

                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon icon-orange">▤</div>
                    </div>

                    <div class="stat-number">
                        {{ $jumlahBerita }}
                    </div>

                    <div class="stat-label">
                        Artikel / Berita
                    </div>

                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon icon-purple">▧</div>
                    </div>

                    <div class="stat-number">
                        {{ $jumlahGaleri }}
                    </div>

                    <div class="stat-label">
                        Galeri Sekolah
                    </div>

                </div>
            </div>

        </div>

        <!-- MENU PENGELOLAAN -->
        <div class="section-heading">
            <div>
                <h5>Menu Pengelolaan</h5>
                <small>Pilih menu untuk mengelola konten website</small>
            </div>
        </div>

        <div class="row g-3">

            <!-- KARTU BERITA -->
            <div class="col-12 col-md-6 col-xl-3">
                <a href="{{ route('admin.berita.index') }}"
                   class="management-card">

                    <div class="management-icon">▤</div>

                    <h6>Artikel dan Berita</h6>

                    <p>
                        Tambah, ubah, hapus, dan kelola berita sekolah.
                    </p>

                    <span class="coming-soon">
                        Kelola Berita
                    </span>

                </a>
            </div>

            <!-- KARTU PROFIL -->
            <div class="col-12 col-md-6 col-xl-3">
                <a href="{{ route('admin.profil.index') }}"
                   class="management-card">

                    <div class="management-icon">▧</div>

                    <h6>Profil Sekolah</h6>

                    <p>
                        Kelola informasi, visi, misi, dan identitas sekolah.
                    </p>

                    <span class="coming-soon">
                        Kelola Profil
                    </span>

                </a>
            </div>

            <!-- KARTU LAYANAN -->
            <div class="col-12 col-md-6 col-xl-3">
                <a href="{{ route('admin.layanan.index') }}"
                   class="management-card">

                    <div class="management-icon">▣</div>

                    <h6>Kelola Layanan Administrasi</h6>

                    <p>
                        Tambah, ubah, hapus, dan kelola informasi layanan administrasi sekolah.
                    </p>

                    <span class="coming-soon">
                        Kelola Layanan
                    </span>

                </a>
            </div>

            <!-- KARTU GALERI -->
            <div class="col-12 col-md-6 col-xl-3">
                <a href="{{ route('admin.galeri.index') }}" class="management-card">

                    <div class="management-icon">▨</div>

                    <h6>Galeri Sekolah</h6>

                    <p>
                        Kelola dokumentasi kegiatan dan foto sekolah.
                    </p>

                    <span class="coming-soon">
                        Kelola Galeri
                    </span>

                </a>
            </div>

        </div>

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
</script>

</body>
</html>
