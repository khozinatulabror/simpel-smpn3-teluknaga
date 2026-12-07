@extends('layouts.app')

@section('title', 'Beranda - SIMPEL SMP Negeri 3 Teluknaga')

@section('content')

{{-- HERO SECTION --}}
<section class="hero-sekolah">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-7">
                <span class="badge bg-light text-primary px-3 py-2 mb-3">
                    SISTEM INFORMASI DAN PELAYANAN SEKOLAH
                </span>

                <h1 class="display-5 fw-bold mb-4">
                    Pelayanan Administrasi Sekolah
                    Lebih Mudah dan Teratur
                </h1>

                <p class="lead mb-4">
                    Selamat datang di SIMPEL SMP Negeri 3 Teluknaga.
                    Temukan informasi layanan administrasi sekolah,
                    persyaratan, prosedur, dan waktu pelayanan dalam
                    satu halaman.
                </p>

                <a href="{{ route('layanan.index') }}"
                   class="btn btn-light btn-lg text-primary fw-bold me-2 mb-2">
                    Lihat Layanan
                </a>

                <a href="{{ route('profil') }}"
                   class="btn btn-outline-light btn-lg mb-2">
                    Profil Sekolah
                </a>
            </div>

            <div class="col-lg-5">
                <div class="bg-white rounded-4 shadow p-3">
                    <img
                        src="{{ asset('images/sekolah.png') }}"
                        alt="Gedung SMP Negeri 3 Teluknaga"
                        class="img-fluid rounded-3 w-100"
                        style="height: 300px; object-fit: cover;"
                        onerror="this.style.display='none'"
                    >

                    <div class="text-center text-dark py-3">
                        <h5 class="fw-bold mb-1">
                            SMP Negeri 3 Teluknaga
                        </h5>

                        <p class="text-secondary mb-0">
                            Sistem Informasi dan Pelayanan Sekolah
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- INFORMASI UTAMA --}}
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Layanan Administrasi Sekolah</h2>

        <p class="text-secondary">
            Informasi layanan untuk membantu kebutuhan administrasi
            peserta didik dan masyarakat.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <div class="fs-1 text-primary mb-3">
                    <i class="bi bi-file-earmark-text"></i>
                </div>

                <h5 class="fw-bold">Informasi Persyaratan</h5>

                <p class="text-secondary mb-0">
                    Ketahui dokumen yang diperlukan sebelum mengurus
                    layanan administrasi sekolah.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <div class="fs-1 text-primary mb-3">
                    <i class="bi bi-list-check"></i>
                </div>

                <h5 class="fw-bold">Prosedur Pelayanan</h5>

                <p class="text-secondary mb-0">
                    Pelajari tahapan pelayanan agar pengurusan
                    administrasi lebih tertib dan jelas.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <div class="fs-1 text-primary mb-3">
                    <i class="bi bi-clock-history"></i>
                </div>

                <h5 class="fw-bold">Waktu Pelayanan</h5>

                <p class="text-secondary mb-0">
                    Lihat informasi waktu pengerjaan dan jam pelayanan
                    yang tercantum pada setiap layanan.
                </p>
            </div>
        </div>

    </div>
</section>

{{-- DAFTAR LAYANAN TERBARU --}}
<section class="bg-white py-5">
    <div class="container">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Layanan Administrasi</h2>

                <p class="text-secondary mb-0">
                    Beberapa layanan yang tersedia di sekolah.
                </p>
            </div>

            <a href="{{ route('layanan.index') }}"
               class="btn btn-primary">
                Semua Layanan &rarr;
            </a>
        </div>

        <div class="row g-4">

            @forelse (
                \App\Models\LayananAdministrasi::where('aktif', true)
                    ->orderBy('nama_layanan')
                    ->limit(3)
                    ->get() as $item
            )

                <div class="col-md-4">
                    <div class="card kartu-layanan h-100 shadow-sm">

                        <img
                            src="{{ asset($item->gambar) }}"
                            alt="{{ $item->nama_layanan }}"
                            class="gambar-layanan"
                        >

                        <div class="card-body d-flex flex-column">

                            <span class="badge bg-primary align-self-start mb-3">
                                {{ $item->kategori }}
                            </span>

                            <h5 class="fw-bold">
                                {{ $item->nama_layanan }}
                            </h5>

                            <p class="text-secondary">
                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 100) }}
                            </p>

                            <a href="{{ route('layanan.show', $item->slug) }}"
                               class="btn btn-outline-primary mt-auto">
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-info">
                        Data layanan belum tersedia.
                    </div>
                </div>

            @endforelse

        </div>
    </div>
</section>

{{-- BERITA SEKOLAH TERBARU --}}
<section class="py-5" style="background-color: #f4f7fb;">
    <div class="container">

        <div class="mb-4">
            <h2 class="fw-bold">Berita Sekolah Terbaru</h2>

            <p class="text-secondary">
                Informasi kegiatan dan berita terbaru
                SMP Negeri 3 Teluknaga.
            </p>
        </div>

        @php
            $beritas = \App\Models\BeritaSekolah::where('status', 'terbit')
                ->where(function ($query) {
                    $query->whereNull('tanggal_publikasi')
                        ->orWhereDate('tanggal_publikasi', '<=', now()->toDateString());
                })
                ->orderByDesc('tanggal_publikasi')
                ->orderByDesc('created_at')
                ->limit(3)
                ->get();
        @endphp

        <div class="row g-4">

            @forelse ($beritas as $berita)

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">

                        @if ($berita->gambar)

                            <img
                                src="{{ asset($berita->gambar) }}"
                                alt="{{ $berita->judul }}"
                                class="w-100"
                                style="height: 220px; object-fit: cover;"
                            >

                        @else

                            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center"
                                 style="height: 220px;">
                                <i class="bi bi-newspaper fs-1 text-secondary"></i>
                            </div>

                        @endif

                        <div class="card-body d-flex flex-column p-4">

                            <div class="mb-3">
                                <span class="badge bg-primary">
                                    {{ $berita->kategori }}
                                </span>

                                <small class="text-secondary ms-2">
                                    {{ $berita->tanggal_publikasi
                                        ? $berita->tanggal_publikasi->translatedFormat('d F Y')
                                        : $berita->created_at->translatedFormat('d F Y') }}
                                </small>
                            </div>

                            <h5 class="fw-bold">
                                {{ $berita->judul }}
                            </h5>

                            <p class="text-secondary">
                                {{ \Illuminate\Support\Str::limit($berita->ringkasan, 120) }}
                            </p>

                            <a href="{{ route('berita.show', $berita->slug) }}"
                               class="btn btn-outline-primary mt-auto">
                                Baca Selengkapnya
                            </a>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-info text-center py-4">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada berita sekolah yang diterbitkan.
                    </div>
                </div>

            @endforelse

        </div>
    </div>
</section>

{{-- PENUTUP --}}
<section class="container py-5">
    <div class="rounded-4 p-4 p-md-5 text-center text-white"
         style="background: linear-gradient(135deg, #0d47a1, #1976d2);">

        <h2 class="fw-bold">Butuh Informasi Administrasi?</h2>

        <p class="mb-4">
            Jelajahi daftar layanan untuk mengetahui persyaratan,
            prosedur, dan informasi pelayanan yang tersedia.
        </p>

        <a href="{{ route('layanan.index') }}"
           class="btn btn-light btn-lg text-primary fw-bold">
            Jelajahi Semua Layanan
        </a>

    </div>
</section>

@endsection
