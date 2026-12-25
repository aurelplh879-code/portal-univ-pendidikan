@extends('layouts.public')

@section('title', 'Profil Institusi')

@section('content')
    @php
        $rectorPhoto = ! empty($settings['rector_photo'])
            ? \App\Support\Media::url($settings['rector_photo'])
            : asset('images/rector.png');
    @endphp

    <section class="border-b border-border bg-surface">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-xs font-medium text-on-surface-subtle">
                <a href="{{ route('home') }}" class="hover:text-primary hover:underline">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-primary">Profil</span>
            </nav>
            <div class="flex flex-col gap-2">
                <h1 class="font-display text-2xl font-bold text-primary sm:text-3xl lg:text-[36px] lg:leading-tight">
                    Profil Universitas Pendidikan Nusantara
                </h1>
                <p class="max-w-3xl text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">
                    Institusi pendidikan tinggi keguruan yang berkomitmen mencetak pendidik profesional, kreatif, dan berkarakter untuk kemajuan pendidikan Indonesia.
                </p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-12">
            <div class="overflow-hidden rounded-xl border border-border bg-surface lg:col-span-5">
                <img src="{{ asset('images/hero-campus.png') }}" alt="Gedung utama kampus Universitas Pendidikan Nusantara"
                    class="h-56 w-full object-cover sm:h-72 lg:h-full lg:min-h-[300px]">
            </div>
            <div class="flex flex-col justify-between gap-6 rounded-xl border border-border bg-surface p-6 lg:col-span-7 lg:p-8">
                <div class="flex flex-col gap-3">
                    <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-on-accent-soft">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                        Terakreditasi Unggul BAN-PT
                    </span>
                    <h2 class="font-title text-2xl font-bold text-primary">Universitas Pendidikan Nusantara</h2>
                    <p class="whitespace-pre-line text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">
                        {{ $settings['vision'] ?? 'Menjadi universitas pendidikan unggul yang melahirkan pendidik inovatif, berkarakter, dan berdaya saing global pada tahun 2035.' }}
                    </p>
                </div>
                <dl class="grid grid-cols-2 gap-4 border-t border-border pt-5 sm:grid-cols-4">
                    <div class="flex flex-col gap-0.5">
                        <dt class="text-xs font-medium text-on-surface-subtle">Program Studi</dt>
                        <dd class="font-display text-2xl font-bold tabular-nums text-primary">{{ $stats['programs'] }}</dd>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <dt class="text-xs font-medium text-on-surface-subtle">Perangkat Ajar</dt>
                        <dd class="font-display text-2xl font-bold tabular-nums text-primary">{{ number_format($stats['materials']) }}</dd>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <dt class="text-xs font-medium text-on-surface-subtle">Total Unduhan</dt>
                        <dd class="font-display text-2xl font-bold tabular-nums text-primary">{{ number_format($stats['downloads']) }}</dd>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <dt class="text-xs font-medium text-on-surface-subtle">Fasilitas</dt>
                        <dd class="font-display text-2xl font-bold tabular-nums text-primary">{{ $stats['facilities'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    <section class="border-y border-border bg-surface-subtle py-10 sm:py-14">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <article class="flex flex-col gap-3 rounded-xl border border-border bg-surface p-6">
                <header class="flex items-center gap-2.5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-accent-soft text-on-accent-soft">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">visibility</span>
                    </span>
                    <h2 class="font-title text-xl font-semibold text-primary">Visi</h2>
                </header>
                <p class="whitespace-pre-line text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">
                    {{ $settings['vision'] ?? 'Menjadi universitas rujukan nasional dalam inovasi kependidikan, riset terapan, dan pengembangan perangkat ajar digital berkarakter Pancasila.' }}
                </p>
            </article>

            <article class="flex flex-col gap-3 rounded-xl border border-border bg-surface p-6">
                <header class="flex items-center gap-2.5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-accent-soft text-on-accent-soft">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">flag</span>
                    </span>
                    <h2 class="font-title text-xl font-semibold text-primary">Misi</h2>
                </header>
                <p class="whitespace-pre-line text-pretty text-sm leading-relaxed text-on-surface-subtle sm:text-base">
                    {{ $settings['mission'] ?? "Menyelenggarakan pendidikan calon pendidik berbasis teknologi adaptif.\nMenyediakan repositori bahan ajar terbuka bagi dosen dan guru." }}
                </p>
            </article>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        <div class="flex flex-col items-center gap-8 rounded-xl border border-border bg-surface p-6 sm:flex-row sm:items-start lg:p-8">
            <div class="mx-auto w-44 shrink-0 overflow-hidden rounded-xl border-2 border-accent bg-surface-subtle sm:mx-0 sm:w-52">
                <img src="{{ $rectorPhoto }}" alt="Foto Rektor Universitas Pendidikan Nusantara"
                    class="h-56 w-full object-cover object-top sm:h-64">
            </div>
            <div class="flex min-w-0 flex-1 flex-col gap-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-secondary">Sambutan Rektor</span>
                <blockquote class="text-pretty text-base leading-relaxed text-on-surface sm:text-lg">
                    &ldquo;{{ $settings['rector_message'] ?? 'Pendidikan bermutu berawal dari pendidik yang terus belajar dan berbagi. Melalui portal dan repositori terbuka ini, kami menghadirkan perangkat ajar teruji untuk mendukung transformasi pembelajaran nasional.' }}&rdquo;
                </blockquote>
                <div class="flex flex-col gap-0.5 border-t border-border pt-4">
                    <span class="font-title text-base font-semibold text-primary sm:text-lg">{{ $settings['rector_name'] ?? 'Prof. Dr. H. Hendrawan Kusuma, M.Pd.' }}</span>
                    <span class="text-sm text-on-surface-subtle">{{ $settings['rector_title'] ?? 'Rektor Universitas Pendidikan Nusantara' }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-border bg-surface-subtle py-10 sm:py-14">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="flex items-start gap-3 rounded-xl border border-border bg-surface p-5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-surface-container text-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">location_on</span>
                </span>
                <div class="min-w-0">
                    <h3 class="font-title text-sm font-semibold text-primary">Alamat Kampus</h3>
                    <p class="mt-1 text-sm text-on-surface-subtle">{{ $settings['footer_address'] ?? 'Jl. Pendidikan No. 45, Kota Nusantara' }}</p>
                </div>
            </div>
            <div class="flex items-start gap-3 rounded-xl border border-border bg-surface p-5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-surface-container text-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">call</span>
                </span>
                <div class="min-w-0">
                    <h3 class="font-title text-sm font-semibold text-primary">Telepon</h3>
                    <p class="mt-1 break-words text-sm text-on-surface-subtle">{{ $settings['footer_phone'] ?? '(021) 555-0123' }}</p>
                </div>
            </div>
            <div class="flex items-start gap-3 rounded-xl border border-border bg-surface p-5 sm:col-span-2 lg:col-span-1">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-surface-container text-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">mail</span>
                </span>
                <div class="min-w-0">
                    <h3 class="font-title text-sm font-semibold text-primary">Email Resmi</h3>
                    <p class="mt-1 break-all text-sm text-on-surface-subtle">{{ $settings['footer_email'] ?? 'info@univ.ac.id' }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
