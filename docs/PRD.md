# Product Requirements Document (PRD) — Portal Universitas Pendidikan & Repositori Perangkat Ajar

## 1.1 Identitas Proyek
* **Nama Sistem:** Portal Universitas Pendidikan Nusantara (UPN) *(nama institusi dapat disesuaikan)*
* **Kategori Institusi:** Universitas Pendidikan
* **Modul Khusus:** Repositori Perangkat Ajar dengan Unduhan
* **Tabel Utama Modul Khusus:** `teaching_materials`
* **Stack Teknologi:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL (Supabase), Supabase Storage, Vercel
* **Target Pengumpulan:** Proyek UAS Praktik Web (Semester III Teknik Informatika)

## 1.2 Tujuan & Pengguna Target
Portal ini berfungsi sebagai pusat informasi resmi Universitas Pendidikan sekaligus ruang berbagi sumber belajar akademik (RPS, modul ajar, bahan tayang, LKPD, dan instrumen evaluasi) yang dapat diunduh secara terbuka oleh mahasiswa, dosen, guru mitra, dan masyarakat umum.

* **Pengunjung Publik (Guest):** Calon mahasiswa, mahasiswa, pendidik, dan masyarakat yang membaca profil kampus serta mencari/mengunduh perangkat ajar.
* **Editor:** Staf humas/akademik yang bertugas memublikasikan berita, pengumuman, dan mengelola konten repositori perangkat ajar.
* **Admin:** Pengelola sistem dengan hak akses penuh, termasuk manajemen pengguna dan data master institusi.

---

## 1.3 Fitur Publik
Seluruh halaman publik wajib tampil rapi tanpa *horizontal overflow* pada viewport **360 px (mobile)** dan **1366 px (desktop)**, menggunakan **slug unik** pada halaman detail, serta menerapkan **paginasi** pada halaman daftar.

* **Beranda (`/`):**
  * **Hero Section:** Banner utama, tagline institusi kependidikan, serta tombol CTA menuju Program Studi dan Repositori Perangkat Ajar.
  * **Sambutan Rektor:** Foto, nama, jabatan, dan ringkasan sambutan pimpinan universitas.
  * **Visi & Misi Ringkas:** Tautan ke halaman profil lengkap.
  * **Program Studi Unggulan:** Kartu ringkas beberapa program studi kependidikan.
  * **Sorotan Repositori Perangkat Ajar:** 4–6 perangkat ajar terbaru atau paling banyak diunduh beserta tombol unduh cepat.
  * **Berita & Pengumuman Terbaru:** Daftar ringkas berita dan pengumuman terkini.
  * **Fasilitas Kampus:** Cuplikan fasilitas utama (microteaching, laboratorium pendidikan, perpustakaan).
  * **Footer:** Alamat kampus, tautan navigasi cepat, kontak resmi, dan hak cipta.
