@extends('layouts.public')

@section('title', 'Pengumuman')

@section('content')
    <section class="border-b border-border bg-surface">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-xs font-medium text-on-surface-subtle">
                <a href="{{ route('home') }}" class="hover:text-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-primary">Pengumuman</span>
            </nav>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                <div class="flex max-w-3xl flex-col gap-2">
                    <h1 class="font-display text-2xl font-bold text-primary sm:text-3xl lg:text-[36px] lg:leading-tight">Pengumuman</h1>
                    <p class="text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">
                        Informasi resmi seputar jadwal akademik, layanan kampus, dan pemberitahuan penting bagi mahasiswa serta dosen.
                    </p>
                </div>
                <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full bg-accent-soft px-3 py-1.5 text-xs font-semibold tabular-nums text-on-accent-soft sm:text-sm">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">campaign</span>
                    {{ number_format($announcements->total()) }} Pengumuman
                </span>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <div class="flex flex-col gap-4">
            @forelse ($announcements as $item)
                <article class="flex flex-col gap-3 rounded-xl border border-border bg-surface p-5 transition-colors hover:border-secondary sm:flex-row sm:items-start sm:gap-5 sm:p-6">
                    <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-lg border border-border bg-surface-subtle">
                        <span class="font-title text-lg font-bold leading-none text-primary">{{ $item->published_at?->format('d') ?? '--' }}</span>
                        <span class="mt-0.5 text-[11px] font-semibold uppercase leading-none text-on-surface-subtle">{{ $item->published_at?->format('M') ?? '---' }}</span>
                    </div>
                    <div class="flex min-w-0 flex-1 flex-col gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($item->is_pinned)
                                <span class="inline-flex items-center gap-1 rounded bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">
                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">push_pin</span>
                                    Penting
                                </span>
                            @endif
                            <span class="text-xs text-on-surface-subtle">{{ $item->published_at?->format('d M Y') ?? 'Baru' }}</span>
                            @if ($item->expires_at)
                                <span class="text-xs text-on-surface-subtle">Berlaku hingga {{ $item->expires_at->format('d M Y') }}</span>
                            @endif
                        </div>
                        <h2 class="break-words font-title text-lg font-semibold leading-snug text-primary">
                            <a href="{{ route('announcements.show', $item->slug) }}" class="hover:text-secondary hover:underline">{{ $item->title }}</a>
                        </h2>
                        <p class="line-clamp-2 text-sm leading-relaxed text-on-surface-subtle">{{ \Illuminate\Support\Str::limit($item->content, 220) }}</p>
                        <a href="{{ route('announcements.show', $item->slug) }}"
                            class="inline-flex w-fit items-center gap-1 text-sm font-semibold text-secondary hover:underline">
                            Lihat detail
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-outline bg-surface p-10 text-center text-sm text-on-surface-subtle">
                    Belum ada pengumuman.
                </div>
            @endforelse
        </div>

        <x-pagination :paginator="$announcements" class="mt-8" />
    </section>
@endsection
