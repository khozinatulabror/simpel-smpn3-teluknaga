@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color: #0D47A1;">
            Tambah Layanan Administrasi
        </h3>
        <p class="text-muted mb-0">
            Isi formulir berikut untuk menambahkan layanan baru.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.layanan.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Layanan</label>
                        <input type="text"
                               name="nama_layanan"
                               class="form-control @error('nama_layanan') is-invalid @enderror"
                               value="{{ old('nama_layanan') }}"
                               placeholder="Contoh: Surat Keterangan Aktif Siswa"
                               required>
                        @error('nama_layanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori</label>
                        <input type="text"
                               name="kategori"
                               class="form-control @error('kategori') is-invalid @enderror"
                               value="{{ old('kategori') }}"
                               placeholder="Contoh: Persuratan"
                               required>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi Layanan</label>
                        <textarea name="deskripsi"
                                  rows="3"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Jelaskan layanan administrasi ini..."
                                  required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Persyaratan</label>
                        <textarea name="persyaratan"
                                  rows="4"
                                  class="form-control @error('persyaratan') is-invalid @enderror"
                                  placeholder="Tuliskan persyaratan layanan..."
                                  required>{{ old('persyaratan') }}</textarea>
                        @error('persyaratan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prosedur</label>
                        <textarea name="prosedur"
                                  rows="4"
                                  class="form-control @error('prosedur') is-invalid @enderror"
                                  placeholder="Tuliskan langkah-langkah pelayanan..."
                                  required>{{ old('prosedur') }}</textarea>
                        @error('prosedur')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Waktu Pengerjaan</label>
                        <input type="text"
                               name="waktu_pengerjaan"
                               class="form-control @error('waktu_pengerjaan') is-invalid @enderror"
                               value="{{ old('waktu_pengerjaan') }}"
                               placeholder="Contoh: 1-2 hari kerja"
                               required>
                        @error('waktu_pengerjaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jam Pelayanan</label>
                        <input type="text"
                               name="jam_pelayanan"
                               class="form-control @error('jam_pelayanan') is-invalid @enderror"
                               value="{{ old('jam_pelayanan') }}"
                               placeholder="Contoh: Senin-Jumat, 08.00-14.00 WIB"
                               required>
                        @error('jam_pelayanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Gambar Layanan</label>
                        <input type="file"
                               name="gambar"
                               class="form-control @error('gambar') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp"
                               required>
                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </small>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Layanan</label>
                        <select name="aktif" class="form-select" required>
                            <option value="1" {{ old('aktif', '1') == '1' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="0" {{ old('aktif') == '0' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap gap-2 justify-content-end">
                    <a href="{{ route('admin.layanan.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Layanan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
