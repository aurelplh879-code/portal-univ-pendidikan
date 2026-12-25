# AGENTS.md — Panduan Kerja Agen Pengembang (Portal Universitas Pendidikan)

Dokumen ini adalah aturan wajib bagi seluruh agen AI (OpenCode / Antigravity IDE) saat menghasilkan, memodifikasi, atau menguji kode pada proyek ini.

## 1. Ringkasan Proyek & Referensi Wajib
* **Institusi:** Universitas Pendidikan.
* **Modul Khusus:** Repositori Perangkat Ajar dengan Unduhan (tabel `teaching_materials`).
* **Sumber Kebenaran Fungsional:** `docs/PRD.md`.
* **Referensi Visual:** Berkas hasil ekspor Google Stitch di folder `design/`.
* Selalu baca `docs/PRD.md` sebelum membuat migration, controller, atau view baru.

## 2. Stack Teknologi Wajib (Dilarang Menyimpang)
* **Backend:** Laravel 13 (PHP 8.3+), Eloquent ORM, Form Request Validation, Blade Templating.
* **Frontend:** Blade Components (`resources/views/components/`), Tailwind CSS, dan Alpine.js (hanya untuk interaktivitas UI ringan seperti drawer navigasi mobile, dropdown filter, alert dismiss, dan modal konfirmasi hapus).
* **Dilarang:** Menambahkan framework SPA (React, Vue, Inertia, Livewire) atau library CSS tambahan yang berkonflik dengan Tailwind CSS.
* **Database:** MySQL untuk pengembangan lokal, lalu **PostgreSQL di Supabase** untuk produksi.
* **Storage & Hosting:** Supabase Storage (driver S3-compatible / disk yang dikonfigurasi lewat `.env`) dan Vercel untuk produksi.

## 3. Aturan Portabilitas Database (MySQL -> PostgreSQL)
Setiap berkas di `database/migrations/`, `app/Models/`, dan `app/Http/Controllers/` wajib mematuhi aturan berikut agar migrasi ke PostgreSQL Supabase berjalan tanpa modifikasi ulang:
1. **DILARANG menggunakan `$table->enum(...)` di migration.**
   * Ganti semua kolom enumerasi (`users.role`, `teaching_materials.material_type`, `teaching_materials.semester`, `status`, `facilities.category`) dengan `$table->string('kolom', 40)`.
   * Tegakkan nilai yang diizinkan menggunakan konstanta/PHP Backed Enum di Model dan aturan `Rule::in(...)` pada Form Request.
2. **Tipe Boolean:** Selalu gunakan `$table->boolean('is_active')->default(true)` (jangan gunakan `tinyInteger(1)`).
3. **Hindari Raw SQL Spesifik MySQL:**
   * Jangan gunakan `IFNULL`, `DATE_FORMAT`, `REGEXP`, `RAND()`, atau `GROUP BY` non-strict.
   * Untuk pencarian *case-insensitive* yang aman di MySQL dan PostgreSQL, gunakan query builder dengan normalisasi huruf kecil:
     ```php
     $query->whereRaw('LOWER(title) LIKE ?', ['%' . mb_strtolower($search) . '%']);
     ```
4. **Urutan Kolom:** Jangan bergantung pada `->after('kolom')` pada migration perubahan tabel karena PostgreSQL mengabaikan klausa tersebut.
5. **Foreign Key & Index:** Selalu definisikan `constrained()->cascadeOnDelete()` atau `constrained()->nullOnDelete()` secara eksplisit, serta tambahkan indeks pada kolom filter utama (`status`, `material_type`, `study_program_id`).
6. **Slug Unik:** Setiap konten publik (`study_programs`, `teaching_materials`, `news`, `announcements`, `facilities`) wajib memiliki kolom `slug` dengan constraint `->unique()` dan generator slug yang menangani duplikasi (mis. menambahkan akhiran `-2`, `-3`, atau suffix acak singkat).

## 4. Aturan Autentikasi & RBAC (Wajib 403 untuk Editor)
* Hanya terdapat dua role: `admin` dan `editor` (disimpan pada `users.role`).
* Buat middleware role eksplisit (mis. `App\Http\Middleware\EnsureUserHasRole`, didaftarkan sebagai alias `'role'` di `bootstrap/app.php`).
* **Perilaku Wajib saat Akses Ditolak:**
  * Jika pengguna belum login (`guest`), arahkan ke halaman `/login`.
  * Jika pengguna sudah login tetapi role tidak memenuhi syarat (terutama **`editor` mengakses `/admin/users*`**, `/admin/study-programs*`, `/admin/facilities*`, atau `/admin/settings*`), **WAJIB hentikan dengan `abort(403)` (HTTP 403 Forbidden)**. Dilarang mengalihkan ke dashboard dengan HTTP 302.
* Cakupan akses `editor`:
  * Diizinkan: `/admin/dashboard`, `/admin/news*`, `/admin/announcements*`, `/admin/teaching-materials*`.
  * Ditolak (403): `/admin/users*`, `/admin/study-programs*`, `/admin/facilities*`, `/admin/settings*`.
* Lindungi rute mutasi dengan `@csrf`, metode HTTP semantik (`PUT`/`PATCH`/`DELETE`), dan `$fillable` eksplisit di setiap Model.

