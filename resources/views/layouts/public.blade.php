<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Universitas Pendidikan Nusantara') &mdash; Portal UPN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface font-sans text-on-surface antialiased">
    @php
        $footer = \App\Models\SiteSetting::pluck('value', 'key');
        $navLinks = [
            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
            ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
            ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => request()->routeIs('study-programs.*')],
            ['label' => 'Perangkat Ajar', 'route' => 'materials.index', 'active' => request()->routeIs('materials.*')],
            ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
            ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => request()->routeIs('announcements.*')],
            ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
        ];
    @endphp

    <header x-data="{ open: false }" x-on:keydown.escape.window="open = false"
        class="sticky top-0 z-40 border-b border-border bg-surface/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:h-20 lg:px-8">
            <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center gap-2.5" aria-label="Beranda Universitas Pendidikan Nusantara">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-accent bg-primary text-accent">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
                </span>
                <span class="flex min-w-0 flex-col">
                    <span class="truncate font-title text-sm font-bold leading-tight text-primary sm:text-base">
                        <span class="lg:hidden">UP Nusantara</span>
                        <span class="hidden lg:inline">Universitas Pendidikan Nusantara</span>
                    </span>
                    <span class="truncate text-[11px] font-semibold uppercase tracking-wide text-on-surface-subtle">
                        <span class="lg:hidden">Portal Akademik</span>
                        <span class="hidden lg:inline">Portal Akademik &amp; Repositori</span>
                    </span>
                </span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden items-center gap-4 xl:gap-6 lg:flex">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                        class="whitespace-nowrap text-sm font-medium transition-colors {{ $link['active'] ? 'border-b-2 border-accent pb-0.5 text-primary' : 'text-on-surface-subtle hover:text-primary' }}"
                        @if ($link['active']) aria-current="page" @endif>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden shrink-0 lg:block">
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 whitespace-nowrap rounded-md bg-primary px-4 py-2 text-sm font-semibold text-on-primary transition-colors hover:bg-secondary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                    <span>{{ auth()->check() ? 'Panel Admin' : 'Login Admin' }}</span>
                </a>
            </div>

            <button type="button" x-on:click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-border bg-surface text-on-surface transition-colors hover:bg-surface-subtle lg:hidden">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-show="!open">menu</span>
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-show="open" x-cloak>close</span>
            </button>
        </div>

        <nav id="mobile-nav" x-show="open" x-cloak x-transition.opacity aria-label="Navigasi Mobile"
            class="border-t border-border bg-surface px-4 pb-4 pt-3 lg:hidden">
            <div class="flex flex-col gap-1">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}" x-on:click="open = false"
                        class="flex min-h-[44px] items-center rounded-md px-3 text-sm font-semibold {{ $link['active'] ? 'bg-surface-subtle text-primary' : 'text-on-surface-subtle hover:bg-surface-subtle hover:text-primary' }}"
                        @if ($link['active']) aria-current="page" @endif>
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <div class="mt-2 border-t border-border pt-3">
                    <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md bg-primary px-4 py-2 text-sm font-semibold text-on-primary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                        {{ auth()->check() ? 'Panel Admin' : 'Login Admin' }}
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @if (session('success') || session('error') || $errors->any())
            <div class="mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                <x-alerts />
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-primary text-slate-200">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
            <div class="sm:col-span-2 lg:col-span-1">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-accent bg-primary text-accent">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
                    </span>
                    <span class="font-title text-base font-bold text-white">Universitas Pendidikan Nusantara</span>
                </div>
                <p class="mt-4 text-sm leading-relaxed text-slate-300">
                    Mencetak pendidik unggul, inovatif, dan berkarakter melalui pendidikan keguruan bermutu serta repositori perangkat ajar terbuka.
                </p>
            </div>

            <div class="text-sm">
                <h3 class="font-title font-semibold text-white">Tautan Cepat</h3>
                <ul class="mt-3 space-y-2">
                    <li><a href="{{ route('profile') }}" class="text-slate-300 transition-colors hover:text-amber-300">Profil Institusi</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="text-slate-300 transition-colors hover:text-amber-300">Program Studi</a></li>
                    <li><a href="{{ route('materials.index') }}" class="text-slate-300 transition-colors hover:text-amber-300">Repositori Perangkat Ajar</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="text-slate-300 transition-colors hover:text-amber-300">Fasilitas Kampus</a></li>
                </ul>
            </div>

            <div class="text-sm">
                <h3 class="font-title font-semibold text-white">Informasi</h3>
                <ul class="mt-3 space-y-2">
                    <li><a href="{{ route('news.index') }}" class="text-slate-300 transition-colors hover:text-amber-300">Berita Kampus</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="text-slate-300 transition-colors hover:text-amber-300">Pengumuman</a></li>
                    <li><a href="{{ route('login') }}" class="text-slate-300 transition-colors hover:text-amber-300">Portal Admin</a></li>
                </ul>
            </div>

            <div class="text-sm">
                <h3 class="font-title font-semibold text-white">Kontak</h3>
                <ul class="mt-3 space-y-2 text-slate-300">
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-amber-300" aria-hidden="true">location_on</span>
                        <span>{{ $footer['footer_address'] ?? 'Jl. Pendidikan No. 45, Kota Nusantara' }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-amber-300" aria-hidden="true">call</span>
                        <span>{{ $footer['footer_phone'] ?? '(021) 555-0123' }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-amber-300" aria-hidden="true">mail</span>
                        <span class="break-all">{{ $footer['footer_email'] ?? 'info@univ.ac.id' }}</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 px-4 py-5 text-center text-xs text-slate-400 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} {{ $footer['footer_copyright'] ?? 'Universitas Pendidikan Nusantara' }}. Seluruh hak cipta dilindungi.
        </div>
    </footer>
</body>
</html>
