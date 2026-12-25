@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
    <section class="border-b border-border bg-surface">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-xs font-medium text-on-surface-subtle">
                <a href="{{ route('home') }}" class="hover:text-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-primary">Program Studi</span>
            </nav>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                <div class="flex max-w-3xl flex-col gap-2">
                    <h1 class="font-display text-2xl font-bold text-primary sm:text-3xl lg:text-[36px] lg:leading-tight">Program Studi</h1>
                    <p class="text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">
                        Pilihan program kependidikan unggulan Universitas Pendidikan Nusantara dengan kurikulum adaptif dan pengalaman praktik mengajar terintegrasi.
                    </p>
                </div>
                <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full bg-accent-soft px-3 py-1.5 text-xs font-semibold tabular-nums text-on-accent-soft sm:text-sm">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>
                    {{ number_format($programs->total()) }} Program Studi
                </span>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <div class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($programs as $program)
                <article class="flex h-full flex-col justify-between gap-4 rounded-xl border border-border bg-surface p-5 transition-colors hover:border-secondary hover:shadow-sm">
                    <div class="flex min-w-0 flex-col gap-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded bg-surface-container px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-surface-container">{{ $program->degree }}</span>
                            <span class="rounded-full bg-status-published px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-status-published">{{ $program->accreditation ?? 'Terakreditasi' }}</span>
                        </div>
                        <h2 class="break-words font-title text-lg font-semibold leading-snug text-primary">
                            <a href="{{ route('study-programs.show', $program->slug) }}" class="hover:text-secondary hover:underline">{{ $program->name }}</a>
                        </h2>
                        <p class="inline-flex items-center gap-1 text-xs font-medium text-on-surface-subtle">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">account_balance</span>
                            {{ $program->faculty }}
                        </p>
                        <p class="line-clamp-3 text-pretty text-sm leading-relaxed text-on-surface-subtle">{{ $program->summary }}</p>
                    </div>
                    <footer class="flex items-center justify-between gap-3 border-t border-border pt-4">
                        <span class="text-xs text-on-surface-subtle">Kode {{ $program->code }}</span>
                        <a href="{{ route('study-programs.show', $program->slug) }}"
                            class="inline-flex items-center gap-1 text-sm font-semibold text-secondary hover:underline">
                            Profil Prodi
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </footer>
                </article>
            @empty
                <div class="col-span-full rounded-xl border border-dashed border-outline bg-surface p-10 text-center text-sm text-on-surface-subtle">
                    Belum ada program studi.
                </div>
            @endforelse
        </div>

        <x-pagination :paginator="$programs" class="mt-8" />
    </section>
@endsection
