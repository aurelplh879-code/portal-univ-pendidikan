@extends('layouts.public')

@section('title', $material->title)

@section('content')
    @php
        $ext = strtoupper(pathinfo($material->file_name ?? $material->file_path, PATHINFO_EXTENSION) ?: 'FILE');
        $iconClasses = match (strtolower($ext)) {
            'pdf' => 'bg-badge-pdf text-on-badge-pdf',
            'doc', 'docx' => 'bg-badge-docx text-on-badge-docx',
            'ppt', 'pptx' => 'bg-badge-pptx text-on-badge-pptx',
            'zip' => 'bg-badge-zip text-on-badge-zip',
            default => 'bg-surface-container text-on-surface',
        };
        $fileIcon = match (strtolower($ext)) {
            'pdf' => 'picture_as_pdf',
            'doc', 'docx' => 'description',
            'ppt', 'pptx' => 'slideshow',
            'zip' => 'folder_zip',
            default => 'draft',
        };
    @endphp

    <section class="border-b border-border bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-xs font-medium text-on-surface-subtle">
                <a href="{{ route('home') }}" class="hover:text-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('materials.index') }}" class="hover:text-primary hover:underline">Perangkat Ajar</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="min-w-0 truncate text-primary">{{ $material->title }}</span>
            </nav>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start lg:gap-8">
            {{-- Download card: tampil lebih dulu di mobile --}}
            <aside class="order-1 lg:order-2 lg:col-span-4 lg:sticky lg:top-24">
                <div class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                    <div class="flex items-start gap-3">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg {{ $iconClasses }}">
                            <span class="material-symbols-outlined text-[26px]" aria-hidden="true">{{ $fileIcon }}</span>
                        </span>
                        <div class="flex min-w-0 flex-col gap-1.5">
                            <span class="inline-flex w-fit items-center rounded-full px-2 py-0.5 text-[11px] font-semibold leading-4 {{ $iconClasses }}">{{ $ext }}</span>
                            <p class="break-all font-title text-sm font-semibold leading-snug text-on-surface">{{ $material->file_name }}</p>
                            <span class="text-xs text-on-surface-subtle">Ukuran berkas: {{ \App\Support\Media::fileSize($material->file_size) }}</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-border bg-surface-subtle px-4 py-3">
                        <span class="text-xs font-semibold text-on-surface-subtle">Total Unduhan</span>
                        <span class="inline-flex items-center gap-1 font-title text-sm font-semibold tabular-nums text-primary">
                            <span class="material-symbols-outlined text-[18px] text-accent" aria-hidden="true">download</span>
                            {{ number_format($material->download_count) }} kali diunduh
                        </span>
                    </div>

                    <a href="{{ route('materials.download', $material->slug) }}"
                        class="inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-md bg-accent px-5 py-2.5 text-sm font-semibold text-on-accent transition-colors hover:bg-amber-300">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">download</span>
                        Unduh Perangkat Ajar
                    </a>

                    <p class="text-xs leading-relaxed text-on-surface-subtle">
                        Berkas disediakan untuk keperluan pembelajaran dan pengembangan profesional pendidik. Mohon cantumkan atribusi penyusun saat mengadaptasi materi.
                    </p>
                </div>
            </aside>

            <article class="order-2 flex min-w-0 flex-col gap-6 lg:order-1 lg:col-span-8">
                <div class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-7">
                    <header class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="rounded bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">{{ $material->typeLabel() }}</span>
                            <span class="rounded bg-surface-container px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-surface-container">
                                {{ $material->studyProgram->degree ?? '' }} {{ $material->studyProgram->name ?? '-' }}
                            </span>
                            <span class="rounded-full bg-status-published px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-status-published">Tersedia Publik</span>
                        </div>
                        <h1 class="text-balance break-words font-display text-2xl font-bold leading-tight text-primary sm:text-3xl">
                            {{ $material->title }}
                        </h1>
                    </header>

                    <div class="flex flex-col gap-2 border-t border-border pt-5">
                        <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Deskripsi &amp; Capaian Pembelajaran</h2>
                        <p class="whitespace-pre-line text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">{{ $material->description }}</p>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-border pt-5">
                        <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Informasi Metadata Akademik</h2>
                        <dl class="divide-y divide-border overflow-hidden rounded-lg border border-border text-sm">
                            <div class="grid grid-cols-1 gap-1 bg-surface-subtle px-4 py-3 sm:grid-cols-[220px_1fr] sm:gap-4">
                                <dt class="text-xs font-semibold text-on-surface-subtle sm:text-sm">Kode &amp; Mata Kuliah</dt>
                                <dd class="break-words font-medium text-on-surface">{{ $material->course_code ? $material->course_code.' — ' : '' }}{{ $material->course_name }}</dd>
                            </div>
                            <div class="grid grid-cols-1 gap-1 px-4 py-3 sm:grid-cols-[220px_1fr] sm:gap-4">
                                <dt class="text-xs font-semibold text-on-surface-subtle sm:text-sm">Dosen Penyusun</dt>
                                <dd class="break-words text-on-surface">{{ $material->author_name }}</dd>
                            </div>
                            <div class="grid grid-cols-1 gap-1 bg-surface-subtle px-4 py-3 sm:grid-cols-[220px_1fr] sm:gap-4">
                                <dt class="text-xs font-semibold text-on-surface-subtle sm:text-sm">Program Studi</dt>
                                <dd class="break-words text-on-surface">{{ $material->studyProgram->name ?? '-' }}</dd>
                            </div>
                            <div class="grid grid-cols-1 gap-1 px-4 py-3 sm:grid-cols-[220px_1fr] sm:gap-4">
                                <dt class="text-xs font-semibold text-on-surface-subtle sm:text-sm">Tahun Akademik &amp; Semester</dt>
                                <dd class="tabular-nums text-on-surface">{{ $material->academic_year }} &mdash; Semester {{ ucfirst($material->semester) }}</dd>
                            </div>
                            <div class="grid grid-cols-1 gap-1 bg-surface-subtle px-4 py-3 sm:grid-cols-[220px_1fr] sm:gap-4">
                                <dt class="text-xs font-semibold text-on-surface-subtle sm:text-sm">Tanggal Publikasi</dt>
                                <dd class="tabular-nums text-on-surface">{{ $material->published_at?->format('d M Y') ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </article>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-10">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-xl font-bold text-primary sm:text-2xl">Perangkat Ajar Terkait</h2>
                    <p class="text-sm text-on-surface-subtle">Materi lain dari program studi yang sama.</p>
                </div>
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        @php
                            $itemExt = pathinfo($item->file_name ?? $item->file_path, PATHINFO_EXTENSION) ?: 'FILE';
                        @endphp
                        <article class="flex h-full flex-col justify-between gap-4 rounded-xl border border-border bg-surface p-5 transition-colors hover:border-secondary">
                            <div class="flex min-w-0 flex-col gap-2">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="rounded bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">{{ $item->typeLabel() }}</span>
                                    <x-file-badge :ext="$itemExt" />
                                </div>
                                <h3 class="break-words font-title text-base font-semibold leading-snug text-primary">
                                    <a href="{{ route('materials.show', $item->slug) }}" class="hover:text-secondary hover:underline">{{ $item->title }}</a>
                                </h3>
                                <p class="text-sm text-on-surface-subtle">{{ $item->course_name }}</p>
                                <p class="text-xs text-on-surface-subtle">Oleh: {{ $item->author_name }}</p>
                            </div>
                            <footer class="flex items-center justify-between gap-3 border-t border-border pt-3">
                                <span class="inline-flex items-center gap-1 text-xs tabular-nums text-on-surface-subtle">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>
                                    {{ number_format($item->download_count) }} unduhan
                                </span>
                                <a href="{{ route('materials.show', $item->slug) }}" class="text-sm font-semibold text-secondary hover:underline">Detail</a>
                            </footer>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </section>
@endsection
