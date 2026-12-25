<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Portal Admin &mdash; Universitas Pendidikan Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-subtle font-sans text-on-surface antialiased">
    <div class="flex min-h-screen">
        {{-- Panel identitas (desktop) --}}
        <aside class="relative hidden w-[46%] overflow-hidden bg-primary p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <img src="{{ asset('images/hero-campus.png') }}" alt="" aria-hidden="true"
                class="absolute inset-0 h-full w-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-b from-primary via-primary/90 to-primary/80" aria-hidden="true"></div>

            <div class="relative flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-accent bg-primary text-accent">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">school</span>
                </span>
                <div class="flex flex-col">
                    <span class="font-title text-lg font-bold leading-tight">Universitas Pendidikan Nusantara</span>
                    <span class="text-xs font-semibold uppercase tracking-wide text-white/70">Portal Akademik &amp; Repositori</span>
                </div>
            </div>

            <div class="relative flex max-w-lg flex-col gap-4">
                <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-on-accent-soft">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                    Terakreditasi Unggul BAN-PT
                </span>
                <h2 class="text-balance font-display text-3xl font-bold leading-tight">
                    Kelola konten akademik dan repositori perangkat ajar dalam satu panel terpadu.
                </h2>
                <p class="text-pretty text-sm leading-relaxed text-slate-200">
                    Panel admin digunakan oleh administrator dan editor untuk mengelola berita, pengumuman, perangkat ajar, serta data master portal universitas.
                </p>
            </div>

            <p class="relative text-xs text-white/60">&copy; {{ date('Y') }} Universitas Pendidikan Nusantara</p>
        </aside>

        {{-- Form login --}}
        <main class="flex min-w-0 flex-1 flex-col items-center justify-center px-4 py-10 sm:px-6 lg:px-10">
            <div class="w-full max-w-md">
                <div class="mb-6 flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-accent bg-primary text-accent">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
                    </span>
                    <div class="flex min-w-0 flex-col">
                        <span class="truncate font-title text-base font-bold leading-tight text-primary">UP Nusantara</span>
                        <span class="text-[11px] font-semibold uppercase tracking-wide text-on-surface-subtle">Portal Admin</span>
                    </div>
                </div>

                <div class="rounded-xl border border-border bg-surface p-5 shadow-sm sm:p-8">
                    <div class="mb-6 flex flex-col gap-1.5">
                        <h1 class="font-display text-2xl font-bold text-primary">Masuk Panel Admin</h1>
                        <p class="text-sm text-on-surface-subtle">Gunakan email dan kata sandi akun admin atau editor Anda.</p>
                    </div>

                    <x-alerts />

                    <form method="POST" action="{{ route('login.store') }}" class="mt-5 flex flex-col gap-4">
                        @csrf
                        <div class="flex flex-col gap-1.5">
                            <label for="email" class="text-sm font-semibold text-on-surface">Email</label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-subtle" aria-hidden="true">mail</span>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                    autocomplete="username" placeholder="nama@univ.ac.id"
                                    class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface py-2 pl-10 pr-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5" x-data="{ show: false }">
                            <label for="password" class="text-sm font-semibold text-on-surface">Kata Sandi</label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-subtle" aria-hidden="true">lock</span>
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                    x-bind:type="show ? 'text' : 'password'" placeholder="Masukkan kata sandi"
                                    class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface py-2 pl-10 pr-12 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                                <button type="button" x-on:click="show = !show" x-bind:aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    class="absolute right-1 top-1/2 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-md text-on-surface-subtle hover:bg-surface-subtle">
                                    <span class="material-symbols-outlined text-[20px]" x-show="!show" aria-hidden="true">visibility</span>
                                    <span class="material-symbols-outlined text-[20px]" x-show="show" x-cloak aria-hidden="true">visibility_off</span>
                                </button>
                            </div>
                        </div>

                        <label class="inline-flex items-center gap-2 text-sm text-on-surface-subtle">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                                class="h-4 w-4 rounded border-outline text-primary focus:ring-secondary">
                            Ingat saya di perangkat ini
                        </label>

                        <button type="submit"
                            class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                            Masuk
                        </button>
                    </form>
                </div>

                <p class="mt-5 text-center text-sm text-on-surface-subtle">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-semibold text-secondary hover:underline">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                        Kembali ke portal publik
                    </a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>
