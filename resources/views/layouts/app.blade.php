<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIMPEL - SMP Negeri 3 Teluknaga')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-sekolah shadow-sm">
        <div class="container">

            <a class="navbar-brand fw-bold d-flex align-items-center gap-2"
               href="{{ route('beranda') }}">
                <img src="{{ asset('images/logo sekolah.jpg') }}"
                     alt="Logo Sekolah"
                     width="42"
                     height="42"
                     style="object-fit: contain;"
                     onerror="this.style.display='none'">

                <span>SIMPEL
                    <small class="d-block fw-normal" style="font-size: 11px;">
                        SMP Negeri 3 Teluknaga
                    </small>
                </span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuUtama"
                    aria-controls="menuUtama"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <!-- Beranda -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}"
                           href="{{ route('beranda') }}">
                            Beranda
                        </a>
                    </li>

                    <!-- Profil Sekolah -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}"
                           href="{{ route('profil') }}">
                            Profil Sekolah
                        </a>
                    </li>

                    <!-- Layanan Administrasi -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}"
                           href="{{ route('layanan.index') }}">
                            Layanan Administrasi
                        </a>
                    </li>

                    <!-- Galeri Sekolah -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galeri.*') ? 'active' : '' }}"
                           href="{{ route('galeri.index') }}">
                            Galeri Sekolah
                        </a>
                    </li>

                    <!-- Tentang -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}"
                           href="{{ route('tentang') }}">
                            Tentang
                        </a>
                    </li>

                    <!-- Admin -->
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link {{ request()->routeIs('admin.login') ? 'active' : '' }}"
                           href="{{ route('admin.login') }}">
                            <i class="bi bi-person-lock me-1"></i>
                            Admin
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-sekolah mt-5">
        <div class="container text-center">

            <h5 class="fw-bold">SIMPEL</h5>

            <p class="mb-2">
                Sistem Informasi dan Pelayanan Sekolah
            </p>

            <p class="small mb-2">
                &copy; {{ date('Y') }} SMP Negeri 3 Teluknaga.
                Website informasi layanan administrasi sekolah.
            </p>

            <p class="small mb-0">
                Dibuat dengan <span class="text-danger">♥</span> oleh
                <span class="fw-bold">@khozinatulabror</span>
            </p>

        </div>
    </footer>

</body>
</html>
