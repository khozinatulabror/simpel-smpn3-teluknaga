@extends('layouts.app')

@section('title', 'Edit Foto Galeri')

@section('content')
<style>
    .galeri-form-page {
        padding: 28px 0 45px;
        color: #263238;
    }

    .form-heading {
        margin-bottom: 25px;
    }

    .form-heading h2 {
        color: #0d47a1;
        font-size: 27px;
        font-weight: 750;
        margin-bottom: 6px;
    }

    .form-heading p {
        color: #718096;
        font-size: 14px;
        margin: 0;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 17px;
        padding: 28px;
        box-shadow: 0 5px 20px rgba(31, 55, 90, .05);
    }

    .form-section-title {
        font-size: 17px;
        font-weight: 700;
        color: #0d47a1;
        padding-bottom: 14px;
        border-bottom: 1px solid #edf0f5;
        margin-bottom: 22px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 650;
        color: #344054;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border: 1px solid #dce3ed;
        border-radius: 10px;
        padding: 11px 13px;
        font-size: 14px;
        color: #263238;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #1976d2;
        box-shadow: 0 0 0 3px rgba(25, 118, 210, .10);
    }

    textarea.form-control {
        min-height: 125px;
        resize: vertical;
    }

    .form-text {
        font-size: 12px;
        color: #8793a5;
    }

    .current-photo {
        width: 100%;
        max-height: 280px;
        object-fit: contain;
        background: #edf2f7;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .upload-box {
        border: 2px dashed #cbd8eb;
        border-radius: 13px;
        padding: 22px;
        background: #f8faff;
        text-align: center;
        cursor: pointer;
        transition: .2s;
    }

    .upload-box:hover {
        border-color: #1976d2;
        background: #f0f6ff;
    }

    .upload-icon {
        font-size: 32px;
        color: #1976d2;
        margin-bottom: 8px;
    }

    .upload-box strong {
        display: block;
        color: #344054;
        font-size: 14px;
    }

    .upload-box span {
        font-size: 12px;
        color: #8793a5;
    }

    .preview-wrapper {
        display: none;
        margin-top: 16px;
    }

    .preview-wrapper img {
        width: 100%;
        max-height: 280px;
        object-fit: contain;
        background: #edf2f7;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .form-switch {
        padding-left: 2.8em;
    }

    .form-switch .form-check-input {
        width: 2.4em;
        height: 1.2em;
        margin-left: -2.8em;
        cursor: pointer;
    }

    .form-switch .form-check-input:checked {
        background-color: #1976d2;
        border-color: #1976d2;
    }

    .btn-simpan {
        background: linear-gradient(135deg, #0d47a1, #1976d2);
        border: none;
        color: white;
        padding: 12px 23px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 650;
    }

    .btn-simpan:hover {
        color: white;
        opacity: .92;
    }

    .btn-kembali {
        background: #edf2f7;
        color: #475569;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-kembali:hover {
        background: #e2e8f0;
        color: #263238;
    }

    @media(max-width: 576px) {
        .form-card {
            padding: 19px;
        }

        .form-heading h2 {
            font-size: 23px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions a,
        .form-actions button {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="container galeri-form-page">

    <div class="form-heading">
        <h2>Edit Foto Galeri</h2>
        <p>Perbarui informasi dan dokumentasi kegiatan sekolah.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.galeri.update', $galeri->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="form-card">

            <h5 class="form-section-title">Informasi Kegiatan</h5>

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label">Judul Kegiatan *</label>
                    <input
                        type="text"
                        name="judul"
                        class="form-control"
                        value="{{ old('judul', $galeri->judul) }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kategori Kegiatan *</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">Pilih Kategori</option>

                        @foreach([
                            'Akademik',
                            'Keagamaan',
                            'Kesiswaan',
                            'Ekstrakurikuler',
                            'Olahraga',
                            'Seni dan Budaya',
                            'Lingkungan',
                            'Peringatan Hari Besar',
                            'Kegiatan Sekolah',
                            'Lainnya'
                        ] as $kategori)
                            <option value="{{ $kategori }}"
                                {{ old('kategori', $galeri->kategori) == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Kegiatan</label>
                    <input
                        type="date"
                        name="tanggal_kegiatan"
                        class="form-control"
                        value="{{ old('tanggal_kegiatan', $galeri->tanggal_kegiatan?->format('Y-m-d')) }}"
                    >
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi Kegiatan</label>
                    <textarea
                        name="deskripsi"
                        class="form-control"
                        placeholder="Tuliskan keterangan singkat mengenai kegiatan..."
                    >{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                </div>

            </div>

            <h5 class="form-section-title mt-4">Foto Dokumentasi</h5>

            <div class="mb-4">
                <label class="form-label">Foto Saat Ini</label>

                <div>
                    <img
                        src="{{ asset($galeri->foto) }}"
                        alt="{{ $galeri->judul }}"
                        class="current-photo"
                        id="fotoSaatIni"
                    >
                </div>

                <label class="form-label mt-2">Ganti Foto (Opsional)</label>

                <label for="foto" class="upload-box d-block">
                    <div class="upload-icon">↑</div>
                    <strong>Klik untuk memilih foto baru</strong>
                    <span>Format JPG, JPEG, PNG, WEBP. Maksimal 5 MB.</span>
                </label>

                <input
                    type="file"
                    name="foto"
                    id="foto"
                    class="d-none"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                >

                <div class="preview-wrapper" id="previewWrapper">
                    <label class="form-label">Preview Foto Baru</label>
                    <img id="previewFoto" src="" alt="Preview foto baru">
                    <div class="form-text mt-2" id="namaFile"></div>
                </div>

                <div class="form-text mt-2">
                    Kosongkan jika tidak ingin mengganti foto yang sekarang.
                </div>
            </div>

            <div class="form-check form-switch mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    role="switch"
                    name="aktif"
                    value="1"
                    id="aktif"
                    {{ old('aktif', $galeri->aktif ? '1' : '0') == '1' ? 'checked' : '' }}
                >

                <label class="form-check-label fw-semibold" for="aktif">
                    Tampilkan foto di galeri publik
                </label>

                <div class="form-text">
                    Jika dinonaktifkan, foto tidak ditampilkan kepada pengunjung.
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 form-actions">
                <a href="{{ route('admin.galeri.index') }}" class="btn-kembali">
                    Kembali
                </a>

                <button type="submit" class="btn-simpan">
                    Simpan Perubahan
                </button>
            </div>

        </div>
    </form>

</div>

<script>
    document.getElementById('foto').addEventListener('change', function () {
        const file = this.files[0];
        const previewWrapper = document.getElementById('previewWrapper');
        const previewFoto = document.getElementById('previewFoto');
        const namaFile = document.getElementById('namaFile');

        if (!file) {
            previewWrapper.style.display = 'none';
            previewFoto.src = '';
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            this.value = '';
            previewWrapper.style.display = 'none';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran foto maksimal 5 MB.');
            this.value = '';
            previewWrapper.style.display = 'none';
            return;
        }

        previewFoto.src = URL.createObjectURL(file);
        namaFile.textContent = file.name;
        previewWrapper.style.display = 'block';
    });
</script>
@endsection
