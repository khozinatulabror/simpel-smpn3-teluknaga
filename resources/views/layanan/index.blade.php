@extends('layouts.app')

@section('title', 'Layanan Administrasi')

@section('content')
<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">
            Layanan Administrasi Sekolah
        </h1>
        <p class="text-secondary">
            Informasi layanan administrasi SMP Negeri 3 Teluknaga.
        </p>
    </div>

    <div class="row g-4">
        @forelse ($layanan as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card kartu-layanan h-100 shadow-sm">

                    <img
                        src="{{ asset($item->gambar) }}"
                        class="gambar-layanan"
                        alt="{{ $item->nama_layanan }}"
                    >

                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-primary align-self-start mb-3">
                            {{ $item->kategori }}
                        </span>

                        <h5 class="card-title fw-bold">
                            {{ $item->nama_layanan }}
                        </h5>

                        <p class="card-text text-secondary">
                            {{ \Illuminate\Support\Str::limit($item->deskripsi, 110) }}
                        </p>

                        <a
                            href="{{ route('layanan.show', $item->slug) }}"
                            class="btn btn-primary mt-auto"
                        >
                            Lihat Detail
                        </a>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada data layanan administrasi.
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $layanan->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection
