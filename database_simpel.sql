-- Database SIMPEL
-- Export struktur dan data aplikasi

PRAGMA foreign_keys=OFF;

DROP TABLE IF EXISTS "berita_sekolahs";
CREATE TABLE "berita_sekolahs" ("id" integer primary key autoincrement not null, "judul" varchar not null, "slug" varchar not null, "kategori" varchar not null, "ringkasan" text not null, "isi" text not null, "gambar" varchar, "penulis" varchar not null, "tanggal_publikasi" date, "status" varchar check ("status" in ('draft', 'terbit')) not null default 'draft', "created_at" datetime, "updated_at" datetime);

INSERT INTO "berita_sekolahs" ("id", "judul", "slug", "kategori", "ringkasan", "isi", "gambar", "penulis", "tanggal_publikasi", "status", "created_at", "updated_at") VALUES ('2', 'Kegiatan Upacara Bendera SMP Negeri 3 Teluknaga', 'kegiatan-upacara-bendera-smp-negeri-3-teluknaga', 'Kegiatan Sekolah', 'Kegiatan upacara bendera dilaksanakan sebagai bentuk pembinaan karakter dan kedisiplinan peserta didik.', 'Upacara bendera dilaksanakan di lingkungan SMP Negeri 3 Teluknaga dan diikuti oleh seluruh peserta didik, guru, serta tenaga kependidikan.', 'images/berita/21efd800-5995-4ece-87fb-738c42dafe38.jpeg', 'Administrator SIMPEL', '2026-12-02 00:00:00', 'terbit', '2026-12-02 16:19:02', '2026-12-02 16:19:02');
INSERT INTO "berita_sekolahs" ("id", "judul", "slug", "kategori", "ringkasan", "isi", "gambar", "penulis", "tanggal_publikasi", "status", "created_at", "updated_at") VALUES ('3', 'SMP Negeri 3 Teluknaga Ajak Siswa Menjaga Kebersihan Lingkungan Sekolah', 'smp-negeri-3-teluknaga-ajak-siswa-menjaga-kebersihan-lingkungan-sekolah', 'Kegiatan Sekolah', 'Menjaga kebersihan lingkungan sekolah merupakan tanggung jawab seluruh warga sekolah. Melalui pembiasaan hidup bersih, siswa diharapkan memiliki kepedulian terhadap lingkungan dan menciptakan suasana belajar yang nyaman.', 'SMP Negeri 3 Teluknaga terus mendorong tumbuhnya kesadaran seluruh warga sekolah untuk menjaga kebersihan dan keindahan lingkungan sekolah. Lingkungan yang bersih dan tertata menjadi salah satu faktor penting dalam menciptakan suasana belajar yang nyaman, sehat, dan kondusif.

Kepedulian terhadap lingkungan dapat dimulai dari kebiasaan sederhana, seperti membuang sampah pada tempatnya, menjaga kebersihan ruang kelas, merawat tanaman, serta menggunakan fasilitas sekolah dengan baik.

Melalui pembiasaan tersebut, siswa diharapkan tidak hanya menjaga kebersihan lingkungan sekolah, tetapi juga menerapkan perilaku hidup bersih dan peduli lingkungan dalam kehidupan sehari-hari.

SMP Negeri 3 Teluknaga berharap seluruh warga sekolah dapat berperan aktif dalam menciptakan lingkungan pendidikan yang bersih, sehat, dan nyaman.', 'images/berita/1796230389_6b104cf54d278.png', 'Admin Sekolah', '2026-12-02 00:00:00', 'terbit', '2026-12-02 16:53:09', '2026-12-02 16:53:09');

DROP TABLE IF EXISTS "cache";
CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

DROP TABLE IF EXISTS "cache_locks";
CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

DROP TABLE IF EXISTS "failed_jobs";
CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" text not null, "queue" text not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

DROP TABLE IF EXISTS "galeris";
CREATE TABLE "galeris" ("id" integer primary key autoincrement not null, "judul" varchar not null, "kategori" varchar not null, "deskripsi" text, "foto" varchar not null, "tanggal_kegiatan" date, "aktif" tinyint(1) not null default '1', "created_at" datetime, "updated_at" datetime);

INSERT INTO "galeris" ("id", "judul", "kategori", "deskripsi", "foto", "tanggal_kegiatan", "aktif", "created_at", "updated_at") VALUES ('1', 'Kegiatan Upacara Bendera SMP Negeri 3 Teluknaga', 'Kegiatan Sekolah', 'Upacara adalah kegiatan rutin setiap senin', 'images/galeri/1796233654_6b1059b6e3a0d.jpg', '2026-12-03 00:00:00', '1', '2026-12-02 17:47:34', '2026-12-02 17:47:34');

DROP TABLE IF EXISTS "job_batches";
CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

DROP TABLE IF EXISTS "jobs";
CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

DROP TABLE IF EXISTS "layanan_administrasi";
CREATE TABLE "layanan_administrasi" ("id" integer primary key autoincrement not null, "nama_layanan" varchar not null, "slug" varchar not null, "kategori" varchar not null, "deskripsi" text not null, "persyaratan" text not null, "prosedur" text not null, "waktu_pengerjaan" varchar not null, "jam_pelayanan" varchar not null, "gambar" varchar not null, "aktif" tinyint(1) not null default '1', "created_at" datetime, "updated_at" datetime);

INSERT INTO "layanan_administrasi" ("id", "nama_layanan", "slug", "kategori", "deskripsi", "persyaratan", "prosedur", "waktu_pengerjaan", "jam_pelayanan", "gambar", "aktif", "created_at", "updated_at") VALUES ('1', 'Surat Keterangan Aktif Siswa', 'surat-keterangan-aktif-siswa', 'Surat Menyurat', 'Layanan penerbitan surat keterangan yang menyatakan bahwa siswa masih aktif mengikuti pendidikan di SMP Negeri 3 Teluknaga.', 'Data siswa yang bersangkutan dan identitas orang tua atau wali.', 'Pemohon mengajukan permohonan ke tata usaha, petugas memeriksa data siswa, kemudian surat diproses untuk mendapatkan pengesahan.', '1 hari kerja', 'Senin-Jumat, jam kerja sekolah', 'images/layanan/surat-aktif.jpg', '1', '2026-10-13 17:45:43', '2026-12-02 15:28:01');
INSERT INTO "layanan_administrasi" ("id", "nama_layanan", "slug", "kategori", "deskripsi", "persyaratan", "prosedur", "waktu_pengerjaan", "jam_pelayanan", "gambar", "aktif", "created_at", "updated_at") VALUES ('2', 'Surat Keterangan Pindah Sekolah', 'surat-keterangan-pindah-sekolah', 'Surat Menyurat', 'Layanan administrasi penerbitan surat keterangan pindah bagi siswa yang akan melanjutkan pendidikan di sekolah lain.', 'Permohonan orang tua atau wali dan data identitas siswa.', 'Orang tua mengajukan permohonan, petugas memverifikasi data dan kelengkapan administrasi, kemudian surat diproses.', '1-3 hari kerja', 'Senin-Jumat, jam kerja sekolah', 'images/layanan/surat-pindah.jpg', '1', '2026-10-13 17:45:43', '2026-10-13 17:45:43');
INSERT INTO "layanan_administrasi" ("id", "nama_layanan", "slug", "kategori", "deskripsi", "persyaratan", "prosedur", "waktu_pengerjaan", "jam_pelayanan", "gambar", "aktif", "created_at", "updated_at") VALUES ('3', 'Legalisasi Ijazah', 'legalisasi-ijazah', 'Dokumen Pendidikan', 'Layanan pengesahan salinan ijazah sesuai ketentuan dan kewenangan sekolah.', 'Ijazah asli dan salinan ijazah yang akan dilegalisasi.', 'Pemohon menyerahkan dokumen, petugas memeriksa kesesuaian dokumen, kemudian memproses pengesahan.', '1 hari kerja', 'Senin-Jumat, jam kerja sekolah', 'images/layanan/legalisasi-ijazah.jpg', '1', '2026-10-13 17:45:43', '2026-10-13 17:45:43');
INSERT INTO "layanan_administrasi" ("id", "nama_layanan", "slug", "kategori", "deskripsi", "persyaratan", "prosedur", "waktu_pengerjaan", "jam_pelayanan", "gambar", "aktif", "created_at", "updated_at") VALUES ('4', 'Pengelolaan Data Dapodik', 'pengelolaan-data-dapodik', 'Data Pendidikan', 'Layanan administrasi pendataan dan pemutakhiran data sekolah, peserta didik, serta data terkait sesuai kewenangan operator.', 'Data pendukung yang valid sesuai kebutuhan pembaruan data.', 'Pemohon menyampaikan data pendukung, petugas memeriksa kelengkapan, kemudian melakukan pembaruan sesuai ketentuan.', 'Sesuai jenis pembaruan', 'Senin-Jumat, jam kerja sekolah', 'images/layanan/dapodik.jpg', '1', '2026-10-13 17:45:43', '2026-10-13 17:45:43');
INSERT INTO "layanan_administrasi" ("id", "nama_layanan", "slug", "kategori", "deskripsi", "persyaratan", "prosedur", "waktu_pengerjaan", "jam_pelayanan", "gambar", "aktif", "created_at", "updated_at") VALUES ('5', 'Administrasi Peserta Didik', 'administrasi-peserta-didik', 'Data Pendidikan', 'Layanan pengelolaan dokumen dan data administrasi peserta didik selama menempuh pendidikan.', 'Identitas siswa dan dokumen pendukung sesuai kebutuhan.', 'Pemohon menyampaikan kebutuhan layanan, petugas memeriksa data, lalu memproses administrasi yang diperlukan.', 'Sesuai jenis layanan', 'Senin-Jumat, jam kerja sekolah', 'images/layanan/data-siswa.jpg', '1', '2026-10-13 17:45:43', '2026-10-13 17:45:43');
INSERT INTO "layanan_administrasi" ("id", "nama_layanan", "slug", "kategori", "deskripsi", "persyaratan", "prosedur", "waktu_pengerjaan", "jam_pelayanan", "gambar", "aktif", "created_at", "updated_at") VALUES ('6', 'Pengarsipan Dokumen Sekolah', 'pengarsipan-dokumen-sekolah', 'Kearsipan', 'Layanan penataan, penyimpanan, dan pencarian arsip administrasi sekolah agar dokumen lebih tertib dan mudah ditemukan.', 'Informasi dokumen atau arsip yang dibutuhkan dan kewenangan akses.', 'Petugas mengidentifikasi dokumen, memeriksa kewenangan akses, kemudian mencari atau menata arsip.', 'Sesuai ketersediaan arsip', 'Senin-Jumat, jam kerja sekolah', 'images/layanan/arsip-sekolah.jpg', '1', '2026-10-13 17:45:43', '2026-10-13 17:45:43');
INSERT INTO "layanan_administrasi" ("id", "nama_layanan", "slug", "kategori", "deskripsi", "persyaratan", "prosedur", "waktu_pengerjaan", "jam_pelayanan", "gambar", "aktif", "created_at", "updated_at") VALUES ('7', 'Administrasi Surat Masuk dan Keluar', 'administrasi-surat-masuk-keluar', 'Persuratan', 'Layanan pencatatan, penomoran, pendistribusian, dan pengarsipan surat masuk maupun surat keluar sekolah.', 'Dokumen surat dan informasi tujuan atau pihak terkait.', 'Surat diterima atau disiapkan, dicatat dalam administrasi persuratan, lalu diteruskan sesuai prosedur sekolah.', 'Sesuai jenis surat', 'Senin-Jumat, jam kerja sekolah', 'images/layanan/surat-masuk-keluar.jpg', '1', '2026-10-13 17:45:43', '2026-10-13 17:45:43');
INSERT INTO "layanan_administrasi" ("id", "nama_layanan", "slug", "kategori", "deskripsi", "persyaratan", "prosedur", "waktu_pengerjaan", "jam_pelayanan", "gambar", "aktif", "created_at", "updated_at") VALUES ('8', 'Pelayanan Data Alumni', 'pelayanan-data-alumni', 'Data Pendidikan', 'Layanan informasi dan penelusuran data alumni berdasarkan arsip yang tersedia dan kewenangan sekolah.', 'Nama lengkap alumni, perkiraan tahun lulus, dan informasi pendukung.', 'Pemohon menyampaikan identitas, petugas menelusuri arsip, kemudian memberikan informasi sesuai ketentuan.', '1-3 hari kerja', 'Senin-Jumat, jam kerja sekolah', 'images/layanan/data-alumni.jpg', '1', '2026-10-13 17:45:43', '2026-10-13 17:45:43');
INSERT INTO "layanan_administrasi" ("id", "nama_layanan", "slug", "kategori", "deskripsi", "persyaratan", "prosedur", "waktu_pengerjaan", "jam_pelayanan", "gambar", "aktif", "created_at", "updated_at") VALUES ('9', 'Administrasi Sarana dan Prasarana', 'administrasi-sarana-prasarana', 'Sarana dan Prasarana', 'Layanan pencatatan dan pengelolaan administrasi inventaris serta data sarana dan prasarana sekolah.', 'Informasi barang, lokasi, atau dokumen inventaris yang berkaitan.', 'Petugas menerima informasi, memeriksa data inventaris, kemudian melakukan pencatatan atau pemutakhiran.', 'Sesuai jenis kebutuhan', 'Senin-Jumat, jam kerja sekolah', 'images/layanan/sarana-prasarana.jpg', '1', '2026-10-13 17:45:43', '2026-10-13 17:45:43');
INSERT INTO "layanan_administrasi" ("id", "nama_layanan", "slug", "kategori", "deskripsi", "persyaratan", "prosedur", "waktu_pengerjaan", "jam_pelayanan", "gambar", "aktif", "created_at", "updated_at") VALUES ('10', 'Pelayanan Informasi Sekolah', 'pelayanan-informasi-sekolah', 'Informasi', 'Layanan pemberian informasi umum mengenai administrasi dan kegiatan sekolah sesuai informasi yang tersedia.', 'Menyampaikan informasi yang ingin diketahui secara jelas.', 'Pemohon menyampaikan pertanyaan, petugas memeriksa informasi yang tersedia, kemudian memberikan penjelasan.', 'Sesuai kebutuhan informasi', 'Senin-Jumat, jam kerja sekolah', 'images/layanan/informasi-sekolah.jpg', '1', '2026-10-13 17:45:43', '2026-10-13 17:45:43');

DROP TABLE IF EXISTS "migrations";
CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('4', '2026_10_13_172151_create_layanan_administrasis_table', '2');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('5', '2026_11_30_160559_add_role_to_users_table', '3');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('6', '2026_12_02_153414_create_berita_sekolahs_table', '4');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('7', '2026_12_02_165613_create_profil_sekolahs_table', '5');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('8', '2026_12_02_173246_create_galeris_table', '6');

DROP TABLE IF EXISTS "password_reset_tokens";
CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));

DROP TABLE IF EXISTS "profil_sekolahs";
CREATE TABLE "profil_sekolahs" ("id" integer primary key autoincrement not null, "nama_sekolah" varchar not null, "npsn" varchar, "status_sekolah" varchar, "jenjang" varchar, "alamat" text, "sejarah" text, "visi" text, "misi" text, "telepon" varchar, "email" varchar, "foto" varchar, "created_at" datetime, "updated_at" datetime);

INSERT INTO "profil_sekolahs" ("id", "nama_sekolah", "npsn", "status_sekolah", "jenjang", "alamat", "sejarah", "visi", "misi", "telepon", "email", "foto", "created_at", "updated_at") VALUES ('1', 'SMP Negeri 3 Teluknaga', '1826528', 'Negeri', 'SMP', 'Jl. Salembaran, Kampung Melayu Timur, Teluknaga, Tangerang, Banten', 'SMP Negeri 3 Teluknaga merupakan salah satu lembaga pendidikan formal jenjang Sekolah Menengah Pertama yang berada di wilayah Kecamatan Teluknaga, Kabupaten Tangerang, Provinsi Banten. Sekolah ini berlokasi di Jalan Raya Salembaran, Kampung Melayu Timur, dan hadir sebagai salah satu sarana pendidikan bagi masyarakat di wilayah Teluknaga dan sekitarnya.

Seiring dengan perkembangan dunia pendidikan, SMP Negeri 3 Teluknaga terus berupaya meningkatkan kualitas penyelenggaraan pendidikan, baik dalam bidang akademik maupun nonakademik. Berbagai upaya dilakukan melalui peningkatan kualitas pembelajaran, pengembangan karakter peserta didik, peningkatan kompetensi pendidik dan tenaga kependidikan, serta pembenahan sarana dan prasarana sekolah.

Selain berfokus pada kegiatan pembelajaran, sekolah juga mengembangkan kepedulian terhadap lingkungan. Salah satunya melalui upaya membangun budaya sekolah yang bersih, sehat, dan peduli lingkungan. Program lingkungan seperti Adiwiyata dan pembiasaan menjaga kebersihan menjadi bagian dari usaha membentuk karakter warga sekolah yang bertanggung jawab terhadap lingkungan.

Hingga saat ini, SMP Negeri 3 Teluknaga terus berkomitmen memberikan layanan pendidikan yang berkualitas, menciptakan lingkungan belajar yang aman dan nyaman, serta membentuk peserta didik yang berkarakter, berprestasi, mandiri, dan memiliki kepedulian sosial maupun lingkungan.', '“Terwujudnya Peserta Didik yang Beriman, Berakhlak Mulia, Berprestasi, Berkarakter, Berwawasan Lingkungan, dan Menguasai Ilmu Pengetahuan serta Teknologi.”', '1. Menanamkan keimanan dan ketakwaan kepada Tuhan Yang Maha Esa melalui kegiatan keagamaan dan pembiasaan sikap religius.
2. Membentuk peserta didik yang berakhlak mulia, disiplin, jujur, bertanggung jawab, dan memiliki kepedulian sosial.
3. Meningkatkan kualitas pembelajaran yang aktif, kreatif, inovatif, dan berpusat pada peserta didik.
4. Mengembangkan potensi, bakat, dan minat peserta didik melalui kegiatan akademik maupun nonakademik.
5. Meningkatkan prestasi peserta didik dalam bidang akademik, olahraga, seni, dan keterampilan.
6. Menumbuhkan budaya hidup bersih, sehat, peduli lingkungan, serta menjaga kelestarian alam.
7. Mengembangkan kemampuan literasi, numerasi, dan pemanfaatan teknologi informasi dalam proses pembelajaran.
8. Membangun kerja sama yang harmonis antara sekolah, orang tua, masyarakat, dan seluruh warga sekolah.', '081808815871', 'smpn3TLK@gmail.com', 'images/profil/1796232694_6b1055f6c70bb.jpg', '2026-12-02 17:20:01', '2026-12-02 17:31:34');

DROP TABLE IF EXISTS "sessions";
CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

DROP TABLE IF EXISTS "users";
CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime, "role" varchar not null default 'admin');

PRAGMA foreign_keys=ON;
