@extends('layouts.app')

@section('title', 'Kelola Galeri Sekolah')

@section('content')
<style>
    .galeri-page {
        padding: 28px 0 45px;
        color: #263238;
    }

    .galeri-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .galeri-header h2 {
        font-size: 27px;
        font-weight: 750;
        color: #0d47a1;
        margin-bottom: 6px;
    }

    .galeri-header p {
        color: #718096;
        margin: 0;
        font-size: 14px;
    }

    .galeri-header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-tambah-galeri,
    .btn-pdf-galeri {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 20px;
        border-radius: 11px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: .2s;
    }

    .btn-tambah-galeri {
        background: linear-gradient(135deg, #0d47a1, #1976d2);
        color: white;
        box-shadow: 0 5px 14px rgba(13, 71, 161, .18);
    }

    .btn-tambah-galeri:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(13, 71, 161, .25);
    }

    .btn-pdf-galeri {
        background: #fff;
        color: #d14343;
        border: 1px solid #f0caca;
        box-shadow: 0 4px 12px rgba(31, 55, 90, .04);
    }

    .btn-pdf-galeri:hover {
        background: #fff2f2;
        color: #b42323;
        transform: translateY(-2px);
    }

    .galeri-summary {
        background: white;
        border: 1px solid #e8edf5;
        border-radius: 15px;
        padding: 19px 22px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 4px 15px rgba(31, 55, 90, .04);
    }

    .galeri-summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        background: #e8f1ff;
        color: #0d47a1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .galeri-summary strong {
        display: block;
        font-size: 23px;
        color: #0d47a1;
        line-height: 1.2;
    }

    .galeri-summary span {
        font-size: 13px;
        color: #718096;
    }

    .galeri-card {
        height: 100%;
        background: white;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(31, 55, 90, .05);
        transition: .25s;
    }

    .galeri-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(31, 55, 90, .10);
    }

    .galeri-image {
        width: 100%;
        height: 210px;
        object-fit: cover;
        background: #edf2f7;
        display: block;
    }

    .galeri-card-body {
        padding: 18px;
    }

    .galeri-category {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #e8f1ff;
        color: #0d47a1;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .galeri-card h5 {
        font-size: 16px;
        font-weight: 700;
        color: #263238;
        margin-bottom: 8px;
    }

    .galeri-description {
        color: #718096;
        font-size: 13px;
        line-height: 1.6;
        min-height: 42px;
        margin-bottom: 12px;
    }

    .galeri-date {
        font-size: 12px;
        color: #8793a5;
        margin-bottom: 15px;
    }

    .galeri-status {
        font-size: 11px;
        font-weight: 700;
        border-radius: 20px;
        padding: 5px 10px;
    }

    .status-aktif {
        background: #e6f7ee;
        color: #16834b;
    }

    .status-nonaktif {
        background: #fff0e8;
        color: #c45a20;
    }

    .galeri-actions {
        display: flex;
        gap: 8px;
        border-top: 1px solid #edf0f5;
        padding-top: 14px;
    }

    .btn-galeri-edit,
    .btn-galeri-delete {
        flex: 1;
        border: none;
        border-radius: 8px;
        padding: 9px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-galeri-edit {
        background: #e8f1ff;
        color: #0d47a1;
    }

    .btn-galeri-delete {
        background: #fff0f0;
        color: #d14343;
    }

    .galeri-empty {
        background: white;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        padding: 55px 20px;
        text-align: center;
        color: #718096;
    }

    .galeri-empty-icon {
        font-size: 45px;
        margin-bottom: 12px;
    }

    @media (max-width: 576px) {
        .galeri-page {
            padding-top: 18px;
        }

        .galeri-header h2 {
            font-size: 23px;
        }

        .galeri-header-actions {
            width: 100%;
            flex-direction: column;
        }

        .btn-tambah-galeri,
        .btn-pdf-galeri {
            width: 100%;
        }

        .galeri-image {
            height: 190px;
        }
    }
</style>

<div class="container galeri-page">

    <!-- HEADER -->
    <div class="galeri-header">
        <div>
            <h2>Galeri Sekolah</h2>
            <p>Kelola dokumentasi foto kegiatan SMP Negeri 3 Teluknaga.</p>
        </div>

        <div class="galeri-header-actions">

            <!-- CETAK PDF -->
            <a href="{{ route('admin.laporan.galeri') }}"
               target="_blank"
               class="btn-pdf-galeri">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                Cetak Laporan PDF
            </a>

            <!-- TAMBAH FOTO -->
            <a href="{{ route('admin.galeri.create') }}"
               class="btn-tambah-galeri">
                <i class="bi bi-plus-circle"></i>
                Tambah Foto Galeri
            </a>

        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- RINGKASAN -->
    <div class="galeri-summary">
        <div class="galeri-summary-icon">▧</div>
        <div>
            <strong>{{ $galeris->total() }}</strong>
            <span>Total dokumentasi foto sekolah</span>
        </div>
    </div>

    @if($galeris->count() > 0)

        <div class="row g-4">
            @foreach($galeris as $galeri)
                <div class="col-md-6 col-lg-4">
                    <div class="galeri-card">

                        <img
                            src="{{ asset($galeri->foto) }}"
                            alt="{{ $galeri->judul }}"
                            class="galeri-image"
                        >

                        <div class="galeri-card-body">

                            <span class="galeri-category">
                                {{ $galeri->kategori }}
                            </span>

                            <h5>{{ $galeri->judul }}</h5>

                            <p class="galeri-description">
                                {{ \Illuminate\Support\Str::limit($galeri->deskripsi ?? 'Tidak ada deskripsi.', 90) }}
                            </p>

                            <div class="galeri-date">
                                Tanggal kegiatan:
                                {{ $galeri->tanggal_kegiatan ? $galeri->tanggal_kegiatan->format('d M Y') : 'Belum diisi' }}
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="galeri-status {{ $galeri->aktif ? 'status-aktif' : 'status-nonaktif' }}">
                                    {{ $galeri->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>

                            <div class="galeri-actions">
                                <a
                                    href="{{ route('admin.galeri.edit', $galeri->id) }}"
                                    class="btn-galeri-edit"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.galeri.destroy', $galeri->id) }}"
                                    method="POST"
                                    class="flex-fill"
                                    onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-galeri-delete w-100">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $galeris->links() }}
        </div>

    @else

        <div class="galeri-empty">
            <div class="galeri-empty-icon">▧</div>
            <h5 class="fw-bold text-dark">Belum Ada Foto Galeri</h5>
            <p class="mb-3">Mulai tambahkan dokumentasi kegiatan sekolah.</p>

            <a href="{{ route('admin.galeri.create') }}"
               class="btn-tambah-galeri d-inline-flex">
                Tambahkan Foto Pertama
            </a>
        </div>

    @endif

</div>
@endsection
