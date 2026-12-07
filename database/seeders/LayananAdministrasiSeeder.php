<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LayananAdministrasi;

class LayananAdministrasiSeeder extends Seeder
{
    public function run(): void
    {
        $layanan = [
            [
                'nama_layanan' => 'Surat Keterangan Aktif Siswa',
                'slug' => 'surat-keterangan-aktif-siswa',
                'kategori' => 'Surat Menyurat',
                'deskripsi' => 'Layanan penerbitan surat keterangan yang menyatakan bahwa siswa masih aktif mengikuti pendidikan di SMP Negeri 3 Teluknaga.',
                'persyaratan' => 'Data siswa yang bersangkutan dan identitas orang tua atau wali.',
                'prosedur' => 'Pemohon mengajukan permohonan ke tata usaha, petugas memeriksa data siswa, kemudian surat diproses untuk mendapatkan pengesahan.',
                'waktu_pengerjaan' => '1 hari kerja',
                'jam_pelayanan' => 'Senin-Jumat, jam kerja sekolah',
                'gambar' => 'images/layanan/surat-aktif.jpg',
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Surat Keterangan Pindah Sekolah',
                'slug' => 'surat-keterangan-pindah-sekolah',
                'kategori' => 'Surat Menyurat',
                'deskripsi' => 'Layanan administrasi penerbitan surat keterangan pindah bagi siswa yang akan melanjutkan pendidikan di sekolah lain.',
                'persyaratan' => 'Permohonan orang tua atau wali dan data identitas siswa.',
                'prosedur' => 'Orang tua mengajukan permohonan, petugas memverifikasi data dan kelengkapan administrasi, kemudian surat diproses.',
                'waktu_pengerjaan' => '1-3 hari kerja',
                'jam_pelayanan' => 'Senin-Jumat, jam kerja sekolah',
                'gambar' => 'images/layanan/surat-pindah.jpg',
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Legalisasi Ijazah',
                'slug' => 'legalisasi-ijazah',
                'kategori' => 'Dokumen Pendidikan',
                'deskripsi' => 'Layanan pengesahan salinan ijazah sesuai ketentuan dan kewenangan sekolah.',
                'persyaratan' => 'Ijazah asli dan salinan ijazah yang akan dilegalisasi.',
                'prosedur' => 'Pemohon menyerahkan dokumen, petugas memeriksa kesesuaian dokumen, kemudian memproses pengesahan.',
                'waktu_pengerjaan' => '1 hari kerja',
                'jam_pelayanan' => 'Senin-Jumat, jam kerja sekolah',
                'gambar' => 'images/layanan/legalisasi-ijazah.jpg',
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Pengelolaan Data Dapodik',
                'slug' => 'pengelolaan-data-dapodik',
                'kategori' => 'Data Pendidikan',
                'deskripsi' => 'Layanan administrasi pendataan dan pemutakhiran data sekolah, peserta didik, serta data terkait sesuai kewenangan operator.',
                'persyaratan' => 'Data pendukung yang valid sesuai kebutuhan pembaruan data.',
                'prosedur' => 'Pemohon menyampaikan data pendukung, petugas memeriksa kelengkapan, kemudian melakukan pembaruan sesuai ketentuan.',
                'waktu_pengerjaan' => 'Sesuai jenis pembaruan',
                'jam_pelayanan' => 'Senin-Jumat, jam kerja sekolah',
                'gambar' => 'images/layanan/dapodik.jpg',
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Administrasi Peserta Didik',
                'slug' => 'administrasi-peserta-didik',
                'kategori' => 'Data Pendidikan',
                'deskripsi' => 'Layanan pengelolaan dokumen dan data administrasi peserta didik selama menempuh pendidikan.',
                'persyaratan' => 'Identitas siswa dan dokumen pendukung sesuai kebutuhan.',
                'prosedur' => 'Pemohon menyampaikan kebutuhan layanan, petugas memeriksa data, lalu memproses administrasi yang diperlukan.',
                'waktu_pengerjaan' => 'Sesuai jenis layanan',
                'jam_pelayanan' => 'Senin-Jumat, jam kerja sekolah',
                'gambar' => 'images/layanan/data-siswa.jpg',
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Pengarsipan Dokumen Sekolah',
                'slug' => 'pengarsipan-dokumen-sekolah',
                'kategori' => 'Kearsipan',
                'deskripsi' => 'Layanan penataan, penyimpanan, dan pencarian arsip administrasi sekolah agar dokumen lebih tertib dan mudah ditemukan.',
                'persyaratan' => 'Informasi dokumen atau arsip yang dibutuhkan dan kewenangan akses.',
                'prosedur' => 'Petugas mengidentifikasi dokumen, memeriksa kewenangan akses, kemudian mencari atau menata arsip.',
                'waktu_pengerjaan' => 'Sesuai ketersediaan arsip',
                'jam_pelayanan' => 'Senin-Jumat, jam kerja sekolah',
                'gambar' => 'images/layanan/arsip-sekolah.jpg',
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Administrasi Surat Masuk dan Keluar',
                'slug' => 'administrasi-surat-masuk-keluar',
                'kategori' => 'Persuratan',
                'deskripsi' => 'Layanan pencatatan, penomoran, pendistribusian, dan pengarsipan surat masuk maupun surat keluar sekolah.',
                'persyaratan' => 'Dokumen surat dan informasi tujuan atau pihak terkait.',
                'prosedur' => 'Surat diterima atau disiapkan, dicatat dalam administrasi persuratan, lalu diteruskan sesuai prosedur sekolah.',
                'waktu_pengerjaan' => 'Sesuai jenis surat',
                'jam_pelayanan' => 'Senin-Jumat, jam kerja sekolah',
                'gambar' => 'images/layanan/surat-masuk-keluar.jpg',
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Pelayanan Data Alumni',
                'slug' => 'pelayanan-data-alumni',
                'kategori' => 'Data Pendidikan',
                'deskripsi' => 'Layanan informasi dan penelusuran data alumni berdasarkan arsip yang tersedia dan kewenangan sekolah.',
                'persyaratan' => 'Nama lengkap alumni, perkiraan tahun lulus, dan informasi pendukung.',
                'prosedur' => 'Pemohon menyampaikan identitas, petugas menelusuri arsip, kemudian memberikan informasi sesuai ketentuan.',
                'waktu_pengerjaan' => '1-3 hari kerja',
                'jam_pelayanan' => 'Senin-Jumat, jam kerja sekolah',
                'gambar' => 'images/layanan/data-alumni.jpg',
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Administrasi Sarana dan Prasarana',
                'slug' => 'administrasi-sarana-prasarana',
                'kategori' => 'Sarana dan Prasarana',
                'deskripsi' => 'Layanan pencatatan dan pengelolaan administrasi inventaris serta data sarana dan prasarana sekolah.',
                'persyaratan' => 'Informasi barang, lokasi, atau dokumen inventaris yang berkaitan.',
                'prosedur' => 'Petugas menerima informasi, memeriksa data inventaris, kemudian melakukan pencatatan atau pemutakhiran.',
                'waktu_pengerjaan' => 'Sesuai jenis kebutuhan',
                'jam_pelayanan' => 'Senin-Jumat, jam kerja sekolah',
                'gambar' => 'images/layanan/sarana-prasarana.jpg',
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Pelayanan Informasi Sekolah',
                'slug' => 'pelayanan-informasi-sekolah',
                'kategori' => 'Informasi',
                'deskripsi' => 'Layanan pemberian informasi umum mengenai administrasi dan kegiatan sekolah sesuai informasi yang tersedia.',
                'persyaratan' => 'Menyampaikan informasi yang ingin diketahui secara jelas.',
                'prosedur' => 'Pemohon menyampaikan pertanyaan, petugas memeriksa informasi yang tersedia, kemudian memberikan penjelasan.',
                'waktu_pengerjaan' => 'Sesuai kebutuhan informasi',
                'jam_pelayanan' => 'Senin-Jumat, jam kerja sekolah',
                'gambar' => 'images/layanan/informasi-sekolah.jpg',
                'aktif' => true,
            ],
        ];

        foreach ($layanan as $data) {
            LayananAdministrasi::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