## 5. Aturan Modul Khusus (`teaching_materials`) & Storage
* **Validasi Upload Server-Side:** Gunakan Form Request khusus (`StoreTeachingMaterialRequest`, `UpdateTeachingMaterialRequest`). Izinkan hanya ekstensi/MIME dokumen ajar (`pdf,docx,pptx,zip`) dengan batas ukuran jelas (`max:4096` / 4 MB, menyesuaikan limit body Vercel Functions).
* **Abstraksi Storage:** Selalu gunakan `Storage::disk(config('filesystems.uploads_disk', 'public'))` (jangan gunakan `move_uploaded_file` atau path `public_path()` langsung) agar perpindahan dari disk lokal ke Supabase Storage cukup lewat variabel `.env`.
* **Endpoint Unduh Publik (`/perangkat-ajar/{teachingMaterial:slug}/download`):**
  * Hanya izinkan pengunduhan jika `status === 'published'`; jika `draft`, kembalikan `404`.
  * Pastikan berkas ada di Storage sebelum diunduh (jika tidak ada, kembalikan `404` yang rapi).
  * Gunakan `$teachingMaterial->increment('download_count')` sebelum mengembalikan respons unduhan (`Storage::disk(...)->download(...)` atau temporary/signed URL untuk disk S3/Supabase).
* **Pembersihan Berkas:** Saat file diganti pada proses update atau record dihapus, hapus berkas lama di Storage agar tidak meninggalkan *orphan file*.

## 6. Aturan UI, Responsivitas, & Keamanan
* **Viewport Target:** Setiap halaman publik dan admin wajib rapi tanpa overflow horizontal pada lebar **360 px** dan **1366 px**.
* **Paginasi:** Semua daftar konten publik dan tabel admin wajib menggunakan `->paginate(...)` dengan `->withQueryString()` saat filter/pencarian aktif.
* **Keamanan Rahasia:** Dilarang keras memasukkan `.env`, kredensial database, `SUPABASE_SERVICE_ROLE_KEY`, API key Stitch, atau password nyata ke dalam kode maupun riwayat commit Git. Gunakan `.env.example` dengan nilai placeholder.
* **Supabase Production:** Pastikan Supabase Data API (PostgREST) dalam keadaan **nonaktif** karena seluruh akses data melalui backend Laravel.

## 7. Checklist Wajib `php artisan test`
Agen **tidak boleh** menyatakan tugas backend selesai sebelum seluruh perintah verifikasi dan minimal **5 Feature Test** berikut berjalan hijau (`PASS`):

### Daftar Minimal Feature Test Wajib (`tests/Feature/`)
- [ ] **Test 1 — RBAC 403 Editor pada Manajemen Pengguna (`UserManagementAccessTest`):**
  - User dengan role `editor` mengakses `GET /admin/users`, `POST /admin/users`, `GET /admin/users/{user}/edit`, `PUT /admin/users/{user}`, dan `DELETE /admin/users/{user}` seluruhnya menerima respons **HTTP 403**.
  - User dengan role `admin` berhasil mengakses dan mengelola pengguna (HTTP 200 / 302).
- [ ] **Test 2 — Proteksi Guest (`AdminAuthTest`):**
  - Pengunjung tanpa login mengakses `/admin/dashboard` dan `/admin/teaching-materials` diarahkan ke `/login`.
  - User `admin` dan `editor` berhasil login dengan kredensial valid dan gagal dengan kredensial salah.
- [ ] **Test 3 — Publik Repositori Perangkat Ajar & Unduhan (`PublicTeachingMaterialTest`):**
  - Halaman `/perangkat-ajar` hanya menampilkan perangkat ajar berstatus `published` dan mendukung filter prodi/jenis/pencarian.
  - Akses `/perangkat-ajar/{slug}/download` pada item `published` berhasil mengembalikan file (HTTP 200 / download header) dan menaikkan `download_count` dari `0` menjadi `1`.
  - Akses detail/unduhan pada item berstatus `draft` mengembalikan **HTTP 404**.
- [ ] **Test 4 — CRUD Admin/Editor & Validasi `teaching_materials` (`TeachingMaterialCrudTest`):**
  - `editor` dan `admin` dapat membuat, mengubah, dan menghapus `teaching_materials` dengan `Storage::fake(...)` dan `UploadedFile::fake()->create('rps-algoritma.pdf', 500, 'application/pdf')`.
  - Upload file ilegal (mis. `.exe` atau `.php`) atau field wajib kosong ditolak validasi server-side (HTTP 302 dengan session errors).
  - Pembuatan dua judul identik menghasilkan `slug` unik berbeda tanpa error duplikasi.
- [ ] **Test 5 — Halaman Publik & Paginasi Portal (`PublicPortalTest`):**
  - Halaman beranda (`/`), profil, program studi, fasilitas, berita, dan pengumuman merespons HTTP 200.
  - Detail berita (`/berita/{slug}`) menampilkan konten sesuai slug unik dan daftar berita membatasi item per halaman (paginasi aktif).
- [ ] **Test 6 (Disarankan) — Pembatasan Editor pada Master Data (`EditorScopeRestrictionTest`):**
  - `editor` dapat membuat berita & pengumuman, tetapi menerima **HTTP 403** saat mencoba mengakses `/admin/study-programs` atau `/admin/settings`.

### Perintah Verifikasi Sebelum Commit
```bash
# 1. Pastikan tidak ada penggunaan $table->enum di migration
grep -rn "->enum(" database/migrations/ || echo "OK: Tidak ada native ENUM"

# 2. Pastikan migration dan seeder bersih dari awal
php artisan migrate:fresh --seed

# 3. Jalankan seluruh suite pengujian
php artisan test

# 4. Pastikan aset Tailwind/Alpine terkompilasi tanpa error
npm run build
```
