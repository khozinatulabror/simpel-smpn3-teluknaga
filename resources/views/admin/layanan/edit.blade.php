@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color: #0D47A1;">
            Edit Layanan Administrasi
        </h3>
        <p class="text-muted mb-0">
            Perbarui informasi layanan administrasi sekolah.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.layanan.update', $layanan->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Layanan</label>
                        <input type="text"
                               name="nama_layanan"
                               class="form-control @error('nama_layanan') is-invalid @enderror"
                               value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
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
                               value="{{ old('kategori', $layanan->kategori) }}"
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
                                  required>{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Persyaratan</label>
                        <textarea name="persyaratan"
                                  rows="4"
                                  class="form-control @error('persyaratan') is-invalid @enderror"
                                  required>{{ old('persyaratan', $layanan->persyaratan) }}</textarea>
                        @error('persyaratan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prosedur</label>
                        <textarea name="prosedur"
                                  rows="4"
                                  class="form-control @error('prosedur') is-invalid @enderror"
                                  required>{{ old('prosedur', $layanan->prosedur) }}</textarea>
                        @error('prosedur')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Waktu Pengerjaan</label>
                        <input type="text"
                               name="waktu_pengerjaan"
                               class="form-control @error('waktu_pengerjaan') is-invalid @enderror"
                               value="{{ old('waktu_pengerjaan', $layanan->waktu_pengerjaan) }}"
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
                               value="{{ old('jam_pelayanan', $layanan->jam_pelayanan) }}"
                               required>
                        @error('jam_pelayanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ganti Gambar</label>
                        <input type="file"
                               name="gambar"
                               class="form-control @error('gambar') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti gambar. Format JPG, JPEG, PNG, WEBP maksimal 2 MB.
                        </small>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="mt-3">
                            <label class="form-label fw-semibold">Gambar Saat Ini</label><br>
                            <img src="{{ asset($layanan->gambar) }}"
                                 alt="{{ $layanan->nama_layanan }}"
                                 class="rounded border"
                                 style="width: 180px; height: 120px; object-fit: cover;">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Layanan</label>
                        <select name="aktif" class="form-select" required>
                            <option value="1"
                                {{ old('aktif', $layanan->aktif ? '1' : '0') == '1' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="0"
                                {{ old('aktif', $layanan->aktif ? '1' : '0') == '0' ? 'selected' : '' }}>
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
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection

