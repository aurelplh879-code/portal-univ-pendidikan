<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') &mdash; Portal UPN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-subtle font-sans text-on-surface antialiased">
    @php
        $user = auth()->user();
        $isAdmin = $user->isAdmin();
        $initial = mb_strtoupper(mb_substr($user->name, 0, 1));
        $navGroups = [
            'Utama' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ],
            'Konten & Akademik' => array_values(array_filter([
                ['label' => 'Berita', 'route' => 'admin.news.index', 'icon' => 'article', 'active' => request()->routeIs('admin.news.*')],
                ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'icon' => 'campaign', 'active' => request()->routeIs('admin.announcements.*')],
                ['label' => 'Perangkat Ajar', 'route' => 'admin.teaching-materials.index', 'icon' => 'folder_open', 'active' => request()->routeIs('admin.teaching-materials.*')],
                $isAdmin ? ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'icon' => 'menu_book', 'active' => request()->routeIs('admin.study-programs.*')] : null,
                $isAdmin ? ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'apartment', 'active' => request()->routeIs('admin.facilities.*')] : null,
            ])),
            'Sistem' => array_values(array_filter([
                $isAdmin ? ['label' => 'Pengaturan Profil', 'route' => 'admin.settings.index', 'icon' => 'settings', 'active' => request()->routeIs('admin.settings.*')] : null,
                $isAdmin ? ['label' => 'Manajemen Pengguna', 'route' => 'admin.users.index', 'icon' => 'group', 'active' => request()->routeIs('admin.users.*')] : null,
            ])),
        ];
    @endphp

    <div x-data="{ drawer: false }" x-on:keydown.escape.window="drawer = false" class="flex min-h-screen">
        <div x-show="drawer" x-cloak x-transition.opacity x-on:click="drawer = false"
            class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden" aria-hidden="true"></div>

        <aside id="admin-sidebar" aria-label="Navigasi Admin"
            class="fixed inset-y-0 left-0 z-50 flex w-60 max-w-[85vw] flex-col justify-between overflow-y-auto border-r border-white/10 bg-primary text-on-primary lg:sticky lg:top-0 lg:z-auto lg:h-screen lg:translate-x-0"
            :class="drawer ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="flex flex-col">
                <div class="flex h-16 items-center gap-2.5 border-b border-white/10 px-5 lg:h-20">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-accent bg-secondary text-accent">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                    </span>
                    <div class="flex min-w-0 flex-col">
                        <span class="truncate font-title text-base font-bold leading-tight text-white">Panel Admin</span>
                        <span class="truncate text-[11px] font-semibold uppercase tracking-wide text-white/70">UP Nusantara</span>
                    </div>
                    <button type="button" x-on:click="drawer = false" aria-label="Tutup menu admin"
                        class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-md text-white/80 hover:bg-white/10 lg:hidden">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <nav class="flex flex-col gap-6 p-4">
                    @foreach ($navGroups as $group => $items)
                        @if (count($items))
                            <div class="flex flex-col gap-1">
                                <span class="px-2 pb-1 text-[11px] font-semibold uppercase tracking-wider text-white/55">{{ $group }}</span>
                                @foreach ($items as $item)
                                    <a href="{{ route($item['route']) }}" x-on:click="drawer = false"
                                        class="flex min-h-[44px] items-center gap-2.5 rounded-md px-3 text-sm font-medium transition-colors {{ $item['active'] ? 'bg-secondary text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}"
                                        @if ($item['active']) aria-current="page" @endif>
                                        <span class="material-symbols-outlined text-[20px] {{ $item['active'] ? 'text-accent' : '' }}" aria-hidden="true">{{ $item['icon'] }}</span>
                                        <span class="truncate">{{ $item['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                </nav>
            </div>

            <div class="border-t border-white/10 p-4">
                <a href="{{ route('home') }}"
                    class="flex min-h-[44px] items-center gap-2.5 rounded-md px-3 text-sm font-medium text-white/80 transition-colors hover:bg-white/10 hover:text-white">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">open_in_new</span>
                    <span>Lihat Portal Publik</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit"
                        class="flex min-h-[44px] w-full items-center gap-2.5 rounded-md px-3 text-sm font-medium text-white/80 transition-colors hover:bg-white/10 hover:text-white">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-border bg-surface px-4 sm:px-6 lg:h-20 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" x-on:click="drawer = true" aria-label="Buka menu admin" aria-controls="admin-sidebar"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-border bg-surface text-primary hover:bg-surface-subtle lg:hidden">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
                    </button>
                    <div class="flex min-w-0 flex-col">
                        <span class="truncate font-title text-base font-bold leading-tight text-primary sm:text-lg">@yield('title', 'Panel Admin')</span>
                        <span class="hidden truncate text-xs text-on-surface-subtle sm:block">@yield('subtitle', 'Ringkasan aktivitas portal akademik & repositori perangkat ajar')</span>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <div class="flex items-center gap-2 rounded-md border border-border bg-surface-subtle px-2 py-1 sm:px-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-secondary text-xs font-bold text-white" aria-hidden="true">{{ $initial }}</span>
                        <div class="hidden min-w-0 flex-col xl:flex">
                            <span class="max-w-[160px] truncate text-sm font-semibold leading-tight text-on-surface">{{ $user->name }}</span>
                            <span class="max-w-[160px] truncate text-[11px] text-on-surface-subtle">{{ $user->email }}</span>
                        </div>
                        <span class="ml-0.5 inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold leading-4 whitespace-nowrap {{ $isAdmin ? 'bg-accent-soft text-on-accent-soft' : 'bg-surface-container text-primary' }}">
                            {{ $isAdmin ? 'Admin' : 'Editor' }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" aria-label="Keluar dari panel admin"
                            class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-md border border-border bg-surface px-3 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-subtle">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('success') || session('error') || $errors->any())
                    <div class="mb-6">
                        <x-alerts />
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
