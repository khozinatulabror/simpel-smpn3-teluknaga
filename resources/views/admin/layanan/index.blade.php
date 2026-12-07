@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Header Halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0D47A1;">
                Kelola Layanan Administrasi
            </h3>
            <p class="text-muted mb-0">
                Kelola informasi layanan administrasi SMP Negeri 3 Teluknaga.
            </p>
        </div>

        <a href="{{ route('admin.layanan.create') }}"
           class="btn btn-primary mt-3 mt-md-0">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Layanan
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabel Layanan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Daftar Layanan</h5>
                <span class="badge bg-primary">
                    {{ $layanans->total() }} Layanan
                </span>
            </div>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th width="100">Gambar</th>
                            <th>Nama Layanan</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th width="160" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($layanans as $index => $layanan)
                            <tr>
                                <td>
                                    {{ $layanans->firstItem() + $index }}
                                </td>

                                <td>
                                    <img
                                        src="{{ asset($layanan->gambar) }}"
                                        alt="{{ $layanan->nama_layanan }}"
                                        width="75"
                                        height="55"
                                        class="rounded"
                                        style="object-fit: cover;"
                                    >
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $layanan->nama_layanan }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $layanan->slug }}
                                    </small>
                                </td>

                                <td>
                                    {{ $layanan->kategori }}
                                </td>

                                <td>
                                    @if ($layanan->aktif)
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('admin.layanan.edit', $layanan->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form
                                            action="{{ route('admin.layanan.destroy', $layanan->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus layanan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data layanan administrasi.
                                    </div>

                                    <a href="{{ route('admin.layanan.create') }}"
                                       class="btn btn-primary btn-sm mt-3">
                                        Tambah Layanan Pertama
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $layanans->links() }}
            </div>

        </div>
    </div>

    {{-- Tombol Kembali --}}
    <div class="mt-4">
        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Dashboard
        </a>
    </div>

</div>
@endsection
