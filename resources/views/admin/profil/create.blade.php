@extends('layouts.app')

@section('title', 'Tambah Profil Sekolah - SIMPEL')

@section('content')

<div class="container py-5">

    {{-- HEADER --}}
    <div class="mb-4">
        <a href="{{ route('admin.profil.index') }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Profil
        </a>

        <h2 class="fw-bold mt-3 mb-1" style="color:#0D47A1;">
            Tambah Profil Sekolah
        </h2>

        <p class="text-muted mb-0">
            Masukkan identitas dan informasi sekolah untuk ditambahkan ke sistem.
        </p>
    </div>


    {{-- ERROR VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <strong>
                <i class="bi bi-exclamation-circle me-2"></i>
                Periksa kembali data berikut:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- FORM TAMBAH PROFIL --}}
    <form action="{{ route('admin.profil.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf


        {{-- IDENTITAS SEKOLAH --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-header bg-white border-0 px-4 pt-4">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-building me-2" style="color:#0D47A1;"></i>
                    Identitas Sekolah
                </h5>

                <p class="text-muted small mb-0">
                    Masukkan informasi dasar sekolah.
                </p>
            </div>

            <div class="card-body p-4">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Sekolah <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama_sekolah"
                           class="form-control @error('nama_sekolah') is-invalid @enderror"
                           value="{{ old('nama_sekolah') }}"
                           placeholder="Contoh: SMP Negeri 3 Teluknaga"
                           required>

                    @error('nama_sekolah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">NPSN</label>

                        <input type="text"
                               name="npsn"
                               class="form-control"
                               value="{{ old('npsn') }}"
                               placeholder="Masukkan NPSN">
                    </div>


                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Status Sekolah
                        </label>

                        <select name="status_sekolah" class="form-select">
                            <option value="">Pilih Status</option>

                            <option value="Negeri"
                                @selected(old('status_sekolah') == 'Negeri')>
                                Negeri
                            </option>

                            <option value="Swasta"
                                @selected(old('status_sekolah') == 'Swasta')>
                                Swasta
                            </option>
                        </select>
                    </div>


                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jenjang Pendidikan
                        </label>

                        <input type="text"
                               name="jenjang"
                               class="form-control"
                               value="{{ old('jenjang', 'SMP') }}"
                               placeholder="Contoh: SMP">
                    </div>


                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor Telepon
                        </label>

                        <input type="text"
                               name="telepon"
                               class="form-control"
                               value="{{ old('telepon') }}"
                               placeholder="Masukkan nomor telepon">
                    </div>

                </div>


                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Alamat Sekolah
                    </label>

                    <textarea name="alamat"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan alamat lengkap sekolah">{{ old('alamat') }}</textarea>
                </div>


                <div class="mb-0">
                    <label class="form-label fw-semibold">
                        Email Sekolah
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email sekolah">
                </div>

            </div>
        </div>


        {{-- SEJARAH SEKOLAH --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-header bg-white border-0 px-4 pt-4">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-clock-history me-2" style="color:#0D47A1;"></i>
                    Sejarah Sekolah
                </h5>

                <p class="text-muted small mb-0">
                    Tuliskan sejarah dan perkembangan sekolah.
                </p>
            </div>

            <div class="card-body p-4">

                <textarea name="sejarah"
                          class="form-control"
                          rows="6"
                          placeholder="Masukkan sejarah berdirinya sekolah...">{{ old('sejarah') }}</textarea>

            </div>
        </div>


        {{-- VISI DAN MISI --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-header bg-white border-0 px-4 pt-4">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-bullseye me-2" style="color:#0D47A1;"></i>
                    Visi dan Misi Sekolah
                </h5>

                <p class="text-muted small mb-0">
                    Masukkan visi dan misi sekolah.
                </p>
            </div>

            <div class="card-body p-4">

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Visi Sekolah
                    </label>

                    <textarea name="visi"
                              class="form-control"
                              rows="4"
                              placeholder="Masukkan visi sekolah...">{{ old('visi') }}</textarea>
                </div>


                <div class="mb-0">
                    <label class="form-label fw-semibold">
                        Misi Sekolah
                    </label>

                    <textarea name="misi"
                              class="form-control"
                              rows="6"
                              placeholder="Masukkan misi sekolah...">{{ old('misi') }}</textarea>

                    <small class="text-muted">
                        Misi dapat ditulis dalam bentuk poin atau paragraf.
                    </small>
                </div>

            </div>
        </div>


        {{-- FOTO SEKOLAH --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-header bg-white border-0 px-4 pt-4">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-image me-2" style="color:#0D47A1;"></i>
                    Foto Sekolah
                </h5>

                <p class="text-muted small mb-0">
                    Tambahkan foto untuk melengkapi profil sekolah.
                </p>
            </div>

            <div class="card-body p-4">

                <label class="form-label fw-semibold">
                    Upload Foto Sekolah
                </label>

                <input type="file"
                       name="foto"
                       class="form-control @error('foto') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">

                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-muted d-block mt-2">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                </small>

            </div>
        </div>


        {{-- TOMBOL --}}
        <div class="d-flex justify-content-end gap-2 mb-5">

            <a href="{{ route('admin.profil.index') }}"
               class="btn btn-outline-secondary px-4">
                Batal
            </a>

            <button type="submit"
                    class="btn btn-primary px-4"
                    style="background:#0D47A1;border-color:#0D47A1;">
                <i class="bi bi-save me-2"></i>
                Simpan Profil
            </button>

        </div>

    </form>

</div>

@endsection