* **Profil Institusi (`/profil`):** Halaman Visi, Misi, Tujuan, dan Sambutan Rektor lengkap.
* **Program Studi (`/program-studi` & `/program-studi/{slug}`):** Daftar program studi berpaginasi (jenjang, akreditasi, fakultas) dan halaman detail program studi (deskripsi, profil lulusan, daftar perangkat ajar terkait).
* **Fasilitas (`/fasilitas`):** Daftar fasilitas kampus berpaginasi lengkap dengan foto, kategori, lokasi, dan kapasitas.
* **Berita (`/berita` & `/berita/{slug}`):** Daftar berita berpaginasi dengan pencarian judul, gambar sampul, tanggal terbit, serta halaman detail berita.
* **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`):** Daftar pengumuman berpaginasi (ditandai pengumuman penting/pinned jika aktif) dan halaman detail.
* **Modul Khusus — Repositori Perangkat Ajar (`/perangkat-ajar`, `/perangkat-ajar/{slug}`, `/perangkat-ajar/{slug}/download`):**
  * Daftar perangkat ajar berstatus `published` dengan paginasi.
  * Pencarian kata kunci (judul perangkat ajar, nama mata kuliah, atau nama penyusun).
  * Filter multi-kriteria: Program Studi (`study_program_id`), Jenis Perangkat Ajar (`material_type`: RPS, Modul Ajar, Bahan Tayang, LKPD, Instrumen Evaluasi), dan Semester/Tahun Akademik.
  * Halaman detail menampilkan deskripsi, mata kuliah, program studi, dosen penyusun, format file, ukuran file, tanggal publikasi, serta jumlah unduhan (`download_count`).
  * Tombol **Unduh Perangkat Ajar** memicu rute download server-side yang memverifikasi status `published`, menambah `download_count` secara atomik (+1), lalu mengirimkan/mengarahkan file dari penyimpanan (lokal / Supabase Storage).

---

## 1.4 Fitur Admin (`/admin`)
Seluruh rute admin dilindungi autentikasi Laravel (`auth`) dan validasi sisi server (*server-side validation*).

* **Autentikasi (`/login`, `/logout`):** Login berbasis email dan password menggunakan sesi Laravel standar.
* **Dashboard (`/admin/dashboard`):** Ringkasan metrik jumlah program studi, berita, pengumuman, fasilitas, total perangkat ajar, total kumulatif unduhan, dan daftar 5 perangkat ajar paling sering diunduh.
* **CRUD Berita (`/admin/news`):** Tambah, ubah, hapus, unggah gambar sampul, generate slug unik otomatis, atur status (`draft`/`published`), paginasi.
* **CRUD Pengumuman (`/admin/announcements`):** Tambah, ubah, hapus, slug unik, tanggal berlaku, status publikasi, dan penanda prioritas (`is_pinned`).
* **CRUD Modul Khusus — Repositori Perangkat Ajar (`/admin/teaching-materials`):**
  * Tambah, ubah, hapus perangkat ajar dengan validasi ketat file (format diizinkan: `pdf, docx, pptx, zip`, maksimal 10 MB).
  * Pilih Program Studi, isi mata kuliah, penyusun, jenis perangkat ajar, tahun akademik, deskripsi, dan status (`draft`/`published`).
  * Generate slug unik otomatis dan simpan metadata file (`file_path`, `file_name`, `file_mime`, `file_size`).
  * Menghapus file lama dari Storage saat berkas diganti atau data dihapus.
  * Menampilkan kolom jumlah unduhan (`download_count`) pada tabel admin.
* **CRUD Program Studi (`/admin/study-programs`):** Kelola kode prodi, nama, slug unik, jenjang, akreditasi, deskripsi, dan gambar.
* **CRUD Fasilitas (`/admin/facilities`):** Kelola nama fasilitas, kategori, deskripsi, lokasi, kapasitas, dan foto.
* **Pengaturan Profil Institusi (`/admin/settings`):** Edit teks Hero, Sambutan Rektor (teks + foto), Visi, Misi, dan informasi Footer.
* **Manajemen Pengguna (`/admin/users`):** Tambah, edit, reset password, ubah role (`admin`/`editor`), aktif/nonaktifkan akun, dan hapus pengguna (dengan proteksi agar admin tidak menghapus akunnya sendiri).

---

## 1.5 Matriks Hak Akses (RBAC)

| Modul / Fitur | Publik (Guest) | Editor (`role = editor`) | Admin (`role = admin`) |
| --- | :---: | :---: | :---: |
| Halaman Publik & Unduh Perangkat Ajar (`published`) | Boleh | Boleh | Boleh |
| Dashboard Admin | Ditolak (Redirect Login) | Boleh | Boleh |
| CRUD Berita (`news`) | Ditolak | Boleh (Penuh) | Boleh (Penuh) |
| CRUD Pengumuman (`announcements`) | Ditolak | Boleh (Penuh) | Boleh (Penuh) |
| CRUD Repositori Perangkat Ajar (`teaching_materials`) | Ditolak | Boleh (Penuh) | Boleh (Penuh) |
| CRUD Program Studi (`study_programs`) | Ditolak | **Ditolak (403)** | Boleh (Penuh) |
| CRUD Fasilitas (`facilities`) | Ditolak | **Ditolak (403)** | Boleh (Penuh) |
| Pengaturan Profil Institusi (`site_settings`) | Ditolak | **Ditolak (403)** | Boleh (Penuh) |
| Manajemen Pengguna (`users`) | Ditolak | **Ditolak (403)** | Boleh (Penuh) |

Catatan: Setiap percobaan akses `editor` ke rute `/admin/users` (serta rute khusus admin lainnya) wajib menghasilkan respons HTTP **403 Forbidden**.

---

## 1.6 Skema Database (6 Tabel Utama Selain `users`)
Seluruh skema dirancang portabel antara **MySQL (lokal)** dan **PostgreSQL (Supabase)** tanpa menggunakan tipe `ENUM` native.

### 0. `users` (Tabel Bawaan Laravel + Kolom Role)
| Kolom | Tipe Data (Laravel) | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `name` | `string(120)` | Nama lengkap |
| `email` | `string(150)->unique()` | Email login |
| `password` | `string(255)` | Hash password |
| `role` | `string(20)->default('editor')` | Nilai valid: `admin`, `editor` (validasi di aplikasi) |
| `is_active` | `boolean()->default(true)` | Status aktif akun |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 1. `study_programs` (Program Studi)
| Kolom | Tipe Data (Laravel) | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `code` | `string(20)->unique()` | Kode prodi (mis. `PEND-INF`) |
| `name` | `string(150)` | Nama program studi |
| `slug` | `string(180)->unique()` | Slug URL unik |
| `degree` | `string(20)` | Jenjang (`S1`, `S2`, `PPG`) |
| `accreditation` | `string(30)->nullable()` | Predikat akreditasi (`Unggul`, `Baik Sekali`, dll.) |
| `faculty` | `string(150)` | Nama fakultas |
| `summary` | `text()` | Ringkasan singkat |
| `description` | `longText()` | Deskripsi lengkap & profil lulusan |
| `image_path` | `string(255)->nullable()` | Path gambar di Storage |
| `is_active` | `boolean()->default(true)` | Status tampil di publik |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 2. `teaching_materials` (Tabel Utama Modul Khusus: Repositori Perangkat Ajar)
| Kolom | Tipe Data (Laravel) | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `study_program_id` | `foreignId()->constrained()->cascadeOnDelete()` | Relasi ke `study_programs` |
| `user_id` | `foreignId()->nullable()->constrained()->nullOnDelete()` | Pengunggah (`users`) |
| `title` | `string(200)` | Judul perangkat ajar |
| `slug` | `string(220)->unique()` | Slug URL unik |
| `course_name` | `string(150)` | Nama mata kuliah |
| `course_code` | `string(30)->nullable()` | Kode mata kuliah |
| `author_name` | `string(120)` | Nama dosen/penyusun |
| `material_type` | `string(40)` | Nilai valid: `rps`, `modul_ajar`, `bahan_tayang`, `lkpd`, `evaluasi` |
| `academic_year` | `string(20)` | Tahun akademik (mis. `2026/2027`) |
| `semester` | `string(20)` | Nilai valid: `ganjil`, `genap` |
| `description` | `text()` | Deskripsi perangkat ajar |
| `file_path` | `string(255)` | Path berkas di Storage / Supabase Storage |
| `file_name` | `string(255)` | Nama berkas asli saat diunduh |
| `file_mime` | `string(100)` | MIME type berkas |
| `file_size` | `unsignedBigInteger()->default(0)` | Ukuran berkas dalam byte |
| `download_count` | `unsignedBigInteger()->default(0)` | Total jumlah unduhan |
| `status` | `string(20)->default('draft')` | Nilai valid: `draft`, `published` |
| `published_at` | `timestamp()->nullable()` | Waktu publikasi |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 3. `news` (Berita)
| Kolom | Tipe Data (Laravel) | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `user_id` | `foreignId()->nullable()->constrained()->nullOnDelete()` | Penulis (`users`) |
| `title` | `string(200)` | Judul berita |
| `slug` | `string(220)->unique()` | Slug URL unik |
| `excerpt` | `text()` | Ringkasan singkat |
| `content` | `longText()` | Isi lengkap berita |
| `thumbnail_path` | `string(255)->nullable()` | Path gambar sampul di Storage |
| `status` | `string(20)->default('draft')` | Nilai valid: `draft`, `published` |
| `published_at` | `timestamp()->nullable()` | Tanggal terbit |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 4. `announcements` (Pengumuman)
| Kolom | Tipe Data (Laravel) | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `user_id` | `foreignId()->nullable()->constrained()->nullOnDelete()` | Pembuat (`users`) |
| `title` | `string(200)` | Judul pengumuman |
| `slug` | `string(220)->unique()` | Slug URL unik |
| `content` | `longText()` | Isi pengumuman |
| `is_pinned` | `boolean()->default(false)` | Tampilkan di bagian atas |
| `status` | `string(20)->default('draft')` | Nilai valid: `draft`, `published` |
| `published_at` | `timestamp()->nullable()` | Tanggal terbit |
| `expires_at` | `timestamp()->nullable()` | Batas waktu pengumuman |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 5. `facilities` (Fasilitas Kampus)
| Kolom | Tipe Data (Laravel) | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `name` | `string(150)` | Nama fasilitas |
| `slug` | `string(180)->unique()` | Slug URL unik |
| `category` | `string(50)` | Kategori (`laboratorium`, `perpustakaan`, `ruang_kelas`, `olahraga`, `umum`) |
| `location` | `string(150)->nullable()` | Lokasi gedung/lantai |
| `capacity` | `unsignedInteger()->nullable()` | Kapasitas orang |
| `description` | `text()` | Deskripsi fasilitas |
| `image_path` | `string(255)->nullable()` | Path foto di Storage |
| `is_featured` | `boolean()->default(false)` | Tampilkan di beranda |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

### 6. `site_settings` (Profil Institusi: Hero, Sambutan, Visi-Misi, Footer)
| Kolom | Tipe Data (Laravel) | Keterangan |
| --- | --- | --- |
| `id` | `id()` | Primary Key |
| `key` | `string(80)->unique()` | Kunci pengaturan (mis. `hero_title`, `rector_message`, `vision`, `mission`, `footer_address`) |
| `label` | `string(120)` | Label tampilan di form admin |
| `value` | `longText()->nullable()` | Nilai teks/konten |
| `type` | `string(20)->default('text')` | Tipe input (`text`, `textarea`, `image`) |
| `timestamps` | `timestamps()` | `created_at`, `updated_at` |

---

## 1.7 Kriteria Selesai (Definition of Done)
Proyek dinyatakan selesai apabila seluruh poin berikut terpenuhi:
1. Dokumen `docs/PRD.md`, `AGENTS.md`, dan `docs/prompt-desain.md` tersusun lengkap serta sinkron dengan implementasi.
2. Desain antarmuka selesai dibuat di Google Stitch (minimal 2 kali revisi) dan diekspor melalui MCP Stitch ke folder `design/`.
3. Seluruh halaman publik (Hero, Sambutan, Visi-Misi, Program Studi, Fasilitas, Berita, Pengumuman, Footer, dan Repositori Perangkat Ajar) berjalan responsif dan rapi pada **360 px** dan **1366 px**.
4. Modul khusus `teaching_materials` berfungsi penuh di sisi publik (pencarian, filter, detail slug unik, unduhan file, kenaikan `download_count`) dan di sisi admin (CRUD lengkap dengan upload file tervalidasi).
5. Sistem autentikasi dan RBAC (`admin` & `editor`) berjalan sesuai matriks; akses `editor` ke manajemen pengguna mengembalikan **HTTP 403**.
6. Validasi server-side, paginasi, dan slug unik aktif di seluruh modul konten publik.
7. Minimal **5 feature test** lulus melalui `php artisan test`, termasuk pengujian status **403** untuk role `editor` pada manajemen pengguna.
8. Database berhasil dimigrasikan dari MySQL lokal ke **PostgreSQL Supabase** (`php artisan migrate --seed` sukses tanpa error), Data API Supabase dinonaktifkan, dan seluruh media/berkas tersimpan di **Supabase Storage**.
9. Aplikasi aktif dan dapat diakses publik di **Vercel** (fitur publik & admin berjalan normal), serta repositori GitHub bebas dari file `.env`, password, atau API key.
