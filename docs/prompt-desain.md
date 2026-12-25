# Prompt Desain Google Stitch & Log Revisi — Portal Universitas Pendidikan

Dokumen ini memuat panduan identitas visual, prompt terstruktur untuk **Google Stitch** dengan target **Desktop 1366 px** dan **Mobile 360 px**, serta tabel log revisi desain minimal dua kali iterasi sesuai kebutuhan dokumentasi proyek.

---

## 3.1 Panduan Sistem Desain (Design System)
* **Tema Visual:** Akademik Modern, Kredibel, dan Ramah Pendidik (*Clean Educational Editorial*).
* **Palet Warna:**
  * Primary (Navy Akademik): `#0F2A4A`
  * Primary Hover / Secondary Blue: `#1D4E89`
  * Accent (Emas Edukatif): `#D97706` (soft background badge: `#FEF3C7`)
  * Surface / Background: `#FFFFFF` dan `#F8FAFC`
  * Border Halus: `#E2E8F0`
  * Text Primary: `#0F172A` | Text Muted: `#475569`
  * Status Badges: Published (`#DCFCE7` / `#166534`), Draft (`#F1F5F9` / `#475569`), File PDF (`#FEE2E2` / `#991B1B`), DOCX (`#DBEAFE` / `#1E40AF`), PPTX (`#FFEDD5` / `#9A3412`).
* **Tipografi:**
  * Heading: `Plus Jakarta Sans` (SemiBold / Bold)
  * Body & UI: `Inter` (Regular / Medium)
* **Target Viewport & Grid:**
  * **Desktop `1366px`:** Container `max-w-7xl` (`1280px`), 12-column grid, padding horizontal `32px`, navbar horizontal satu baris.
  * **Mobile `360px`:** 1-column stack, padding horizontal `16px`, hamburger menu drawer, ukuran target sentuh tombol minimal `44px`, nol *horizontal overflow*.

---

## 3.2 Prompt Terstruktur untuk Google Stitch

### Prompt 1 — Halaman Beranda Publik (Desktop `1366px` & Mobile `360px`)
> **Instruction to Google Stitch:**
> Design a modern, authoritative, and clean web portal homepage for an Indonesian **Education University ("Universitas Pendidikan Nusantara")** in Bahasa Indonesia. Provide responsive layouts specifically optimized for **Desktop (1366px width)** and **Mobile (360px width)** using a clean Tailwind CSS aesthetic.
>
> **Visual Style:** Primary academic navy (`#0F2A4A`), educational gold accent (`#D97706`), crisp white and slate-50 (`#F8FAFC`) backgrounds, subtle borders (`#E2E8F0`), `Plus Jakarta Sans` headings, and `Inter` body text. Avoid clutter and keep generous whitespace.
>
> **Sections in exact order:**
> 1. **Top Navigation Bar:** University crest/logo + name on the left; menu links (`Beranda`, `Profil`, `Program Studi`, `Perangkat Ajar`, `Berita`, `Pengumuman`, `Fasilitas`) in the center; highlighted button `Login Admin` on the right. On 360px mobile, collapse links into a clean hamburger menu button.
> 2. **Hero Section:** High-clarity educational campus banner with subtle dark navy gradient overlay, headline *"Mencetak Pendidik Unggul dan Inovatif untuk Masa Depan Bangsa"*, concise subtitle, and two CTA buttons: primary gold button *"Jelajahi Perangkat Ajar"* and secondary outline button *"Lihat Program Studi"*. Include a compact 3-item trust stat strip (e.g., `18 Program Studi`, `1.200+ Perangkat Ajar`, `Akreditasi Unggul`).
> 3. **Sambutan Rektor & Visi-Misi Ringkas:** 2-column layout on 1366px (stacked on 360px) featuring Rector's portrait with subtle gold border accent on the left, welcoming quote, rector's name & title, and a clean "Visi & Misi" summary card with a *"Selengkapnya"* link.
> 4. **Sorotan Repositori Perangkat Ajar (Featured Special Module):** Section header with *"Lihat Semua Repositori →"*. Display 3 clean cards in a row on desktop (1-column stack on 360px). Each card shows: material type badge (`RPS`, `Modul Ajar`, `Bahan Tayang`), file format pill (`PDF`, `DOCX`, `PPTX`), title, course name & study program, author name, download counter icon (`245 unduhan`), and a clear *"Unduh"* button + *"Detail"* link.
> 5. **Program Studi:** 4-column grid on desktop (1-column on mobile) displaying Education study programs (e.g., *Pendidikan Informatika*, *PGSD*, *Pendidikan Matematika*, *Pendidikan Bahasa Inggris*) with degree badge (`S1`) and accreditation tag (`Unggul`).
> 6. **Berita & Pengumuman Terbaru:** Asymmetric 2-column layout on 1366px (stacked on 360px): left side (8 cols) shows 3 latest news cards with thumbnails and dates; right side (4 cols) shows a vertical list of 4 announcements with date badges and a *"Penting"* pin indicator.
> 7. **Fasilitas Kampus:** 3-column photo cards (*Laboratorium Microteaching*, *Perpustakaan Digital*, *Lab Komputer Pendidikan*) with short caption and location badge.
> 8. **Footer:** Deep navy (`#0F2A4A`) 4-column footer on desktop (stacked on mobile) with university identity, quick links, contact info, and copyright line.

