@extends('layouts.public')

@section('title', $program->name)

@section('content')
    @php
        $materialFallbacks = ['images/news-1.png', 'images/news-2.png', 'images/news-3.png'];
    @endphp

    <section class="border-b border-border bg-surface">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-xs font-medium text-on-surface-subtle">
                <a href="{{ route('home') }}" class="hover:text-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('study-programs.index') }}" class="hover:text-primary hover:underline">Program Studi</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="min-w-0 truncate text-primary">{{ $program->name }}</span>
            </nav>

            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between lg:gap-8">
                <div class="flex min-w-0 max-w-3xl flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="rounded bg-surface-container px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-surface-container">{{ $program->degree }}</span>
                        <span class="rounded-full bg-status-published px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-status-published">Akreditasi {{ $program->accreditation ?? '-' }}</span>
                        <span class="rounded bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">Kode {{ $program->code }}</span>
                    </div>
                    <h1 class="text-balance break-words font-display text-2xl font-bold leading-tight text-primary sm:text-3xl lg:text-[36px]">
                        {{ $program->name }}
                    </h1>
                    <p class="inline-flex items-center gap-1.5 text-sm text-on-surface-subtle">
                        <span class="material-symbols-outlined text-[18px] text-secondary" aria-hidden="true">account_balance</span>
                        {{ $program->faculty }}
                    </p>
                </div>
                <a href="{{ route('materials.index', ['study_program_id' => $program->id]) }}"
                    class="inline-flex min-h-[44px] w-fit shrink-0 items-center justify-center gap-2 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">folder_open</span>
                    Perangkat Ajar Prodi
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start lg:gap-8">
            <div class="flex min-w-0 flex-col gap-5 lg:col-span-8">
                <article class="flex flex-col gap-5 rounded-xl border border-border bg-surface p-5 sm:p-7">
                    <div class="flex flex-col gap-2">
                        <h2 class="font-title text-lg font-semibold text-primary">Tentang Program Studi</h2>
                        <p class="text-pretty text-base leading-relaxed text-on-surface">{{ $program->summary }}</p>
                    </div>
                    <div class="flex flex-col gap-2 border-t border-border pt-5">
                        <h2 class="font-title text-base font-semibold text-on-surface">Deskripsi Lengkap</h2>
                        <p class="whitespace-pre-line text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">{{ $program->description }}</p>
                    </div>
                </article>

                <article class="overflow-hidden rounded-xl border border-border bg-surface">
                    @if ($program->image_path)
                        <img src="{{ \App\Support\Media::url($program->image_path) }}" alt="{{ $program->name }}" class="h-56 w-full object-cover sm:h-72">
                    @else
                        <img src="{{ asset('images/hero-campus.png') }}" alt="Kampus Universitas Pendidikan Nusantara" class="h-56 w-full object-cover sm:h-72">
                    @endif
                    <div class="p-5">
                        <p class="text-sm leading-relaxed text-on-surface-subtle">
                            Lingkungan belajar program studi {{ $program->name }} didukung dosen berpengalaman, laboratorium pembelajaran, dan kemitraan sekolah mitra untuk praktik mengajar.
                        </p>
                    </div>
                </article>
            </div>

            <aside class="lg:col-span-4 lg:sticky lg:top-24">
                <div class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                    <h2 class="font-title text-base font-semibold text-primary">Ringkasan Program</h2>
                    <dl class="divide-y divide-border text-sm">
                        <div class="flex items-start justify-between gap-3 py-2.5">
                            <dt class="text-on-surface-subtle">Jenjang</dt>
                            <dd class="font-semibold text-on-surface">{{ $program->degree }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3 py-2.5">
                            <dt class="text-on-surface-subtle">Akreditasi</dt>
                            <dd class="font-semibold text-on-surface">{{ $program->accreditation ?? '-' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3 py-2.5">
                            <dt class="text-on-surface-subtle">Fakultas</dt>
                            <dd class="max-w-[60%] break-words text-right font-semibold text-on-surface">{{ $program->faculty }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3 py-2.5">
                            <dt class="text-on-surface-subtle">Kode Prodi</dt>
                            <dd class="font-semibold text-on-surface">{{ $program->code }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3 py-2.5">
                            <dt class="text-on-surface-subtle">Perangkat Ajar</dt>
                            <dd class="font-semibold tabular-nums text-on-surface">{{ $materials->total() }} materi</dd>
                        </div>
                    </dl>
                </div>
            </aside>
        </div>

        <section class="mt-10">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-xl font-bold text-primary sm:text-2xl">Perangkat Ajar Terkait</h2>
                    <p class="text-sm text-on-surface-subtle">Materi pembelajaran yang tersedia untuk program studi ini.</p>
                </div>
                <a href="{{ route('materials.index', ['study_program_id' => $program->id]) }}"
                    class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-secondary hover:underline">
                    Lihat di Repositori
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="mt-5 grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($materials as $material)
                    @php
                        $ext = pathinfo($material->file_name ?? $material->file_path, PATHINFO_EXTENSION) ?: 'FILE';
                    @endphp
                    <article class="flex h-full flex-col overflow-hidden rounded-xl border border-border bg-surface transition-colors hover:border-secondary hover:shadow-sm">
                        <img src="{{ asset($materialFallbacks[$loop->index % count($materialFallbacks)]) }}" alt="" aria-hidden="true" class="h-32 w-full object-cover">
                        <div class="flex flex-1 flex-col gap-3 p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">{{ $material->typeLabel() }}</span>
                                <x-file-badge :ext="$ext" />
                            </div>
                            <h3 class="break-words font-title text-base font-semibold leading-snug text-primary">
                                <a href="{{ route('materials.show', $material->slug) }}" class="hover:text-secondary hover:underline">{{ $material->title }}</a>
                            </h3>
                            <p class="text-sm text-on-surface-subtle">{{ $material->course_name }}</p>
                            <p class="text-xs text-on-surface-subtle">Oleh: {{ $material->author_name }}</p>
                            <footer class="mt-auto flex items-center justify-between gap-3 border-t border-border pt-3">
                                <span class="inline-flex items-center gap-1 text-xs tabular-nums text-on-surface-subtle">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>
                                    {{ number_format($material->download_count) }} unduhan
                                </span>
                                <a href="{{ route('materials.show', $material->slug) }}" class="text-sm font-semibold text-secondary hover:underline">Detail</a>
                            </footer>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-outline bg-surface p-10 text-center text-sm text-on-surface-subtle">
                        Belum ada perangkat ajar untuk prodi ini.
                    </div>
                @endforelse
            </div>

            <x-pagination :paginator="$materials" class="mt-8" />
        </section>
    </section>
@endsection
