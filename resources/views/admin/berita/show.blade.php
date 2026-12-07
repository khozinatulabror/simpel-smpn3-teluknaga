@extends('layouts.app')

@section('title', $berita->judul . ' - SIMPEL SMP Negeri 3 Teluknaga')

@section('content')

<section class="container py-5">

    <div class="mb-4">
        <a href="{{ route('beranda') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

    <article class="card border-0 shadow-sm rounded-4 overflow-hidden">

        @if ($berita->gambar)
            <img
                src="{{ asset($berita->gambar) }}"
                alt="{{ $berita->judul }}"
                class="w-100"
                style="max-height: 480px; object-fit: cover;"
            >
        @endif

        <div class="card-body p-4 p-md-5">

            <span class="badge bg-primary mb-3">
                {{ $berita->kategori }}
            </span>

            <h1 class="fw-bold mb-3">
                {{ $berita->judul }}
            </h1>

            <div class="text-secondary small mb-4">
                <span class="me-3">
                    <i class="bi bi-person"></i>
                    {{ $berita->penulis }}
                </span>

                <span>
                    <i class="bi bi-calendar3"></i>
                    {{ $berita->tanggal_publikasi
                        ? \Carbon\Carbon::parse($berita->tanggal_publikasi)->translatedFormat('d F Y')
                        : $berita->created_at->translatedFormat('d F Y') }}
                </span>
            </div>

            <div class="p-3 bg-light rounded-3 mb-4">
                <p class="fw-semibold mb-0">
                    {{ $berita->ringkasan }}
                </p>
            </div>

            <div class="isi-berita"
                 style="font-size: 1.05rem; line-height: 1.9; color: #263238;">
                {!! nl2br(e($berita->isi)) !!}
            </div>

            <hr class="my-5">

            <a href="{{ route('beranda') }}"
               class="btn btn-primary">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Beranda
            </a>

        </div>
    </article>

</section>

@endsection
