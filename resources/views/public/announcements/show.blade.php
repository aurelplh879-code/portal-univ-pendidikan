@extends('layouts.public')

@section('title', $announcement->title)

@section('content')
    <section class="border-b border-border bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-xs font-medium text-on-surface-subtle">
                <a href="{{ route('home') }}" class="hover:text-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('announcements.index') }}" class="hover:text-primary hover:underline">Pengumuman</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="min-w-0 truncate text-primary">{{ $announcement->title }}</span>
            </nav>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <article class="flex flex-col gap-5 rounded-xl border border-border bg-surface p-5 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                @if ($announcement->is_pinned)
                    <span class="inline-flex items-center gap-1 rounded bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">push_pin</span>
                        Penting
                    </span>
                @endif
                <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container px-2.5 py-1 text-xs font-semibold text-primary">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span>
                    {{ $announcement->published_at?->format('d M Y') ?? 'Baru' }}
                </span>
                @if ($announcement->expires_at)
                    <span class="text-xs text-on-surface-subtle">Berlaku hingga {{ $announcement->expires_at->format('d M Y') }}</span>
                @endif
            </div>

            <h1 class="text-balance break-words font-display text-2xl font-bold leading-tight text-primary sm:text-3xl">
                {{ $announcement->title }}
            </h1>

            <div class="whitespace-pre-line border-t border-border pt-5 text-sm leading-7 text-on-surface sm:text-base">{{ $announcement->content }}</div>

            <div class="border-t border-border pt-5">
                <a href="{{ route('announcements.index') }}"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-md border border-border bg-surface px-4 text-sm font-semibold text-primary hover:bg-surface-subtle">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    Semua pengumuman
                </a>
            </div>
        </article>
    </section>
@endsection
