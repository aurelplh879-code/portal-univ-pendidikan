@extends('layouts.public')

@section('title', 'Berita Kampus')

@section('content')
    @php
        $newsFallbacks = ['images/news-1.png', 'images/news-2.png', 'images/news-3.png'];
    @endphp

    <section class="border-b border-border bg-surface">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-xs font-medium text-on-surface-subtle">
                <a href="{{ route('home') }}" class="hover:text-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-primary">Berita</span>
            </nav>
            <div class="flex flex-col gap-2">
                <h1 class="font-display text-2xl font-bold text-primary sm:text-3xl lg:text-[36px] lg:leading-tight">Berita Kampus</h1>
                <p class="max-w-3xl text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">
                    Kabar terbaru seputar kegiatan akademik, prestasi mahasiswa, dan pengembangan pendidikan di Universitas Pendidikan Nusantara.
                </p>
            </div>

            <form method="GET" action="{{ route('news.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <div class="relative min-w-0 flex-1 sm:max-w-md">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-subtle" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..."
                        class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface py-2 pl-10 pr-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary sm:flex-none">
                        Cari
                    </button>
                    @if (request('q'))
                        <a href="{{ route('news.index') }}"
                            class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface hover:bg-surface-subtle sm:flex-none">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <div class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($news as $item)
                @php
                    $thumb = $item->thumbnail_path
                        ? \App\Support\Media::url($item->thumbnail_path)
                        : asset($newsFallbacks[$loop->index % count($newsFallbacks)]);
                @endphp
                <article class="flex h-full flex-col overflow-hidden rounded-xl border border-border bg-surface transition-colors hover:border-secondary hover:shadow-sm">
                    <a href="{{ route('news.show', $item->slug) }}" class="block overflow-hidden">
                        <img src="{{ $thumb }}" alt="{{ $item->title }}" class="h-44 w-full object-cover transition-transform duration-200 hover:scale-[1.02]" loading="lazy">
                    </a>
                    <div class="flex flex-1 flex-col gap-2.5 p-5">
                        <p class="inline-flex items-center gap-1.5 text-xs font-medium text-on-surface-subtle">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span>
                            {{ $item->published_at?->format('d M Y') ?? 'Baru' }}
                        </p>
                        <h2 class="break-words font-title text-lg font-semibold leading-snug text-primary">
                            <a href="{{ route('news.show', $item->slug) }}" class="hover:text-secondary hover:underline">{{ $item->title }}</a>
                        </h2>
                        <p class="line-clamp-3 text-sm leading-relaxed text-on-surface-subtle">{{ $item->excerpt }}</p>
                        <a href="{{ route('news.show', $item->slug) }}"
                            class="mt-auto inline-flex items-center gap-1 pt-2 text-sm font-semibold text-secondary hover:underline">
                            Baca selengkapnya
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-xl border border-dashed border-outline bg-surface p-10 text-center text-sm text-on-surface-subtle">
                    @if (request('q'))
                        Tidak ada berita yang cocok dengan pencarian.
                    @else
                        Belum ada berita.
                    @endif
                </div>
            @endforelse
        </div>

        <x-pagination :paginator="$news" class="mt-8" />
    </section>
@endsection
