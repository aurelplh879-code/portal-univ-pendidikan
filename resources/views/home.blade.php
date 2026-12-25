@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    @php
        $rectorPhoto = ! empty($settings['rector_photo'])
            ? \App\Support\Media::url($settings['rector_photo'])
            : asset('images/rector.png');
        $newsFallbacks = ['images/news-1.png', 'images/news-2.png', 'images/news-3.png'];
        $facilityFallbacks = ['images/facility-1.png', 'images/facility-2.png', 'images/facility-3.png'];
    @endphp

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-primary">
        <img src="{{ asset('images/hero-campus.png') }}" alt="" aria-hidden="true"
            class="absolute inset-0 h-full w-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/70" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-24">
            <div class="flex max-w-3xl flex-col gap-5">
                <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-on-accent-soft">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                    Terakreditasi Unggul BAN-PT
                </span>

                <h1 class="text-balance font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-[44px] lg:leading-[52px]">
                    {{ $settings['hero_title'] ?? 'Mencetak Pendidik Unggul dan Inovatif untuk Masa Depan Bangsa' }}
                </h1>

                <p class="max-w-2xl text-pretty text-sm leading-relaxed text-slate-200 sm:text-base lg:text-lg">
                    {{ $settings['hero_subtitle'] ?? 'Pusat unggulan pendidikan tinggi keguruan dan ilmu pendidikan dengan repositori perangkat ajar terbuka bagi pendidik di seluruh Indonesia.' }}
                </p>

                <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:flex-wrap sm:items-center">
                    <a href="{{ route('materials.index') }}"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-on-accent transition-colors hover:bg-amber-300">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu_book</span>
                        {{ $settings['hero_cta_text'] ?? 'Jelajahi Perangkat Ajar' }}
                    </a>
                    <a href="{{ route('study-programs.index') }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-md border border-white/40 bg-white/5 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-white/15">
                        Lihat Program Studi
                    </a>
                </div>

                <div class="mt-3 grid max-w-2xl grid-cols-3 gap-4 border-t border-white/20 pt-5 sm:gap-8">
                    <div class="flex flex-col gap-0.5">
                        <span class="font-display text-2xl font-bold tabular-nums text-accent-soft sm:text-3xl">{{ $stats['programs'] }}</span>
                        <span class="text-xs text-slate-200 sm:text-sm">Program Studi</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="font-display text-2xl font-bold tabular-nums text-accent-soft sm:text-3xl">{{ number_format($stats['materials']) }}</span>
                        <span class="text-xs text-slate-200 sm:text-sm">Perangkat Ajar</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="font-display text-2xl font-bold text-accent-soft sm:text-3xl">Unggul</span>
                        <span class="text-xs text-slate-200 sm:text-sm">Akreditasi Institusi</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Rektor & Visi Misi --}}
    <section class="bg-surface py-12 sm:py-16 lg:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:gap-10 lg:px-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-start lg:col-span-7">
                <div class="w-40 shrink-0 overflow-hidden rounded-xl border-2 border-accent bg-surface-subtle shadow-sm sm:w-48">
                    <img src="{{ $rectorPhoto }}" alt="Foto Rektor Universitas Pendidikan Nusantara"
                        class="h-52 w-full object-cover object-top sm:h-64">
                </div>
                <div class="flex min-w-0 flex-col gap-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-secondary">Sambutan Rektor</span>
                    <blockquote class="text-pretty text-base leading-relaxed text-on-surface sm:text-lg">
                        &ldquo;{{ $settings['rector_message'] ?? 'Pendidikan bermutu berawal dari pendidik yang terus belajar dan berbagi. Melalui portal dan repositori terbuka ini, kami menghadirkan perangkat ajar teruji untuk mendukung transformasi pembelajaran nasional.' }}&rdquo;
                    </blockquote>
                    <div class="flex flex-col gap-0.5 pt-1">
                        <span class="font-title text-base font-semibold text-primary sm:text-lg">{{ $settings['rector_name'] ?? 'Prof. Dr. H. Hendrawan Kusuma, M.Pd.' }}</span>
                        <span class="text-sm text-on-surface-subtle">{{ $settings['rector_title'] ?? 'Rektor Universitas Pendidikan Nusantara' }}</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <article class="flex flex-col gap-5 rounded-xl border border-border bg-surface-subtle p-6">
                    <header class="flex items-center justify-between gap-3">
                        <h2 class="font-title text-xl font-semibold text-primary">Visi &amp; Misi Institusi</h2>
                        <span class="material-symbols-outlined text-[26px] text-accent" aria-hidden="true">workspace_premium</span>
                    </header>
                    <div class="flex flex-col gap-4">
                        <div class="flex flex-col gap-1">
                            <span class="text-sm font-semibold text-on-surface">Visi 2030</span>
                            <p class="text-pretty text-sm leading-relaxed text-on-surface-subtle">
                                {{ $settings['vision'] ?? 'Menjadi universitas rujukan nasional dalam inovasi kependidikan, riset terapan, dan pengembangan perangkat ajar digital berkarakter Pancasila.' }}
                            </p>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-sm font-semibold text-on-surface">Misi Utama</span>
                            <p class="whitespace-pre-line text-pretty text-sm leading-relaxed text-on-surface-subtle">{{ $settings['mission'] ?? "Menyelenggarakan pendidikan calon pendidik berbasis teknologi adaptif.\nMenyediakan repositori bahan ajar terbuka bagi dosen dan guru." }}</p>
                        </div>
                    </div>
                    <footer>
                        <a href="{{ route('profile') }}"
                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-secondary hover:underline">
                            Selengkapnya
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </footer>
                </article>
            </div>
        </div>
    </section>

    {{-- Sorotan Repositori Perangkat Ajar --}}
    <section class="border-y border-border bg-surface-subtle py-12 sm:py-16 lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-2xl font-bold text-primary sm:text-3xl">Sorotan Repositori Perangkat Ajar</h2>
                    <p class="max-w-2xl text-sm text-on-surface-subtle sm:text-base">
                        Materi pembelajaran terkurasi karya dosen Universitas Pendidikan Nusantara siap diunduh dan diadaptasi.
                    </p>
                </div>
                <a href="{{ route('materials.index') }}"
                    class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-secondary hover:underline">
                    Lihat Semua Repositori
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($materials as $material)
                    <article class="flex h-full flex-col justify-between gap-4 rounded-xl border border-border bg-surface p-5 transition-colors hover:border-secondary hover:shadow-sm">
                        <div class="flex min-w-0 flex-col gap-2.5">
                            <header class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">{{ $material->typeLabel() }}</span>
                                <x-file-badge :ext="pathinfo($material->file_name ?? $material->file_path, PATHINFO_EXTENSION) ?: 'FILE'" />
                            </header>
                            <h3 class="break-words font-title text-lg font-semibold leading-snug text-on-surface">
                                <a href="{{ route('materials.show', $material->slug) }}" class="hover:text-secondary hover:underline">{{ $material->title }}</a>
                            </h3>
                            <p class="text-sm text-on-surface-subtle">
                                {{ $material->course_name }}
                                <span aria-hidden="true">&bull;</span>
                                {{ $material->studyProgram->name ?? '-' }}
                            </p>
                            <p class="text-xs font-medium text-on-surface-subtle">Oleh: {{ $material->author_name }}</p>
                        </div>
                        <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-border pt-4">
                            <span class="inline-flex items-center gap-1 text-xs font-medium tabular-nums text-on-surface-subtle">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
                                {{ number_format($material->download_count) }} unduhan
                            </span>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('materials.show', $material->slug) }}"
                                    class="text-sm font-semibold text-secondary hover:underline">Detail</a>
                                <a href="{{ route('materials.download', $material->slug) }}"
                                    class="inline-flex min-h-[44px] items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                                    Unduh
                                </a>
                            </div>
                        </footer>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-outline bg-surface p-8 text-center text-sm text-on-surface-subtle">
                        Belum ada perangkat ajar yang dipublikasikan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="bg-surface py-12 sm:py-16 lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-2xl font-bold text-primary sm:text-3xl">Program Studi Unggulan</h2>
                    <p class="max-w-2xl text-sm text-on-surface-subtle sm:text-base">
                        Pilihan program kependidikan dengan kurikulum adaptif dan pengalaman praktik mengajar terintegrasi.
                    </p>
                </div>
                <a href="{{ route('study-programs.index') }}"
                    class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-secondary hover:underline">
                    Lihat Semua ({{ $stats['programs'] }})
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($programs as $program)
                    <article class="flex h-full flex-col justify-between gap-4 rounded-xl border border-border bg-surface p-5 transition-colors hover:border-secondary">
                        <div class="flex min-w-0 flex-col gap-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded bg-surface-container px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-surface-container">{{ $program->degree }}</span>
                                <span class="rounded-full bg-status-published px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-status-published">{{ $program->accreditation ?? 'Terakreditasi' }}</span>
                            </div>
                            <h3 class="break-words font-title text-lg font-semibold leading-snug text-primary">
                                <a href="{{ route('study-programs.show', $program->slug) }}" class="hover:text-secondary hover:underline">{{ $program->name }}</a>
                            </h3>
                            <p class="text-pretty text-sm leading-relaxed text-on-surface-subtle">{{ $program->summary }}</p>
                        </div>
                        <a href="{{ route('study-programs.show', $program->slug) }}"
                            class="inline-flex items-center gap-1 text-sm font-semibold text-secondary hover:underline">
                            Profil Prodi
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-outline bg-surface p-8 text-center text-sm text-on-surface-subtle">
                        Belum ada program studi.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="border-y border-border bg-surface-subtle py-12 sm:py-16 lg:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
            <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="font-title text-2xl font-bold text-primary sm:text-3xl">Berita Terbaru</h2>
                    <a href="{{ route('news.index') }}" class="shrink-0 text-sm font-semibold text-secondary hover:underline">Semua berita</a>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse ($news as $item)
                        @php
                            $thumb = $item->thumbnail_path
                                ? \App\Support\Media::url($item->thumbnail_path)
                                : asset($newsFallbacks[$loop->index % count($newsFallbacks)]);
                        @endphp
                        <article class="flex h-full flex-col overflow-hidden rounded-xl border border-border bg-surface transition-colors hover:border-secondary">
                            <img src="{{ $thumb }}" alt="{{ $item->title }}" class="h-40 w-full shrink-0 object-cover" loading="lazy">
                            <div class="flex flex-1 flex-col gap-2 p-4">
                                <p class="text-xs font-medium text-on-surface-subtle">{{ $item->published_at?->format('d M Y') ?? 'Baru' }}</p>
                                <h3 class="break-words font-title text-base font-semibold leading-snug text-primary">
                                    <a href="{{ route('news.show', $item->slug) }}" class="hover:text-secondary hover:underline">{{ $item->title }}</a>
                                </h3>
                                <p class="line-clamp-2 text-sm text-on-surface-subtle">{{ $item->excerpt }}</p>
                                <a href="{{ route('news.show', $item->slug) }}"
                                    class="mt-auto pt-2 text-sm font-semibold text-secondary hover:underline">Baca selengkapnya</a>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-xl border border-dashed border-outline bg-surface p-8 text-center text-sm text-on-surface-subtle">
                            Belum ada berita.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="flex min-w-0 flex-col gap-6 lg:col-span-4">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="font-title text-2xl font-bold text-primary sm:text-3xl">Pengumuman</h2>
                    <a href="{{ route('announcements.index') }}" class="shrink-0 text-sm font-semibold text-secondary hover:underline">Semua</a>
                </div>

                <div class="overflow-hidden rounded-xl border border-border bg-surface">
                    <ul class="divide-y divide-border">
                        @forelse ($announcements as $item)
                            <li class="flex items-start gap-3 p-4">
                                <div class="flex h-12 w-11 shrink-0 flex-col items-center justify-center rounded-md border border-border bg-surface-subtle">
                                    <span class="font-title text-base font-bold leading-none text-primary">{{ $item->published_at?->format('d') ?? '--' }}</span>
                                    <span class="mt-0.5 text-[10px] font-semibold uppercase leading-none text-on-surface-subtle">{{ $item->published_at?->format('M') ?? '---' }}</span>
                                </div>
                                <div class="flex min-w-0 flex-1 flex-col gap-1">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if ($item->is_pinned)
                                            <span class="inline-flex items-center gap-0.5 rounded bg-accent-soft px-1.5 py-0.5 text-[10px] font-semibold leading-3 text-on-accent-soft">
                                                <span class="material-symbols-outlined text-[12px]" aria-hidden="true">push_pin</span>
                                                Penting
                                            </span>
                                        @endif
                                        <span class="text-[11px] text-on-surface-subtle">{{ $item->published_at?->format('d M Y') ?? 'Baru' }}</span>
                                    </div>
                                    <a href="{{ route('announcements.show', $item->slug) }}"
                                        class="break-words text-sm font-semibold leading-snug text-primary hover:text-secondary hover:underline">{{ $item->title }}</a>
                                </div>
                            </li>
                        @empty
                            <li class="p-6 text-center text-sm text-on-surface-subtle">Belum ada pengumuman.</li>
                        @endforelse
                    </ul>
                    <div class="border-t border-border p-3">
                        <a href="{{ route('announcements.index') }}"
                            class="flex min-h-[44px] items-center justify-center rounded-md text-sm font-semibold text-secondary hover:bg-surface-subtle">
                            Lihat Semua Pengumuman
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section class="bg-surface py-12 sm:py-16 lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-2xl font-bold text-primary sm:text-3xl">Fasilitas Kampus</h2>
                    <p class="max-w-2xl text-sm text-on-surface-subtle sm:text-base">
                        Sarana pembelajaran modern untuk mendukung praktik mengajar, riset, dan aktivitas akademik mahasiswa.
                    </p>
                </div>
                <a href="{{ route('facilities.index') }}"
                    class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-secondary hover:underline">
                    Semua fasilitas
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-5 md:grid-cols-3">
                @forelse ($facilities as $facility)
                    @php
                        $image = $facility->image_path
                            ? \App\Support\Media::url($facility->image_path)
                            : asset($facilityFallbacks[$loop->index % count($facilityFallbacks)]);
                    @endphp
                    <article class="flex h-full flex-col overflow-hidden rounded-xl border border-border bg-surface transition-colors hover:border-secondary">
                        <div class="relative">
                            <img src="{{ $image }}" alt="{{ $facility->name }}" class="h-48 w-full object-cover" loading="lazy">
                            <div class="absolute left-3 top-3 flex flex-wrap gap-1.5">
                                <span class="rounded bg-primary/90 px-2 py-0.5 text-[11px] font-semibold leading-4 text-white">{{ \App\Models\Facility::CATEGORY_LABELS[$facility->category] ?? $facility->category }}</span>
                                @if ($facility->is_featured)
                                    <span class="rounded bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">Unggulan</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col gap-2 p-5">
                            <h3 class="break-words font-title text-lg font-semibold text-primary">{{ $facility->name }}</h3>
                            <p class="inline-flex items-center gap-1 text-sm text-on-surface-subtle">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">location_on</span>
                                {{ $facility->location ?? 'Kampus UPN' }}
                            </p>
                            <p class="line-clamp-2 text-sm leading-relaxed text-on-surface-subtle">{{ $facility->description }}</p>
                            @if ($facility->capacity)
                                <p class="mt-auto pt-2 text-xs font-medium text-on-surface-subtle">Kapasitas {{ number_format($facility->capacity) }} orang</p>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-outline bg-surface p-8 text-center text-sm text-on-surface-subtle">
                        Belum ada fasilitas.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
