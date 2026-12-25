# Deployment Vercel + Supabase

Dokumen ini melengkapi file scaffold yang sudah ada di repo:
`vercel.json`, `api/index.php`, `.vercelignore`, `bootstrap/app.php` (trusted proxy),
`routes/web.php` (throttle login), `database/seeders/ProductionAdminSeeder.php`,
dan template env di `.env.example`.

## 1. File yang sudah disiapkan

| File | Fungsi |
| --- | --- |
| `vercel.json` | Runtime `vercel-php@0.8.0` (PHP 8.4), build `npm run build`, output `public`, `routes` eksplisit untuk aset statis (`/build`, `/images`, `favicon.ico`, `robots.txt`) dan semua rute lain (termasuk `/`) ke `/api/index.php`. |
| `api/index.php` | Entrypoint serverless Laravel; mengarahkan `bootstrap/cache` (`APP_*_CACHE`), `VIEW_COMPILED_PATH`, dan `storage` ke `/tmp`. |
| `.vercelignore` | Menghindari upload `.env`, `vendor`, `node_modules`, `tests`, log. |
| `bootstrap/app.php` | `trustProxies(at: '*')` agar HTTPS Vercel dikenali Laravel. |
| `routes/web.php` | `POST /login` dibatasi `throttle:10,1`. |
| `database/seeders/ProductionAdminSeeder.php` | Membuat akun admin dari env `ADMIN_*`; menolak password < 12 karakter. |
| `.env.example` | Template env lokal + placeholder produksi Vercel/Supabase. |

## 2. Konfigurasi manual di Supabase

1. Buat project Supabase; catat region, project ref, database password.
2. **Database → Connection pooling**
   - Runtime Vercel: transaction pooler port `6543`, user `postgres.<project-ref>`, host `aws-0-<region>.pooler.supabase.com`, database `postgres`.
   - Migration: session pooler/direct port `5432`.
3. **Storage**
   - Buat bucket `media` (public jika memakai `Media::url()` dengan `AWS_URL`).
   - Buat S3 access key/secret di Storage Settings.
   - Endpoint S3: `https://<project-ref>.supabase.co/storage/v1/s3`; path-style `true`.
4. **Data API / PostgREST**: nonaktifkan (wajib sesuai `AGENTS.md`). Jika tetap aktif, pasang RLS deny-all.
5. **Keamanan**: jangan pernah menaruh `service_role` key atau secret S3 di frontend/`VITE_*`.

## 3. Environment Variables di Vercel

Set di Project → Settings → Environment Variables (Production, tandai sensitive):

```dotenv
APP_NAME="Universitas Pendidikan Nusantara"
APP_ENV=production
APP_KEY=base64:...                 # hasil: php artisan key:generate --show
APP_DEBUG=false
APP_URL=https://<domain-vercel>
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync
LOG_CHANNEL=stderr
VIEW_COMPILED_PATH=/tmp/views
DB_CONNECTION=pgsql
DB_SSLMODE=require
DB_HOST=aws-0-<region>.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.<project-ref>
DB_PASSWORD=<password-database>
FILESYSTEM_DISK=s3
UPLOADS_DISK=s3
AWS_ACCESS_KEY_ID=<storage-access-key>
AWS_SECRET_ACCESS_KEY=<storage-secret-key>
AWS_DEFAULT_REGION=<region>
AWS_BUCKET=media
AWS_ENDPOINT=https://<project-ref>.supabase.co/storage/v1/s3
AWS_URL=https://<project-ref>.supabase.co/storage/v1/object/public/media
AWS_USE_PATH_STYLE_ENDPOINT=true
```

Opsional di `vercel.json`/Project Settings: pilih region function terdekat Supabase (mis. `sin1`) agar latensi DB rendah.

## 4. Migrasi & data awal

Template siap-import untuk dashboard Vercel ada di `.env.vercel.example`.
Salin ke `.env.production` (sudah di-gitignore), isi semua `REPLACE_WITH_*`,
lalu Vercel Dashboard → Project → Settings → Environment Variables → Import `.env`.
Jangan commit file berisi kredensial asli.

Jalankan dari lokal/CI dengan env database Supabase (port `5432` untuk migrasi):

Jalankan dari lokal/CI dengan env database Supabase (port `5432` untuk migrasi):

```bash
php artisan migrate --force
ADMIN_NAME="Administrator" ADMIN_EMAIL="admin@domain.ac.id" ADMIN_PASSWORD="<password-kuat>" \
  php artisan db:seed --class=ProductionAdminSeeder --force
```

Jangan jalankan `DatabaseSeeder` di produksi karena berisi akun demo dan password lemah.

## 5. Deploy Vercel

1. Import repo GitHub di Vercel; root directory = root repo.
2. Pastikan build command `npm run build` (sudah di `vercel.json`); `vercel-php` menjalankan Composer untuk `composer.json`.
3. Isi semua env di atas sebelum deploy pertama.
4. Deploy lalu uji:
   - `/` dan `/up` merespons 200.
   - Login admin/editor, logout, RBAC editor 403 di `/admin/users`.
   - Upload perangkat ajar → tersimpan di Supabase Storage → unduh menaikkan `download_count`.
   - Upload gambar berita/fasilitas/foto rektor tampil via `AWS_URL`.
   - Filter/pagination publik & admin.
   - Cek visual 360px dan 1366px.

## 6. Batasan penting

- **Request body Vercel Functions maksimal 4,5 MB**, sedangkan validasi file sudah diturunkan ke `max:4096` (4 MB) dan `api/php.ini` membatasi `upload_max_filesize=4M` / `post_max_size=5M`. File > 4 MB ditolak validasi Laravel; body > 4,5 MB ditolak platform Vercel sebelum mencapai Laravel.
- Filesystem Vercel read-only. Semua upload wajib ke Supabase (`UPLOADS_DISK=s3`); `storage:link` dan disk lokal tidak dipakai di produksi.
- Tidak ada queue worker persisten di Vercel; gunakan `QUEUE_CONNECTION=sync` atau cron eksternal.
- `config:cache`/`route:cache` di runtime tidak bisa menulis ke project; jika ingin cache, arahkan path cache ke `/tmp` atau prebuild di CI dengan env yang sama.
