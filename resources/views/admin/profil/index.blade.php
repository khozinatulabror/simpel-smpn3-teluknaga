@extends('layouts.app')

@section('title', 'Kelola Profil Sekolah - SIMPEL')

@section('content')

<div class="container py-5">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #0D47A1;">
                Kelola Profil Sekolah
            </h2>
            <p class="text-muted mb-0">
                Kelola data identitas dan informasi SMP Negeri 3 Teluknaga.
            </p>
        </div>

        <a href="{{ route('admin.profil.create') }}"
           class="btn btn-primary px-4 py-2"
           style="background-color: #0D47A1; border-color: #0D47A1;">
            <i class="bi bi-plus-lg me-2"></i>
            Tambah Profil
        </a>
    </div>


    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- RINGKASAN DATA --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:55px;height:55px;background:#E8F0FE;color:#0D47A1;">
                        <i class="bi bi-building fs-3"></i>
                    </div>

                    <div>
                        <p class="text-muted mb-1 small">Total Profil Sekolah</p>
                        <h3 class="fw-bold mb-0" style="color:#0D47A1;">
                            {{ $profils->total() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:55px;height:55px;background:#E8F5E9;color:#2E7D32;">
                        <i class="bi bi-info-circle fs-3"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-1">Informasi Pengelolaan Profil</h6>
                        <p class="text-muted small mb-0">
                            Tambahkan, perbarui, atau hapus data profil sekolah
                            melalui halaman pengelolaan ini.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- TABEL DATA PROFIL --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Profil Sekolah</h5>
                    <p class="text-muted small mb-0">
                        Data identitas sekolah yang tersimpan di sistem.
                    </p>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#E8F0FE;color:#0D47A1;">
                    <i class="bi bi-database me-1"></i>
                    {{ $profils->total() }} Data
                </span>
            </div>
        </div>


        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead style="background:#F4F7FB;">
                    <tr>
                        <th class="ps-4 py-3">No.</th>
                        <th class="py-3">Foto</th>
                        <th class="py-3">Nama Sekolah</th>
                        <th class="py-3">NPSN</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Jenjang</th>
                        <th class="text-center py-3 pe-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($profils as $profil)

                        <tr>

                            <td class="ps-4">
                                {{ $profils->firstItem() + $loop->index }}
                            </td>

                            {{-- FOTO --}}
                            <td>
                                @if($profil->foto && file_exists(public_path($profil->foto)))
                                    <img src="{{ asset($profil->foto) }}"
                                         alt="Foto {{ $profil->nama_sekolah }}"
                                         class="rounded-3"
                                         style="width:65px;height:50px;object-fit:cover;">
                                @else
                                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                                         style="width:65px;height:50px;background:#F4F7FB;color:#0D47A1;">
                                        <i class="bi bi-image fs-4"></i>
                                    </div>
                                @endif
                            </td>

                            {{-- NAMA SEKOLAH --}}
                            <td>
                                <div class="fw-semibold text-dark">
                                    {{ $profil->nama_sekolah }}
                                </div>
                                <small class="text-muted">
                                    {{ $profil->email ?: 'Email belum diisi' }}
                                </small>
                            </td>

                            {{-- NPSN --}}
                            <td>
                                {{ $profil->npsn ?: '-' }}
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if($profil->status_sekolah)
                                    <span class="badge rounded-pill"
                                          style="background:#E8F5E9;color:#2E7D32;">
                                        {{ $profil->status_sekolah }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            {{-- JENJANG --}}
                            <td>
                                {{ $profil->jenjang ?: '-' }}
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center pe-4">

                                <div class="d-inline-flex gap-2">

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.profil.edit', $profil->id) }}"
                                       class="btn btn-sm btn-outline-primary rounded-2"
                                       title="Edit Profil">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- HAPUS --}}
                                    <form action="{{ route('admin.profil.destroy', $profil->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus profil {{ addslashes($profil->nama_sekolah) }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-2"
                                                title="Hapus Profil">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        {{-- DATA KOSONG --}}
                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <div class="mb-3">
                                    <i class="bi bi-building display-3"
                                       style="color:#B0BEC5;"></i>
                                </div>

                                <h5 class="fw-bold text-dark">
                                    Belum Ada Data Profil Sekolah
                                </h5>

                                <p class="text-muted mb-3">
                                    Silakan tambahkan data profil sekolah terlebih dahulu.
                                </p>

                                <a href="{{ route('admin.profil.create') }}"
                                   class="btn btn-primary px-4"
                                   style="background:#0D47A1;border-color:#0D47A1;">
                                    <i class="bi bi-plus-lg me-2"></i>
                                    Tambah Profil Sekolah
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($profils->hasPages())
            <div class="card-footer bg-white border-0 p-4">
                {{ $profils->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