### Prompt 2 — Halaman Modul Khusus: Repositori Perangkat Ajar — Daftar & Filter (`1366px` & `360px`)
> **Instruction to Google Stitch:**
> Design the public **Repositori Perangkat Ajar** (Teaching Materials Repository) catalog page for **Universitas Pendidikan Nusantara** in Bahasa Indonesia, matching the exact design system (`#0F2A4A` navy, `#D97706` gold accent, `#F8FAFC` background, `Plus Jakarta Sans` + `Inter`). Optimize strictly for **Desktop (1366px)** and **Mobile (360px)**.
>
> **Page Structure:**
> 1. **Compact Page Header:** Breadcrumb (`Beranda / Perangkat Ajar`), page title *"Repositori Perangkat Ajar"*, short description explaining open access for RPS, teaching modules, slides, worksheets, and assessments, plus total available materials badge.
> 2. **Search & Filter Bar (Sticky-friendly card):** On 1366px, horizontal bar containing a search input (*"Cari judul, mata kuliah, atau dosen..."*), dropdown *"Program Studi"*, dropdown *"Jenis Perangkat"*, dropdown *"Semester"*, and buttons *"Terapkan"* and *"Reset"*. On 360px mobile, show search bar full-width with a collapsible *"Filter"* toggle button so controls never overflow horizontally.
> 3. **Repository List / Grid:** Clean 2-column card layout or structured list rows on 1366px (single column on 360px). Each item clearly displays:
>    - Top badges: `material_type` (e.g., `RPS`, `Modul Ajar`, `LKPD`) + `study_program` name.
>    - Bold title (clickable to detail page) and 2-line description excerpt.
>    - Metadata row with small crisp icons: Course name (`Mata Kuliah`), Author (`Dosen Penyusun`), Academic Year (`2026/2027 - Ganjil`), File info (`PDF • 2.4 MB`), and Download count (`312 unduhan`).
>    - Action footer: secondary button *"Lihat Detail"* and prominent primary button *"Unduh Berkas"* with download icon.
> 4. **Pagination Bar:** Centered accessible pagination (`Sebelumnya`, `1`, `2`, `3`, `Berikutnya`) showing *"Menampilkan 1–10 dari 48 perangkat ajar"*.
> 5. **Consistent Header & Footer** from the homepage.

### Prompt 3 — Halaman Detail Perangkat Ajar (`1366px` & `360px`)
> **Instruction to Google Stitch:**
> Design the **Detail Perangkat Ajar** page for **Universitas Pendidikan Nusantara** in Bahasa Indonesia for **Desktop (1366px)** and **Mobile (360px)** using the established navy/gold academic design system.
>
> **Page Structure:**
> 1. **Breadcrumb:** `Beranda / Perangkat Ajar / [Judul Perangkat Ajar]`.
> 2. **Main 2-Column Layout on 1366px (8 cols main content + 4 cols sticky download card; stacked with download card placed high on 360px mobile):**
>    - **Left Column (Detail Info):** Type badge (`RPS`) + Study Program badge (`S1 Pendidikan Informatika`), H1 title, full structured description of learning outcomes/usage notes, and a clean key-value metadata table (`Kode & Mata Kuliah`, `Dosen Penyusun`, `Tahun Akademik & Semester`, `Tanggal Publikasi`).
>    - **Right Column (Download Action Card):** Prominent card with file icon (`PDF`), original file name, file size (`2.4 MB`), live download counter highlight (`312 kali diunduh`), large full-width primary gold/navy CTA button *"Unduh Perangkat Ajar"*, and subtle academic license/attribution note.
> 3. **Related Materials Section:** 3 compact cards below showing other teaching materials from the same study program.

