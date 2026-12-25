@extends('layouts.public')

@section('title', $news->title)

@section('content')
    @php
        $thumb = $news->thumbnail_path
            ? \App\Support\Media::url($news->thumbnail_path)
            : asset('images/news-1.png');
    @endphp

    <section class="border-b border-border bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-xs font-medium text-on-surface-subtle">
                <a href="{{ route('home') }}" class="hover:text-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('news.index') }}" class="hover:text-primary hover:underline">Berita</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="min-w-0 truncate text-primary">{{ $news->title }}</span>
            </nav>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
            <article class="min-w-0 lg:col-span-8">
                <div class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-7">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-on-surface-subtle">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container px-2.5 py-1 font-semibold text-primary">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span>
                            {{ $news->published_at?->format('d M Y') ?? 'Baru' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">person</span>
                            {{ $news->user->name ?? 'Redaksi' }}
                        </span>
                    </div>

                    <h1 class="text-balance break-words font-display text-2xl font-bold leading-tight text-primary sm:text-3xl lg:text-[36px]">
                        {{ $news->title }}
                    </h1>

                    <p class="text-pretty text-base font-medium leading-relaxed text-on-surface">{{ $news->excerpt }}</p>
                </div>

                <figure class="mt-6 overflow-hidden rounded-xl border border-border bg-surface">
                    <img src="{{ $thumb }}" alt="{{ $news->title }}" class="h-56 w-full object-cover sm:h-80 lg:h-96">
                </figure>

                <div class="mt-6 rounded-xl border border-border bg-surface p-5 sm:p-7">
                    <div class="whitespace-pre-line text-pretty text-sm leading-7 text-on-surface sm:text-base">{{ $news->content }}</div>

                    <div class="mt-6 border-t border-border pt-5">
                        <a href="{{ route('news.index') }}"
                            class="inline-flex min-h-[44px] items-center gap-1.5 rounded-md border border-border bg-surface px-4 text-sm font-semibold text-primary hover:bg-surface-subtle">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                            Semua berita
                        </a>
                    </div>
                </div>
            </article>

            <aside class="min-w-0 lg:col-span-4 lg:sticky lg:top-24">
                <div class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-title text-lg font-semibold text-primary">Berita Lainnya</h2>
                        <a href="{{ route('news.index') }}" class="text-xs font-semibold text-secondary hover:underline">Semua</a>
                    </div>
                    <ul class="flex flex-col divide-y divide-border">
                        @forelse ($related as $item)
                            <li class="py-3 first:pt-0 last:pb-0">
                                <a href="{{ route('news.show', $item->slug) }}" class="group flex flex-col gap-1">
                                    <span class="text-[11px] font-medium text-on-surface-subtle">{{ $item->published_at?->format('d M Y') ?? 'Baru' }}</span>
                                    <span class="break-words text-sm font-semibold leading-snug text-on-surface group-hover:text-secondary group-hover:underline">{{ $item->title }}</span>
                                </a>
                            </li>
                        @empty
                            <li class="py-2 text-sm text-on-surface-subtle">Belum ada berita lainnya.</li>
                        @endforelse
                    </ul>
                </div>
            </aside>
        </div>
    </section>
@endsection
