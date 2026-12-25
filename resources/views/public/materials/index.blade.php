@extends('layouts.public')

@section('title', 'Repositori Perangkat Ajar')

@section('content')
    @php
        $hasActiveFilters = filled($filters['q'] ?? null)
            || filled($filters['study_program_id'] ?? null)
            || filled($filters['material_type'] ?? null)
            || filled($filters['semester'] ?? null)
            || filled($filters['academic_year'] ?? null);
    @endphp

    <section class="border-b border-border bg-surface">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-xs font-medium text-on-surface-subtle">
                <a href="{{ route('home') }}" class="hover:text-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-primary">Perangkat Ajar</span>
            </nav>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                <div class="flex max-w-3xl flex-col gap-2">
                    <h1 class="font-display text-2xl font-bold text-primary sm:text-3xl lg:text-[36px] lg:leading-tight">
                        Repositori Perangkat Ajar
                    </h1>
                    <p class="text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">
                        Akses terbuka untuk Rencana Pembelajaran Semester (RPS), modul ajar, bahan tayang, lembar kerja peserta didik (LKPD), dan instrumen asesmen karya dosen Universitas Pendidikan Nusantara.
                    </p>
                </div>
                <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full bg-accent-soft px-3 py-1.5 text-xs font-semibold tabular-nums text-on-accent-soft sm:text-sm">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">folder_open</span>
                    {{ number_format($materials->total()) }} Perangkat Ajar Tersedia
                </span>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
        <div x-data="{ filtersOpen: {{ $hasActiveFilters ? 'true' : 'false' }} }"
            class="rounded-xl border border-border bg-surface p-4 sm:p-5">
            <form method="GET" action="{{ route('materials.index') }}" class="flex flex-col gap-4">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-end">
                    <div class="flex min-w-0 flex-col gap-1.5 lg:col-span-4">
                        <label for="filter-q" class="text-xs font-semibold text-on-surface">Pencarian</label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-subtle" aria-hidden="true">search</span>
                            <input id="filter-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}"
                                placeholder="Cari judul, mata kuliah, atau dosen..."
                                class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface py-2 pl-10 pr-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                        </div>
                    </div>

                    <div class="lg:hidden">
                        <button type="button" x-on:click="filtersOpen = !filtersOpen"
                            :aria-expanded="filtersOpen.toString()" aria-controls="filter-panel"
                            class="flex min-h-[44px] w-full items-center justify-between rounded-md border border-border bg-surface-subtle px-4 text-sm font-semibold text-primary">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">tune</span>
                                Filter
                            </span>
                            <span class="material-symbols-outlined text-[18px] text-on-surface-subtle transition-transform"
                                :class="filtersOpen ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
                        </button>
                    </div>

                    <div id="filter-panel" class="gap-4"
                        :class="filtersOpen ? 'grid grid-cols-1 sm:grid-cols-2 lg:contents' : 'hidden lg:contents'">
                        <div class="flex min-w-0 flex-col gap-1.5 lg:col-span-2">
                            <label for="filter-prodi" class="text-xs font-semibold text-on-surface">Program Studi</label>
                            <select id="filter-prodi" name="study_program_id"
                                class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-2.5 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                                <option value="">Semua Program Studi</option>
                                @foreach ($programs as $program)
                                    <option value="{{ $program->id }}" @selected((string) ($filters['study_program_id'] ?? '') === (string) $program->id)>
                                        {{ $program->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex min-w-0 flex-col gap-1.5 lg:col-span-2">
                            <label for="filter-jenis" class="text-xs font-semibold text-on-surface">Jenis Perangkat</label>
                            <select id="filter-jenis" name="material_type"
                                class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-2.5 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                                <option value="">Semua Jenis</option>
                                @foreach (\App\Models\TeachingMaterial::TYPE_LABELS as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['material_type'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex min-w-0 flex-col gap-1.5 lg:col-span-2">
                            <label for="filter-semester" class="text-xs font-semibold text-on-surface">Semester</label>
                            <select id="filter-semester" name="semester"
                                class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-2.5 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                                <option value="">Semua Semester</option>
                                <option value="ganjil" @selected(($filters['semester'] ?? '') === 'ganjil')>Ganjil</option>
                                <option value="genap" @selected(($filters['semester'] ?? '') === 'genap')>Genap</option>
                            </select>
                        </div>

                        <div class="flex min-w-0 flex-col gap-1.5 lg:col-span-2">
                            <label for="filter-tahun" class="text-xs font-semibold text-on-surface">Tahun Akademik</label>
                            <select id="filter-tahun" name="academic_year"
                                class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-2.5 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                                <option value="">Semua Tahun</option>
                                @foreach ($academicYears as $year)
                                    <option value="{{ $year }}" @selected(($filters['academic_year'] ?? '') === $year)>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row sm:justify-end">
                    <a href="{{ route('materials.index') }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-subtle">
                        Reset
                    </a>
                    <button type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-md bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_alt</span>
                        Terapkan
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <div class="flex flex-col gap-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-title text-lg font-semibold text-primary sm:text-xl">Daftar Perangkat Ajar</h2>
                <p class="text-xs text-on-surface-subtle sm:text-sm">
                    @if ($materials->total() > 0)
                        Menampilkan {{ $materials->firstItem() }}&ndash;{{ $materials->lastItem() }} dari {{ $materials->total() }} perangkat ajar
                    @else
                        Tidak ada hasil yang cocok
                    @endif
                </p>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-5 lg:grid-cols-2">
                @forelse ($materials as $material)
                    @php
                        $ext = pathinfo($material->file_name ?? $material->file_path, PATHINFO_EXTENSION) ?: 'FILE';
                        $size = \App\Support\Media::fileSize($material->file_size);
                    @endphp
                    <article class="flex h-full flex-col justify-between gap-4 rounded-xl border border-border bg-surface p-5 transition-colors hover:border-secondary hover:shadow-sm">
                        <div class="flex min-w-0 flex-col gap-3">
                            <header class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">{{ $material->typeLabel() }}</span>
                                    <span class="rounded bg-surface-container px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-surface-container">{{ $material->studyProgram->name ?? '-' }}</span>
                                </div>
                                <x-file-badge :ext="$ext" :info="$size" />
                            </header>

                            <h3 class="break-words font-title text-lg font-semibold leading-snug text-primary">
                                <a href="{{ route('materials.show', $material->slug) }}" class="hover:text-secondary hover:underline">{{ $material->title }}</a>
                            </h3>

                            <p class="line-clamp-2 text-pretty text-sm leading-relaxed text-on-surface-subtle">
                                {{ $material->description }}
                            </p>

                            <dl class="grid grid-cols-1 gap-x-6 gap-y-2 text-sm text-on-surface-subtle sm:grid-cols-2">
                                <div class="flex min-w-0 items-center gap-1.5">
                                    <span class="material-symbols-outlined shrink-0 text-[18px] text-secondary" aria-hidden="true">menu_book</span>
                                    <dt class="sr-only">Mata kuliah</dt>
                                    <dd class="truncate">{{ $material->course_name }}</dd>
                                </div>
                                <div class="flex min-w-0 items-center gap-1.5">
                                    <span class="material-symbols-outlined shrink-0 text-[18px] text-secondary" aria-hidden="true">person</span>
                                    <dt class="sr-only">Dosen penyusun</dt>
                                    <dd class="truncate">{{ $material->author_name }}</dd>
                                </div>
                                <div class="flex min-w-0 items-center gap-1.5">
                                    <span class="material-symbols-outlined shrink-0 text-[18px] text-secondary" aria-hidden="true">calendar_month</span>
                                    <dt class="sr-only">Tahun akademik</dt>
                                    <dd class="truncate">{{ $material->academic_year }} &middot; {{ ucfirst($material->semester) }}</dd>
                                </div>
                                <div class="flex min-w-0 items-center gap-1.5">
                                    <span class="material-symbols-outlined shrink-0 text-[18px] text-secondary" aria-hidden="true">download</span>
                                    <dt class="sr-only">Jumlah unduhan</dt>
                                    <dd class="tabular-nums">{{ number_format($material->download_count) }} unduhan</dd>
                                </div>
                            </dl>
                        </div>

                        <footer class="flex flex-col gap-3 border-t border-border pt-4 sm:flex-row sm:items-center sm:justify-between">
                            <span class="text-xs font-medium text-on-surface-subtle">
                                {{ $material->course_code ? 'Kode '.$material->course_code.' · ' : '' }}{{ $ext }} &middot; {{ $size }}
                            </span>
                            <div class="flex w-full gap-2 sm:w-auto">
                                <a href="{{ route('materials.show', $material->slug) }}"
                                    class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-primary transition-colors hover:bg-surface-subtle sm:flex-none">
                                    Lihat Detail
                                </a>
                                <a href="{{ route('materials.download', $material->slug) }}"
                                    class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-1.5 rounded-md bg-accent px-4 text-sm font-semibold text-on-accent transition-colors hover:bg-amber-300 sm:flex-none">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
                                    Unduh Berkas
                                </a>
                            </div>
                        </footer>
                    </article>
                @empty
                    <div class="col-span-full flex flex-col items-center gap-3 rounded-xl border border-dashed border-outline bg-surface p-10 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-surface-container text-on-surface-subtle">
                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">search_off</span>
                        </span>
                        <p class="text-sm font-medium text-on-surface">Tidak ada perangkat ajar yang cocok dengan filter.</p>
                        <a href="{{ route('materials.index') }}" class="text-sm font-semibold text-secondary hover:underline">Reset filter</a>
                    </div>
                @endforelse
            </div>

            <x-pagination :paginator="$materials" />
        </div>
    </section>
@endsection