### Prompt 4 — Panel Admin: Dashboard & CRUD Repositori Perangkat Ajar (`1366px` & `360px`)
> **Instruction to Google Stitch:**
> Design the **Admin Panel** for **Universitas Pendidikan Nusantara** in Bahasa Indonesia for **Desktop (1366px)** and **Mobile (360px)** with consistent `#0F2A4A` navy sidebar and `#F8FAFC` light workspace.
>
> **Provide two key admin screens:**
> 1. **Dashboard Admin:** Fixed left sidebar (`240px` on 1366px, slide-over drawer on 360px) with grouped navigation (`Dashboard`, `Berita`, `Pengumuman`, `Perangkat Ajar`, `Program Studi`, `Fasilitas`, `Pengaturan Profil`, `Manajemen Pengguna`) and logged-in user role pill (`Admin` / `Editor`). Main area displays 4 KPI stat cards (Total Perangkat Ajar, Total Unduhan, Total Berita, Total Program Studi) and a clean table of *"5 Perangkat Ajar Terpopuler"*.
> 2. **Manajemen Perangkat Ajar (CRUD Table & Form):** Top header with title *"Kelola Perangkat Ajar"* and primary button *"+ Tambah Perangkat Ajar"*. Filter bar (search + status `Semua / Published / Draft`). Clean responsive table (horizontally scrollable wrapper or stacked cards on 360px) showing Title & Course, Study Program, File Type & Size, Download Count, Status badge, and Action buttons (`Edit`, `Hapus`). Include a clean form view showing text inputs, select dropdowns, and a clear drag-and-drop file upload box stating *"Format: PDF, DOCX, PPTX, ZIP (Maks. 10 MB)"*.

---

## 3.3 Tabel Log Revisi Desain Google Stitch (Minimal 2 Kali Revisi)

*(Gunakan tabel ini untuk mencatat iterasi aktual saat menjalankan prompt di Google Stitch, lalu perbarui tanggal dan lampirkan tangkapan layar tiap revisi di folder `docs/`.)*

| Versi | Tanggal | Halaman & Viewport | Masalah / Evaluasi Desain Sebelumnya | Ringkasan Prompt Revisi di Google Stitch | Hasil Perbaikan | Bukti Tangkapan Layar |
| :---: | --- | --- | --- | --- | --- | --- |
| **v1.0** | *[Isi tanggal, mis. 26 Des 2026]* | Semua halaman (`1366px` & `360px`) | Generasi awal dari prompt dasar: kartu perangkat ajar terlalu padat, tombol unduh kurang kontras, dan bar filter repositori memanjang melewati lebar `360px`. | *(Baseline awal dari Prompt 1–4)* | Kerangka tata letak dasar, palet warna navy-emas, dan struktur navigasi terbentuk. | `docs/screenshots/stitch-v1-home.png`, `stitch-v1-repo.png` |
| **v1.1 (Revisi 1)** | *[Isi tanggal, mis. 26 Des 2026]* | Repositori Perangkat Ajar & Detail (`360px` & `1366px`) | Pada lebar `360px`, dropdown filter berjejer horizontal sehingga menyebabkan *horizontal scroll*, metadata file sulit dipindai, dan jumlah unduhan kurang terlihat. | *"Revise the Teaching Materials Repository page for 360px mobile: collapse Study Program, Material Type, and Semester dropdowns into an expandable 'Filter' panel below a full-width search bar. Increase visual hierarchy on each card by placing file format pill (PDF/DOCX) and download counter in a distinct metadata strip, and make the 'Unduh Berkas' button full-width on mobile with 44px height."* | Filter mobile rapi tanpa *horizontal overflow*, kartu perangkat ajar jauh lebih mudah dibaca, dan tombol unduh memiliki kontras serta ukuran sentuh ideal. | `docs/screenshots/stitch-v2-repo-360.png`, `stitch-v2-detail.png` |
| **v1.2 (Revisi 2)** | *[Isi tanggal, mis. 27 Des 2026]* | Beranda & Panel Admin CRUD (`1366px` & `360px`) | Pada beranda `1366px`, bagian Berita dan Pengumuman kurang seimbang secara tinggi kartu; di panel admin, tombol aksi tabel (`Edit`/`Hapus`) dan badge role (`Admin`/`Editor`) kurang jelas perbedaannya. | *"Refine the Homepage news and announcements section into an aligned 8/4 grid with consistent card heights and clear 'Penting' badge on pinned announcements. On the Admin CRUD page for Teaching Materials, add a visible role badge in the topbar, distinct color-coded status pills (Published green, Draft gray), clear download count column, and a responsive table container with stacked action buttons on 360px."* | Hierarki informasi beranda seimbang, seluruh elemen portal dasar (hero hingga footer) konsisten dengan PRD, dan tabel admin siap diekspor ke folder `design/` via MCP Stitch. | `docs/screenshots/stitch-v3-home-1366.png`, `stitch-v3-admin.png` |
