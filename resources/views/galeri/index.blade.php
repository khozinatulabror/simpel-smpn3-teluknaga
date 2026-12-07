@extends('layouts.app')

@section('title', 'Galeri Sekolah - SIMPEL')

@section('content')

<style>
    .gallery-hero {
        background: linear-gradient(120deg, #0d47a1, #1976d2);
        padding: 65px 20px;
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .gallery-hero::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border: 35px solid rgba(255,255,255,.08);
        border-radius: 50%;
        top: -150px;
        right: 8%;
    }

    .gallery-hero h1 {
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 12px;
        position: relative;
    }

    .gallery-hero p {
        color: #dceaff;
        font-size: 15px;
        margin: 0;
        position: relative;
    }

    .gallery-section {
        padding: 55px 0 65px;
        background: #f4f7fb;
    }

    .gallery-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .gallery-heading span {
        color: #1976d2;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .gallery-heading h2 {
        color: #263238;
        font-size: 27px;
        font-weight: 800;
        margin-top: 8px;
    }

    .gallery-heading p {
        color: #718096;
        font-size: 14px;
        margin-top: 8px;
    }

    .gallery-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
        border: 1px solid #e8edf5;
        box-shadow: 0 5px 18px rgba(31,55,90,.05);
        transition: .25s;
    }

    .gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(31,55,90,.12);
    }

    .gallery-image-wrapper {
        height: 235px;
        overflow: hidden;
        position: relative;
        background: #e9eef5;
        cursor: pointer;
    }

    .gallery-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s;
    }

    .gallery-card:hover .gallery-image {
        transform: scale(1.06);
    }

    .gallery-zoom {
        position: absolute;
        inset: 0;
        background: rgba(13,71,161,.35);
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 30px;
        opacity: 0;
        transition: .25s;
    }

    .gallery-card:hover .gallery-zoom {
        opacity: 1;
    }

    .gallery-info {
        padding: 19px;
    }

    .gallery-category {
        display: inline-block;
        background: #e8f1ff;
        color: #0d47a1;
        border-radius: 30px;
        padding: 6px 12px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .gallery-info h5 {
        color: #263238;
        font-size: 16px;
        font-weight: 750;
        line-height: 1.45;
        margin-bottom: 9px;
    }

    .gallery-description {
        color: #718096;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .gallery-date {
        border-top: 1px solid #edf0f5;
        padding-top: 12px;
        color: #8793a5;
        font-size: 12px;
    }

    .gallery-empty {
        background: white;
        border: 1px dashed #cbd5e1;
        border-radius: 18px;
        padding: 65px 20px;
        text-align: center;
    }

    .gallery-empty-icon {
        font-size: 48px;
        margin-bottom: 15px;
    }

    .gallery-empty h4 {
        color: #263238;
        font-weight: 750;
    }

    .gallery-empty p {
        color: #8793a5;
        font-size: 14px;
    }

    .gallery-pagination {
        margin-top: 35px;
    }

    .gallery-pagination nav {
        display: flex;
        justify-content: center;
    }

    .lightbox {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 2000;
        background: rgba(8, 20, 40, .93);
        align-items: center;
        justify-content: center;
        padding: 25px;
    }

    .lightbox.show {
        display: flex;
    }

    .lightbox-content {
        max-width: 950px;
        width: 100%;
        text-align: center;
    }

    .lightbox img {
        max-width: 100%;
        max-height: 75vh;
        object-fit: contain;
        border-radius: 10px;
    }

    .lightbox-caption {
        color: white;
        margin-top: 15px;
        font-size: 15px;
    }

    .lightbox-close {
        position: absolute;
        top: 20px;
        right: 30px;
        color: white;
        font-size: 38px;
        border: none;
        background: transparent;
        cursor: pointer;
    }

    @media(max-width: 576px) {
        .gallery-hero {
            padding: 48px 15px;
        }

        .gallery-hero h1 {
            font-size: 27px;
        }

        .gallery-section {
            padding: 38px 0 45px;
        }

        .gallery-image-wrapper {
            height: 220px;
        }
    }
</style>

<!-- HEADER GALERI -->
<section class="gallery-hero">
    <div class="container">
        <h1>Galeri Sekolah</h1>
        <p>
            Dokumentasi kegiatan, prestasi, dan berbagai aktivitas
            SMP Negeri 3 Teluknaga.
        </p>
    </div>
</section>

<!-- KONTEN GALERI -->
<section class="gallery-section">
    <div class="container">

        <div class="gallery-heading">
            <span>Dokumentasi Sekolah</span>
            <h2>Momen dan Kegiatan Sekolah</h2>
            <p>
                Berbagai kegiatan dan pengalaman berharga
                yang menjadi bagian dari perjalanan sekolah kami.
            </p>
        </div>

        @if($galeris->count() > 0)

            <div class="row g-4">

                @foreach($galeris as $galeri)

                    <div class="col-12 col-md-6 col-lg-4">

                        <article class="gallery-card">

                            <div class="gallery-image-wrapper"
                                 onclick="openLightbox(
                                    '{{ asset($galeri->foto) }}',
                                    {{ json_encode($galeri->judul) }}
                                 )">

                                <img
                                    src="{{ asset($galeri->foto) }}"
                                    alt="{{ $galeri->judul }}"
                                    class="gallery-image"
                                    loading="lazy"
                                >

                                <div class="gallery-zoom">
                                    <span>⌕</span>
                                </div>

                            </div>

                            <div class="gallery-info">

                                <span class="gallery-category">
                                    {{ $galeri->kategori }}
                                </span>

                                <h5>{{ $galeri->judul }}</h5>

                                <p class="gallery-description">
                                    {{ \Illuminate\Support\Str::limit($galeri->deskripsi ?? 'Dokumentasi kegiatan SMP Negeri 3 Teluknaga.', 100) }}
                                </p>

                                <div class="gallery-date">
                                    <i class="bi bi-calendar3 me-1"></i>

                                    {{ $galeri->tanggal_kegiatan
                                        ? $galeri->tanggal_kegiatan->translatedFormat('d F Y')
                                        : 'Tanggal tidak dicantumkan' }}
                                </div>

                            </div>

                        </article>

                    </div>

                @endforeach

            </div>

            <div class="gallery-pagination">
                {{ $galeris->links() }}
            </div>

        @else

            <div class="gallery-empty">
                <div class="gallery-empty-icon">▧</div>

                <h4>Belum Ada Dokumentasi</h4>

                <p>
                    Dokumentasi kegiatan sekolah akan ditampilkan
                    di halaman ini.
                </p>
            </div>

        @endif

    </div>
</section>

<!-- LIGHTBOX FOTO -->
<div class="lightbox" id="galleryLightbox"
     onclick="closeLightbox(event)">

    <button class="lightbox-close"
            onclick="closeLightbox()"
            aria-label="Tutup foto">
        &times;
    </button>

    <div class="lightbox-content">
        <img src="" id="lightboxImage" alt="Foto dokumentasi sekolah">

        <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>

</div>

<script>
    function openLightbox(image, caption) {
        const lightbox = document.getElementById('galleryLightbox');

        document.getElementById('lightboxImage').src = image;
        document.getElementById('lightboxCaption').textContent = caption;

        lightbox.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox(event) {
        if (
            event &&
            event.target !== document.getElementById('galleryLightbox')
        ) {
            return;
        }

        document.getElementById('galleryLightbox').classList.remove('show');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.getElementById('galleryLightbox').classList.remove('show');
            document.body.style.overflow = '';
        }
    });
</script>

@endsection
