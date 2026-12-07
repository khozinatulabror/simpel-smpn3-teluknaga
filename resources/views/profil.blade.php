@extends('layouts.app')

@section('title', 'Profil Sekolah - SIMPEL')

@section('content')

@php
    // Mengambil profil terbaru yang tersimpan
    $profil = \App\Models\ProfilSekolah::latest()->first();
@endphp

{{-- HEADER HALAMAN --}}
<section class="py-5 text-white"
         style="background: linear-gradient(135deg, #0d47a1, #1976d2);">
    <div class="container">

        <span class="badge bg-light text-primary mb-3">
            PROFIL SEKOLAH
        </span>

        <h1 class="fw-bold">
            {{ $profil->nama_sekolah ?? 'SMP Negeri 3 Teluknaga' }}
        </h1>

        <p class="lead mb-0">
            Mengenal identitas, sejarah, visi, misi, dan informasi sekolah.
        </p>

    </div>
</section>


{{-- IDENTITAS DAN SEJARAH SEKOLAH --}}
<section class="container py-5">
    <div class="row align-items-center g-5">

        <div class="col-lg-6">

            <img
                src="{{ $profil && $profil->foto ? asset($profil->foto) : asset('images/sekolah.png') }}"
                alt="Foto {{ $profil->nama_sekolah ?? 'SMP Negeri 3 Teluknaga' }}"
                class="img-fluid rounded-4 shadow"
                style="width: 100%; height: 350px; object-fit: cover;"
                onerror="this.onerror=null; this.src='{{ asset('images/sekolah.png') }}';"
            >

        </div>

        <div class="col-lg-6">

            <h2 class="fw-bold text-primary mb-3">
                Tentang Sekolah
            </h2>

            @if($profil && $profil->sejarah)
                <p style="text-align: justify; white-space: pre-line;">
                    {{ $profil->sejarah }}
                </p>
            @else
                <p>
                    {{ $profil->nama_sekolah ?? 'SMP Negeri 3 Teluknaga' }}
                    merupakan satuan pendidikan tingkat sekolah menengah pertama.
                    Informasi sejarah sekolah akan ditampilkan setelah Admin
                    melengkapi data profil.
                </p>
            @endif

            <p>
                Melalui SIMPEL (Sistem Informasi dan Pelayanan Sekolah),
                informasi mengenai identitas sekolah dan layanan administrasi
                dapat diakses melalui satu website.
            </p>

        </div>

    </div>
</section>


{{-- IDENTITAS SEKOLAH --}}
<section class="bg-white py-5">
    <div class="container">

        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary">
                Identitas Sekolah
            </h2>

            <p class="text-secondary">
                Informasi umum SMP Negeri 3 Teluknaga.
            </p>
        </div>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <small class="text-secondary">Nama Sekolah</small>
                    <h6 class="fw-bold mb-0">
                        {{ $profil->nama_sekolah ?? 'SMP Negeri 3 Teluknaga' }}
                    </h6>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <small class="text-secondary">NPSN</small>
                    <h6 class="fw-bold mb-0">
                        {{ $profil->npsn ?? '-' }}
                    </h6>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <small class="text-secondary">Status Sekolah</small>
                    <h6 class="fw-bold mb-0">
                        {{ $profil->status_sekolah ?? 'Negeri' }}
                    </h6>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <small class="text-secondary">Jenjang Pendidikan</small>
                    <h6 class="fw-bold mb-0">
                        {{ $profil->jenjang ?? 'SMP' }}
                    </h6>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <small class="text-secondary">Alamat Sekolah</small>
                    <h6 class="fw-bold mb-0">
                        {{ $profil->alamat ?? '-' }}
                    </h6>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <small class="text-secondary">Nomor Telepon</small>
                    <h6 class="fw-bold mb-0">
                        {{ $profil->telepon ?? '-' }}
                    </h6>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm p-3">
                    <small class="text-secondary">Email Sekolah</small>
                    <h6 class="fw-bold mb-0">
                        {{ $profil->email ?? '-' }}
                    </h6>
                </div>
            </div>

        </div>

    </div>
</section>


{{-- VISI DAN MISI --}}
@if($profil && ($profil->visi || $profil->misi))
<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">
                Visi dan Misi Sekolah
            </h2>

            <p class="text-secondary">
                Arah dan tujuan pendidikan sekolah.
            </p>
        </div>

        <div class="row g-4">

            @if($profil->visi)
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <h4 class="fw-bold text-primary mb-3">
                        <i class="bi bi-eye me-2"></i>
                        Visi
                    </h4>

                    <p class="mb-0" style="white-space: pre-line; text-align: justify;">
                        {{ $profil->visi }}
                    </p>
                </div>
            </div>
            @endif

            @if($profil->misi)
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <h4 class="fw-bold text-primary mb-3">
                        <i class="bi bi-bullseye me-2"></i>
                        Misi
                    </h4>

                    <p class="mb-0" style="white-space: pre-line; text-align: justify;">
                        {{ $profil->misi }}
                    </p>
                </div>
            </div>
            @endif

        </div>

    </div>
</section>
@endif


{{-- INFORMASI PELAYANAN --}}
<section class="bg-white py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">
                Informasi Pelayanan
            </h2>

            <p class="text-secondary">
                SIMPEL membantu pengunjung memahami layanan administrasi
                sebelum datang ke sekolah.
            </p>
        </div>

        <div class="row g-4">

            {{-- ADMINISTRASI PESERTA DIDIK --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">

                    <div class="fs-1 text-primary mb-3">
                        <i class="bi bi-person-vcard"></i>
                    </div>

                    <h5 class="fw-bold">
                        Administrasi Peserta Didik
                    </h5>

                    <p class="text-secondary mb-0">
                        Informasi pengurusan dokumen yang berkaitan
                        dengan peserta didik.
                    </p>

                </div>
            </div>

            {{-- PENGELOLAAN DOKUMEN --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">

                    <div class="fs-1 text-primary mb-3">
                        <i class="bi bi-folder2-open"></i>
                    </div>

                    <h5 class="fw-bold">
                        Pengelolaan Dokumen
                    </h5>

                    <p class="text-secondary mb-0">
                        Informasi layanan surat dan pengelolaan
                        dokumen administrasi sekolah.
                    </p>

                </div>
            </div>

            {{-- INFORMASI SEKOLAH --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">

                    <div class="fs-1 text-primary mb-3">
                        <i class="bi bi-info-circle"></i>
                    </div>

                    <h5 class="fw-bold">
                        Informasi Sekolah
                    </h5>

                    <p class="text-secondary mb-0">
                        Informasi mengenai jenis layanan dan prosedur
                        yang dapat dikonfirmasi kepada petugas sekolah.
                    </p>

                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <a href="{{ route('layanan.index') }}"
               class="btn btn-primary btn-lg">
                <i class="bi bi-grid me-2"></i>
                Lihat Layanan Administrasi
            </a>
        </div>

    </div>
</section>

@endsection
