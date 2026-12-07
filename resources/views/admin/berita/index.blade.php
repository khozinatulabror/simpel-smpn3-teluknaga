@extends('layouts.app')

@section('title', 'Kelola Berita Sekolah')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color:#0D47A1;">
                Kelola Berita Sekolah
            </h2>
            <p class="text-muted mb-0">
                Kelola informasi dan berita kegiatan SMP Negeri 3 Teluknaga.
            </p>
        </div>

        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Berita
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Daftar Berita</h5>
            <span class="badge bg-primary">
                {{ $berita->total() }} Berita
            </span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Judul Berita</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($berita as $item)
                            <tr>
                                <td>
                                    {{ $berita->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if($item->gambar)
                                        <img
                                            src="{{ asset($item->gambar) }}"
                                            alt="{{ $item->judul }}"
                                            width="85"
                                            height="60"
                                            class="rounded"
                                            style="object-fit:cover;"
                                        >
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                             style="width:85px;height:60px;">
                                            <i class="bi bi-image text-secondary fs-3"></i>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->judul }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $item->slug }}
                                    </small>
                                </td>

                                <td>{{ $item->kategori }}</td>

                                <td>{{ $item->penulis }}</td>

                                <td>
                                    {{ $item->tanggal_publikasi
                                        ? $item->tanggal_publikasi->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    @if($item->status === 'terbit')
                                        <span class="badge bg-success">Terbit</span>
                                    @else
                                        <span class="badge bg-secondary">Draft</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.berita.edit', $item->id) }}"
                                           class="btn btn-warning btn-sm"
                                           title="Edit berita">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.berita.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Hapus berita">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    Belum ada berita sekolah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $berita->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
