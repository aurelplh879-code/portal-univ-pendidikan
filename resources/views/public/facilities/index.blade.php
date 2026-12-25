@extends('layouts.public')

@section('title', 'Fasilitas Kampus')

@section('content')
    @php
        $facilityFallbacks = ['images/facility-1.png', 'images/facility-2.png', 'images/facility-3.png'];
    @endphp

    <section class="border-b border-border bg-surface">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-xs font-medium text-on-surface-subtle">
                <a href="{{ route('home') }}" class="hover:text-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-primary">Fasilitas</span>
            </nav>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                <div class="flex max-w-3xl flex-col gap-2">
                    <h1 class="font-display text-2xl font-bold text-primary sm:text-3xl lg:text-[36px] lg:leading-tight">Fasilitas Kampus</h1>
                    <p class="text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">
                        Sarana dan prasarana pembelajaran modern yang mendukung praktik mengajar, riset kependidikan, serta kegiatan akademik mahasiswa Universitas Pendidikan Nusantara.
                    </p>
                </div>
                <span class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-full bg-accent-soft px-3 py-1.5 text-xs font-semibold tabular-nums text-on-accent-soft sm:text-sm">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">apartment</span>
                    {{ number_format($facilities->total()) }} Fasilitas
                </span>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <form method="GET" action="{{ route('facilities.index') }}"
            class="flex flex-col gap-3 rounded-xl border border-border bg-surface p-4 sm:flex-row sm:items-end sm:p-5">
            <div class="flex min-w-0 flex-1 flex-col gap-1.5 sm:max-w-xs">
                <label for="facility-category" class="text-xs font-semibold text-on-surface">Kategori Fasilitas</label>
                <select id="facility-category" name="category"
                    class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                    <option value="">Semua kategori</option>
                    @foreach (\App\Models\Facility::CATEGORY_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(request('category') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary sm:flex-none">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_alt</span>
                    Filter
                </button>
                @if (request('category'))
                    <a href="{{ route('facilities.index') }}"
                        class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface hover:bg-surface-subtle sm:flex-none">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="mt-6 grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($facilities as $facility)
                @php
                    $image = $facility->image_path
                        ? \App\Support\Media::url($facility->image_path)
                        : asset($facilityFallbacks[$loop->index % count($facilityFallbacks)]);
                @endphp
                <article class="flex h-full flex-col overflow-hidden rounded-xl border border-border bg-surface transition-colors hover:border-secondary hover:shadow-sm">
                    <div class="relative">
                        <img src="{{ $image }}" alt="{{ $facility->name }}" class="h-48 w-full object-cover" loading="lazy">
                        <div class="absolute left-3 top-3 flex flex-wrap gap-1.5">
                            <span class="rounded bg-primary/90 px-2 py-0.5 text-[11px] font-semibold leading-4 text-white">
                                {{ \App\Models\Facility::CATEGORY_LABELS[$facility->category] ?? $facility->category }}
                            </span>
                            @if ($facility->is_featured)
                                <span class="rounded bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">Unggulan</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col gap-2.5 p-5">
                        <h2 class="break-words font-title text-lg font-semibold leading-snug text-primary">{{ $facility->name }}</h2>
                        <p class="inline-flex items-center gap-1 text-sm text-on-surface-subtle">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">location_on</span>
                            {{ $facility->location ?? 'Kampus UPN' }}
                        </p>
                        <p class="text-sm leading-relaxed text-on-surface-subtle">{{ $facility->description }}</p>
                        <div class="mt-auto flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-border pt-3 text-xs text-on-surface-subtle">
                            @if ($facility->capacity)
                                <span class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">groups</span>
                                    Kapasitas {{ number_format($facility->capacity) }} orang
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                                Tersedia untuk kegiatan akademik
                            </span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-xl border border-dashed border-outline bg-surface p-10 text-center text-sm text-on-surface-subtle">
                    Belum ada fasilitas pada kategori ini.
                </div>
            @endforelse
        </div>

        <x-pagination :paginator="$facilities" class="mt-8" />
    </section>
@endsection
