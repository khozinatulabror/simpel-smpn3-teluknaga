@extends('layouts.app')

@section('title', 'Edit Berita Sekolah')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold" style="color:#0D47A1;">Edit Berita Sekolah</h2>
        <p class="text-muted mb-0">Perbarui informasi berita sekolah.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Formulir Edit Berita</h5>
        </div>

        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.berita.update', $beritum->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold">Judul Berita</label>
                        <input type="text"
                               name="judul"
                               class="form-control"
                               value="{{ old('judul', $beritum->judul) }}"
                               required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">Pilih kategori</option>
                            @foreach(['Kegiatan Sekolah', 'Prestasi', 'Pengumuman', 'Akademik', 'Ekstrakurikuler', 'Informasi'] as $kategori)
                                <option value="{{ $kategori }}"
                                    {{ old('kategori', $beritum->kategori) == $kategori ? 'selected' : '' }}>
                                    {{ $kategori }}
                                </option>
                            @endforeach

                            @if(!in_array($beritum->kategori, ['Kegiatan Sekolah', 'Prestasi', 'Pengumuman', 'Akademik', 'Ekstrakurikuler', 'Informasi']))
                                <option value="{{ $beritum->kategori }}" selected>
                                    {{ $beritum->kategori }}
                                </option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ringkasan Berita</label>
                    <textarea name="ringkasan"
                              class="form-control"
                              rows="3"
                              required>{{ old('ringkasan', $beritum->ringkasan) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Isi Berita</label>
                    <textarea name="isi"
                              class="form-control"
                              rows="9"
                              required>{{ old('isi', $beritum->isi) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Penulis</label>
                        <input type="text"
                               name="penulis"
                               class="form-control"
                               value="{{ old('penulis', $beritum->penulis) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Publikasi</label>
                        <input type="date"
                               name="tanggal_publikasi"
                               class="form-control"
                               value="{{ old('tanggal_publikasi', $beritum->tanggal_publikasi?->format('Y-m-d')) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Saat Ini</label>

                    @if($beritum->gambar)
                        <div class="mb-2">
                            <img src="{{ asset($beritum->gambar) }}"
                                 alt="{{ $beritum->judul }}"
                                 class="rounded"
                                 style="width:180px;height:120px;object-fit:cover;">
                        </div>
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif

                    <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Berita</label>
                    <select name="status" class="form-select" required>
                        <option value="draft"
                            {{ old('status', $beritum->status) == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="terbit"
                            {{ old('status', $beritum->status) == 'terbit' ? 'selected' : '' }}>
                            Terbit
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.berita.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
