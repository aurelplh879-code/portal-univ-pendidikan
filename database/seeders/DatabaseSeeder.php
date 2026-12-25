<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@univ.ac.id'],
            ['name' => 'Admin Universitas', 'password' => Hash::make('password'), 'role' => UserRole::Admin->value, 'is_active' => true],
        );
        $editor = User::updateOrCreate(
            ['email' => 'editor@univ.ac.id'],
            ['name' => 'Editor Humas', 'password' => Hash::make('password'), 'role' => UserRole::Editor->value, 'is_active' => true],
        );

        $settings = [
            ['hero_title', 'Ruang Belajar Pendidik Nusantara', 'text', 'Mencetak pendidik profesional, kreatif, dan berkarakter untuk pendidikan Indonesia.'],
            ['hero_subtitle', 'Universitas Pendidikan Nusantara', 'text', 'Portal informasi resmi dan repositori perangkat ajar terbuka untuk mahasiswa, dosen, dan guru mitra.'],
            ['hero_cta_text', 'Jelajahi Repositori', 'text', 'Lihat Perangkat Ajar'],
            ['rector_name', 'Dr. H. Ahmad Fauzi, M.Pd.', 'text', 'Dr. H. Ahmad Fauzi, M.Pd.'],
            ['rector_title', 'Rektor Universitas Pendidikan Nusantara', 'text', 'Rektor Universitas Pendidikan Nusantara'],
            ['rector_message', 'Sambutan Rektor', 'textarea', 'Assalamu\'alaikum warahmatullahi wabarakatuh. Selamat datang di portal resmi Universitas Pendidikan Nusantara. Kami berkomitmen menghadirkan pembelajaran yang bermakna, inklusif, dan berdaya guna bagi masa depan pendidikan Indonesia.'],
            ['rector_photo', 'Foto Rektor', 'image', null],
            ['vision', 'Visi', 'textarea', 'Menjadi universitas pendidikan unggul yang melahirkan pendidik inovatif, berkarakter, dan berdaya saing global pada tahun 2035.'],
            ['mission', 'Misi', 'textarea', "1. Menyelenggarakan pendidikan keguruan yang berkualitas.\n2. Mengembangkan penelitian dan inovasi pembelajaran.\n3. Melaksanakan pengabdian kepada masyarakat secara kolaboratif."],
            ['footer_address', 'Alamat Kampus', 'text', 'Jl. Pendidikan No. 45, Kota Nusantara'],
            ['footer_phone', 'Telepon', 'text', '(021) 555-0123'],
            ['footer_email', 'Email', 'text', 'info@univ.ac.id'],
            ['footer_copyright', 'Hak Cipta', 'text', 'Universitas Pendidikan Nusantara'],
        ];
        foreach ($settings as [$key, $label, $type, $value]) {
            SiteSetting::updateOrCreate(['key' => $key], ['label' => $label, 'type' => $type, 'value' => $value]);
        }

        if (StudyProgram::count() > 0) {
            return;
        }

        $programs = collect([
            ['code' => 'PEND-INF', 'name' => 'Pendidikan Informatika', 'degree' => 'S1', 'accreditation' => 'Unggul', 'faculty' => 'Fakultas Pendidikan Teknologi', 'summary' => 'Mendidik calon guru informatika yang melek teknologi dan berkarakter.', 'description' => 'Program Studi Pendidikan Informatika menyiapkan guru informatika yang profesional serta mampu merancang pembelajaran berbasis teknologi.'],
            ['code' => 'PGSD', 'name' => 'Pendidikan Guru Sekolah Dasar', 'degree' => 'S1', 'accreditation' => 'Unggul', 'faculty' => 'Fakultas Ilmu Pendidikan', 'summary' => 'Menyiapkan guru sekolah dasar yang kreatif dan berdedikasi.', 'description' => 'Program Studi PGSD memfokuskan pengembangan kompetensi pedagogik, literasi, dan numerasi bagi calon guru sekolah dasar.'],
            ['code' => 'PEND-MAT', 'name' => 'Pendidikan Matematika', 'degree' => 'S1', 'accreditation' => 'Baik Sekali', 'faculty' => 'Fakultas Pendidikan MIPA', 'summary' => 'Membentuk guru matematika yang analitis dan inovatif.', 'description' => 'Program Studi Pendidikan Matematika mengembangkan kemampuan berpikir logis dan pembelajaran matematika yang menyenangkan.'],
            ['code' => 'PEND-BIND', 'name' => 'Pendidikan Bahasa Indonesia', 'degree' => 'S1', 'accreditation' => 'Baik Sekali', 'faculty' => 'Fakultas Bahasa dan Seni', 'summary' => 'Mengembangkan pendidik bahasa dan sastra yang komunikatif.', 'description' => 'Program Studi Pendidikan Bahasa Indonesia mendidik calon guru yang mahir berbahasa dan menginspirasi literasi siswa.'],
        ])->map(fn (array $data) => StudyProgram::create($data + ['is_active' => true]));

        $disk = config('filesystems.uploads_disk', 'public');

        $materials = [
            ['Pendidikan Informatika', 'RPS Algoritma dan Pemrograman', 'Algoritma dan Pemrograman', 'INF101', 'Dr. Rina Wijaya', 'rps', 'ganjil', 'Rencana pembelajaran semester untuk mata kuliah algoritma dan pemrograman.'],
            ['Pendidikan Informatika', 'Modul Ajar Basis Data', 'Basis Data', 'INF204', 'Dr. Rina Wijaya', 'modul_ajar', 'genap', 'Modul ajar basis data relasional dengan studi kasus sekolah.'],
            ['Pendidikan Guru Sekolah Dasar', 'Bahan Tayang Pembelajaran Tematik', 'Pembelajaran Tematik', 'PGSD301', 'Dewi Lestari, M.Pd.', 'bahan_tayang', 'ganjil', 'Bahan tayang untuk pembelajaran tematik kelas rendah.'],
            ['Pendidikan Matematika', 'LKPD Geometri Dasar', 'Geometri Dasar', 'MAT202', 'Budi Santoso, M.Pd.', 'lkpd', 'genap', 'Lembar kerja peserta didik untuk materi geometri dasar.'],
            ['Pendidikan Bahasa Indonesia', 'Instrumen Evaluasi Membaca', 'Evaluasi Pembelajaran Bahasa', 'BIN210', 'Siti Aminah, M.Pd.', 'evaluasi', 'ganjil', 'Instrumen evaluasi kemampuan membaca pemahaman siswa.'],
            ['Pendidikan Guru Sekolah Dasar', 'Modul Ajar Literasi Numerasi', 'Literasi Numerasi', 'PGSD205', 'Dewi Lestari, M.Pd.', 'modul_ajar', 'ganjil', 'Modul ajar literasi numerasi untuk kelas IV sekolah dasar.'],
        ];

        foreach ($materials as $i => [$programName, $title, $course, $code, $author, $type, $semester, $desc]) {
            $program = $programs->firstWhere('name', $programName);
            $fileName = 'perangkat-' . ($i + 1) . '.pdf';
            $path = 'teaching-materials/seed-' . ($i + 1) . '.pdf';
            Storage::disk($disk)->put($path, "%PDF-1.4\nSample teaching material\n");

            TeachingMaterial::create([
                'study_program_id' => $program->id,
                'user_id' => $i % 2 === 0 ? $admin->id : $editor->id,
                'title' => $title,
                'course_name' => $course,
                'course_code' => $code,
                'author_name' => $author,
                'material_type' => $type,
                'academic_year' => '2026/2027',
                'semester' => $semester,
                'description' => $desc,
                'file_path' => $path,
                'file_name' => $fileName,
                'file_mime' => 'application/pdf',
                'file_size' => Storage::disk($disk)->size($path),
                'download_count' => $i * 3,
                'status' => 'published',
                'published_at' => now()->subDays($i),
            ]);
        }

        $newsItems = [
            ['UPM Gelar Kuliah Umum Kurikulum Merdeka', 'Kuliah umum membahas implementasi Kurikulum Merdeka di sekolah mitra.'],
            ['Mahasiswa Raih Juara Lomba Media Pembelajaran', 'Tim mahasiswa Pendidikan Informatika meraih juara nasional media pembelajaran interaktif.'],
            ['Workshop Literasi Digital untuk Guru Mitra', 'Program studi mengadakan workshop literasi digital bagi guru mitra.'],
            ['Pembukaan Pendaftaran Kuliah Kerja Nyata', 'Pendaftaran KKN semester genap resmi dibuka.'],
        ];
        foreach ($newsItems as $i => [$title, $excerpt]) {
            News::create([
                'user_id' => $editor->id,
                'title' => $title,
                'excerpt' => $excerpt,
                'content' => $excerpt."\n\nSelengkapnya akan disampaikan melalui kanal resmi universitas.",
                'status' => 'published',
                'published_at' => now()->subDays($i),
            ]);
        }

        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Jadwal Ujian Tengah Semester',
            'content' => 'Ujian tengah semester dilaksanakan pada 12 hingga 17 Oktober 2026.',
            'is_pinned' => true,
            'status' => 'published',
            'published_at' => now()->subDay(),
            'expires_at' => now()->addMonth(),
        ]);
        Announcement::create([
            'user_id' => $editor->id,
            'title' => 'Pembaruan Repositori Perangkat Ajar',
            'content' => 'Repositori perangkat ajar kembali menerima unggahan dosen dan guru mitra.',
            'is_pinned' => false,
            'status' => 'published',
            'published_at' => now()->subDays(2),
        ]);

        foreach ([
            ['Microteaching Lab', 'laboratorium', 'Gedung A Lt. 2', 40, 'Laboratorium microteaching dengan perekaman video.'],
            ['Perpustakaan Pendidikan', 'perpustakaan', 'Gedung B Lt. 1', 150, 'Perpustakaan dengan koleksi buku pendidikan dan jurnal.'],
            ['Lab Komputer Pembelajaran', 'laboratorium', 'Gedung C Lt. 3', 35, 'Laboratorium komputer untuk pembelajaran informatika.'],
            ['Lapangan Olahraga Kampus', 'olahraga', 'Area Timur', 200, 'Lapangan serbaguna untuk kegiatan olahraga dan upacara.'],
        ] as $i => [$name, $category, $location, $capacity, $description]) {
            Facility::create([
                'name' => $name, 'category' => $category, 'location' => $location,
                'capacity' => $capacity, 'description' => $description, 'is_featured' => $i < 2,
            ]);
        }
    }
}
