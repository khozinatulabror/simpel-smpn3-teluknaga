<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Admin | SIMPEL</title>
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

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .brand h4 {
            margin: 0;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 1px;
        }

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

        .menu-link.active {
            border-left: 3px solid white;
            font-weight: 700;
        }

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

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 23px;
        }

        .page-heading h3 {
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .page-heading p {
            margin: 0;
            color: #8290a3;
            font-size: 13px;
        }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            background: linear-gradient(120deg, #0d47a1, #1976d2);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            border: none;
            transition: .2s;
        }

        .btn-primary-custom:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(13,71,161,.2);
        }

        .summary-card {
            background: white;
            border: 1px solid #edf1f6;
            border-radius: 15px;
            padding: 20px 23px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,.025);
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: #e7f0ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .summary-card strong {
            display: block;
            font-size: 23px;
            font-weight: 800;
        }

        .summary-card small { color: #8290a3; font-size: 12px; }

        .table-card {
            background: white;
            border: 1px solid #edf1f6;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,.025);
        }

        .table-header {
            padding: 21px 23px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            border-bottom: 1px solid #edf1f6;
        }

        .table-header h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
        }

        .table-header small { color: #8290a3; font-size: 12px; }

        .search-input {
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 9px 12px;
            font-size: 12px;
            outline: none;
            width: 220px;
            max-width: 100%;
        }

        .search-input:focus { border-color: #1976d2; }

        .table-responsive { width: 100%; overflow-x: auto; }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            min-width: 650px;
        }

        .table th {
            background: #f8faff;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 800;
            padding: 15px 20px;
            white-space: nowrap;
        }

        .table td {
            padding: 16px 20px;
            border-top: 1px solid #f0f3f8;
            font-size: 13px;
            vertical-align: middle;
        }

        .table tbody tr:hover { background: #fbfdff; }

        .user-cell { display: flex; align-items: center; gap: 11px; }

        .user-avatar {
            width: 39px;
            height: 39px;
            border-radius: 11px;
            background: #eaf2ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            flex-shrink: 0;
        }

        .user-name { font-weight: 750; color: #263238; }
        .user-email { font-size: 11px; color: #8290a3; margin-top: 3px; }

        .role-badge {
            display: inline-block;
            padding: 5px 10px;
            background: #e7f0ff;
            color: #0d47a1;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .action-group { display: flex; gap: 7px; }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-edit { background: #fff4df; color: #c17a08; }
        .btn-delete { background: #ffebeb; color: #d33434; }
        .btn-action:hover { filter: brightness(.95); }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #8290a3;
        }

        .empty-state div { font-size: 35px; margin-bottom: 10px; }
        .empty-state strong { display: block; color: #334155; margin-bottom: 5px; }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success { background: #e7f8ef; color: #167447; }
        .alert-danger { background: #ffeded; color: #b42323; }

        .pagination-wrapper { padding: 18px 22px; }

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
            .search-input { width: 100%; }
            .table-header { align-items: stretch; }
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
                <h5>Kelola Akun Administrator</h5>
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
            <div>
                <h3>Kelola Akun Admin</h3>
                <p>Atur akun administrator yang memiliki akses ke panel SIMPEL.</p>
            </div>

            <a href="{{ route('admin.akun.create') }}" class="btn-primary-custom">
                <span>＋</span> Tambah Akun Admin
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                ⚠ {{ session('error') }}
            </div>
        @endif

        <div class="summary-card">
            <div class="summary-icon">♙</div>
            <div>
                <strong>{{ $akuns->total() }}</strong>
                <small>Total akun administrator terdaftar</small>
            </div>
        </div>

        <div class="table-card">

            <div class="table-header">
                <div>
                    <h5>Daftar Administrator</h5>
                    <small>Informasi akun yang terdaftar dalam sistem</small>
                </div>

                <input
                    type="search"
                    id="searchAdmin"
                    class="search-input"
                    placeholder="Cari nama atau email..."
                >
            </div>

            <div class="table-responsive">
                <table class="table" id="adminTable">
                    <thead>
                        <tr>
                            <th width="65">No.</th>
                            <th>Administrator</th>
                            <th>Hak Akses</th>
                            <th>Terdaftar</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($akuns as $index => $akun)
                            <tr>
                                <td>{{ $akuns->firstItem() + $index }}</td>

                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($akun->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="user-name">{{ $akun->name }}</div>
                                            <div class="user-email">{{ $akun->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="role-badge">Administrator</span>
                                </td>

                                <td>
                                    {{ $akun->created_at?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    <div class="action-group">
                                        <a
                                            href="{{ route('admin.akun.edit', $akun->id) }}"
                                            class="btn-action btn-edit"
                                            title="Edit akun"
                                        >✎</a>

                                        @if((string) $akun->id !== (string) session('admin_id'))
                                            <form
                                                action="{{ route('admin.akun.destroy', $akun->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus akun administrator ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn-action btn-delete"
                                                    title="Hapus akun"
                                                >✕</button>
                                            </form>
                                        @else
                                            <button
                                                type="button"
                                                class="btn-action btn-delete"
                                                disabled
                                                title="Akun yang sedang digunakan tidak dapat dihapus"
                                                style="opacity:.35;cursor:not-allowed"
                                            >✕</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div>♙</div>
                                        <strong>Belum Ada Akun Administrator</strong>
                                        <span>Silakan tambahkan akun administrator baru.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($akuns->hasPages())
                <div class="pagination-wrapper">
                    {{ $akuns->links() }}
                </div>
            @endif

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

    document.getElementById('searchAdmin').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#adminTable tbody tr');

        rows.forEach(function (row) {
            row.style.display = row.innerText.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });
</script>

</body>
</html>
