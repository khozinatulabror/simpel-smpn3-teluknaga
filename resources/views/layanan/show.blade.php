@extends('layouts.app')

@section('title', $layanan->nama_layanan . ' - SIMPEL')

@section('content')
<div class="container py-4 py-lg-5">

    {{-- Navigasi kembali --}}
    <div class="mb-4">
        <a href="{{ route('layanan.index') }}"
           class="btn btn-outline-primary rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali ke Daftar Layanan
        </a>
    </div>

    {{-- Header halaman --}}
    <div class="detail-header rounded-4 p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="badge rounded-pill text-bg-light text-primary px-3 py-2 mb-3">
                    {{ $layanan->kategori }}
                </span>

                <h1 class="fw-bold text-white mb-3">
                    {{ $layanan->nama_layanan }}
                </h1>

                <p class="text-white mb-0 detail-header-description">
                    Informasi lengkap pelayanan administrasi
                    SMP Negeri 3 Teluknaga.
                </p>
            </div>

            <div class="col-lg-4 text-lg-end">
                <div class="detail-header-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Gambar layanan --}}
        <div class="col-lg-5">
            <div class="card detail-card h-100">
                <div class="detail-image-wrapper">
                    <img
                        src="{{ asset($layanan->gambar) }}"
                        alt="{{ $layanan->nama_layanan }}"
                        class="detail-image"
                    >
                </div>

                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="detail-icon-small">
                            <i class="bi bi-building"></i>
                        </span>

                        <div>
                            <h5 class="fw-bold mb-1">
                                SMP Negeri 3 Teluknaga
                            </h5>
                            <p class="text-secondary small mb-0">
                                Layanan Administrasi Sekolah
                            </p>
                        </div>
                    </div>

                    <div class="detail-school-note">
                        Informasi layanan disediakan untuk membantu
                        masyarakat memahami proses pelayanan sekolah.
                    </div>
                </div>
            </div>
        </div>

        {{-- Informasi layanan --}}
        <div class="col-lg-7">
            <div class="card detail-card h-100">
                <div class="card-body p-4 p-lg-5">

                    <div class="detail-section">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="detail-number">01</span>
                            <h4 class="fw-bold mb-0">Deskripsi Layanan</h4>
                        </div>

                        <p class="text-secondary detail-text">
                            {{ $layanan->deskripsi }}
                        </p>
                    </div>

                    <hr class="detail-divider">

                    <div class="detail-section">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="detail-number">02</span>
                            <h4 class="fw-bold mb-0">Persyaratan</h4>
                        </div>

                        <p class="text-secondary detail-text"
                           style="white-space: pre-line;">{{ $layanan->persyaratan }}</p>
                    </div>

                    <hr class="detail-divider">

                    <div class="detail-section">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="detail-number">03</span>
                            <h4 class="fw-bold mb-0">Prosedur Pelayanan</h4>
                        </div>

                        <p class="text-secondary detail-text"
                           style="white-space: pre-line;">{{ $layanan->prosedur }}</p>
                    </div>

                    <hr class="detail-divider">

                    {{-- Waktu dan jam pelayanan --}}
                    <h4 class="fw-bold mb-3">Informasi Pelayanan</h4>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="detail-info-box h-100">
                                <span class="detail-info-icon">
                                    <i class="bi bi-clock"></i>
                                </span>

                                <div class="fw-bold mb-2">
                                    Waktu Pengerjaan
                                </div>

                                <p class="text-secondary mb-0">
                                    {{ $layanan->waktu_pengerjaan }}
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="detail-info-box h-100">
                                <span class="detail-info-icon">
                                    <i class="bi bi-calendar-check"></i>
                                </span>

                                <div class="fw-bold mb-2">
                                    Jam Pelayanan
                                </div>

                                <p class="text-secondary mb-0">
                                    {{ $layanan->jam_pelayanan }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Informasi tambahan --}}
                    <div class="detail-alert mt-4">
                        <i class="bi bi-info-circle-fill me-2"></i>

                        <div>
                            <strong>Informasi Penting</strong>
                            <p class="mb-0 mt-1">
                                Untuk memastikan persyaratan dan waktu
                                pelayanan, silakan konfirmasi kepada
                                petugas tata usaha sekolah.
                            </p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('layanan.index') }}"
                           class="btn btn-primary rounded-pill px-4 py-2">
                            <i class="bi bi-grid me-2"></i>
                            Lihat Layanan Lainnya
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
