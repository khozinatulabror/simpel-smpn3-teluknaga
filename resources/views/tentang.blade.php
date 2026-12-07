@extends('layouts.app')

@section('title', 'Tentang SIMPEL')

@section('content')

{{-- Header --}}
<section class="py-5 text-white"
         style="background: linear-gradient(135deg, #0d47a1, #1976d2);">
    <div class="container">
        <span class="badge bg-light text-primary mb-3">
            TENTANG APLIKASI
        </span>

        <h1 class="fw-bold">Tentang SIMPEL</h1>

        <p class="lead mb-0">
            Sistem Informasi dan Pelayanan Sekolah
        </p>
    </div>
</section>

{{-- Penjelasan Aplikasi --}}
<section class="container py-5">
    <div class="row align-items-center g-5">

        <div class="col-lg-7">
            <h2 class="fw-bold text-primary mb-3">
                Apa Itu SIMPEL?
            </h2>

            <p>
                SIMPEL merupakan singkatan dari Sistem Informasi dan
                Pelayanan Sekolah. Website ini dirancang untuk menyajikan
                informasi layanan administrasi SMP Negeri 3 Teluknaga
                secara terstruktur dan mudah dipahami.
            </p>

            <p>
                Pengunjung dapat melihat daftar layanan, membaca
                persyaratan, memahami prosedur pelayanan, serta
                mengetahui informasi waktu pengerjaan yang tercantum
                pada setiap layanan.
            </p>

            <p>
                Website ini berfokus pada penyampaian informasi.
                Pengunjung tetap perlu menghubungi petugas sekolah
                untuk memastikan persyaratan dan pelaksanaan layanan.
            </p>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-3">
                    <div class="display-3 text-primary">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <h3 class="fw-bold text-primary">SIMPEL</h3>

                    <p class="text-secondary mb-0">
                        SMP Negeri 3 Teluknaga
                    </p>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-start gap-3 py-2">
                    <span class="text-secondary">Jenis aplikasi</span>
                    <span class="fw-semibold text-end">Website informasi</span>
                </div>

                <div class="d-flex justify-content-between align-items-start gap-3 py-2">
                    <span class="text-secondary">Fokus</span>
                    <span class="fw-semibold text-end">Administrasi sekolah</span>
                </div>

                <div class="d-flex justify-content-between align-items-start gap-3 py-2">
                    <span class="text-secondary">Akses</span>
                    <span class="fw-semibold text-end">Informasi layanan</span>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- Fitur Aplikasi --}}
<section class="bg-white py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Fitur Website</h2>

            <p class="text-secondary">
                Fitur utama yang tersedia pada SIMPEL.
            </p>
        </div>

        <div class="row g-4">

            {{-- Daftar Layanan --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="fs-1 text-primary mb-3">
                        <i class="bi bi-journals"></i>
                    </div>

                    <h5 class="fw-bold">Daftar Layanan</h5>

                    <p class="text-secondary mb-0">
                        Menampilkan berbagai jenis layanan administrasi
                        sekolah beserta informasinya.
                    </p>
                </div>
            </div>

            {{-- Detail Pelayanan --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="fs-1 text-primary mb-3">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <h5 class="fw-bold">Detail Pelayanan</h5>

                    <p class="text-secondary mb-0">
                        Menyediakan informasi deskripsi, persyaratan,
                        dan prosedur untuk setiap layanan.
                    </p>
                </div>
            </div>

            {{-- Tampilan Responsif --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="fs-1 text-primary mb-3">
                        <i class="bi bi-phone"></i>
                    </div>

                    <h5 class="fw-bold">Tampilan Responsif</h5>

                    <p class="text-secondary mb-0">
                        Menggunakan Bootstrap agar tampilan dapat
                        menyesuaikan ukuran layar perangkat.
                    </p>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <a href="{{ route('layanan.index') }}"
               class="btn btn-primary btn-lg">
                <i class="bi bi-grid me-2"></i>
                Jelajahi Layanan
            </a>
        </div>

    </div>
</section>

@endsection
