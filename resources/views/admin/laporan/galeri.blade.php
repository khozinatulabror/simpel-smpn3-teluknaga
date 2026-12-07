<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Galeri Sekolah</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #263238;
            font-size: 10px;
        }

        .kop {
            width: 100%;
            border-bottom: 3px solid #0d47a1;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .kop table {
            width: 100%;
            border: none;
        }

        .logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }

        .kop-text {
            text-align: center;
        }

        .kop-text h2 {
            font-size: 17px;
            margin: 0 0 5px;
            color: #0d47a1;
        }

        .kop-text h3 {
            font-size: 13px;
            margin: 0 0 5px;
        }

        .kop-text p {
            font-size: 9px;
            margin: 0;
        }

        .judul-laporan {
            text-align: center;
            margin: 20px 0;
        }

        .judul-laporan h3 {
            font-size: 15px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .judul-laporan p {
            font-size: 10px;
            margin: 0;
        }

        .ringkasan {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: separate;
        }

        .ringkasan td {
            width: 33.33%;
            padding: 10px;
            text-align: center;
            background: #edf4ff;
            border: 1px solid #d7e5fa;
        }

        .ringkasan strong {
            display: block;
            color: #0d47a1;
            font-size: 17px;
            margin-bottom: 3px;
        }

        .ringkasan span {
            color: #64748b;
            font-size: 9px;
        }

        .tabel-laporan {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .tabel-laporan th {
            background: #0d47a1;
            color: white;
            padding: 9px 6px;
            text-align: center;
            font-size: 9px;
        }

        .tabel-laporan td {
            border: 1px solid #dce3ed;
            padding: 7px 6px;
            vertical-align: middle;
            font-size: 9px;
        }

        .tabel-laporan tr:nth-child(even) {
            background: #f5f8fc;
        }

        .foto {
            width: 90px;
            height: 62px;
            object-fit: cover;
        }

        .status {
            font-weight: bold;
        }

        .aktif {
            color: #16834b;
        }

        .nonaktif {
            color: #c45a20;
        }

        .tanggal-cetak {
            text-align: right;
            margin-top: 25px;
            font-size: 10px;
        }

        .ttd {
            width: 100%;
            margin-top: 15px;
        }

        .ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .ruang-ttd {
            height: 65px;
        }

        .nama-kepala {
            font-weight: bold;
            text-decoration: underline;
        }

        .footer {
            border-top: 1px solid #dce3ed;
            padding-top: 8px;
            margin-top: 25px;
            text-align: center;
            color: #8793a5;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <!-- KOP SEKOLAH -->
    <div class="kop">
        <table>
            <tr>
                <td width="90" align="center">
                    <img
                        src="{{ public_path('images/logo sekolah.jpg') }}"
                        class="logo"
                    >
                </td>

                <td class="kop-text">
                    <h3>PEMERINTAH KABUPATEN TANGERANG</h3>
                    <h2>SMP NEGERI 3 TELUKNAGA</h2>
                    <p>
                        Kabupaten Tangerang, Provinsi Banten
                    </p>
                    <p>
                        Website Informasi dan Pelayanan Sekolah
                    </p>
                </td>

                <td width="90"></td>
            </tr>
        </table>
    </div>

    <!-- JUDUL -->
    <div class="judul-laporan">
        <h3>Laporan Dokumentasi Galeri Sekolah</h3>
        <p>SMP Negeri 3 Teluknaga</p>
        <p>
            Tanggal Cetak:
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </p>
    </div>

    <!-- RINGKASAN -->
    <table class="ringkasan">
        <tr>
            <td>
                <strong>{{ $jumlahGaleri }}</strong>
                <span>Total Dokumentasi</span>
            </td>

            <td>
                <strong>{{ $jumlahAktif }}</strong>
                <span>Foto Aktif</span>
            </td>

            <td>
                <strong>{{ $jumlahNonaktif }}</strong>
                <span>Foto Nonaktif</span>
            </td>
        </tr>
    </table>

    <!-- TABEL DATA -->
    <table class="tabel-laporan">
        <thead>
            <tr>
                <th width="4%">No.</th>
                <th width="15%">Foto</th>
                <th width="23%">Judul Kegiatan</th>
                <th width="13%">Kategori</th>
                <th width="15%">Tanggal Kegiatan</th>
                <th width="22%">Deskripsi</th>
                <th width="8%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($galeris as $index => $galeri)
                <tr>
                    <td align="center">{{ $index + 1 }}</td>

                    <td align="center">
                        @php
                            $pathFoto = public_path($galeri->foto);
                        @endphp

                        @if(file_exists($pathFoto))
                            <img src="{{ $pathFoto }}" class="foto">
                        @else
                            Foto tidak tersedia
                        @endif
                    </td>

                    <td>{{ $galeri->judul }}</td>

                    <td>{{ $galeri->kategori }}</td>

                    <td align="center">
                        {{ $galeri->tanggal_kegiatan
                            ? $galeri->tanggal_kegiatan->translatedFormat('d F Y')
                            : '-' }}
                    </td>

                    <td>
                        {{ $galeri->deskripsi ?? '-' }}
                    </td>

                    <td align="center">
                        @if($galeri->aktif)
                            <span class="status aktif">Aktif</span>
                        @else
                            <span class="status nonaktif">Nonaktif</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" align="center">
                        Belum ada data dokumentasi galeri.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <div class="tanggal-cetak">
        Teluknaga, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
    </div>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala SMP Negeri 3 Teluknaga

                <div class="ruang-ttd"></div>

                <div class="nama-kepala">
                    Endaryanto, S.Pd., M.Si.
                </div>

                NIP. ................................
            </td>

            <td>
                Petugas Administrasi,

                <div class="ruang-ttd"></div>

                <div class="nama-kepala">
                    ........................................
                </div>

                NIP. ................................
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan secara otomatis melalui
        SIMPEL - Sistem Informasi dan Pelayanan Sekolah.
    </div>

</body>
</html>
