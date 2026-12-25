@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('subtitle', 'Kelola akun admin dan editor yang dapat mengakses panel')

@section('content')
    @php
        $hasFilter = filled(request('q')) || filled(request('role'));
    @endphp

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <h2 class="font-title text-lg font-semibold text-primary">Daftar Pengguna</h2>
            <p class="text-sm text-on-surface-subtle">{{ number_format($users->total()) }} pengguna terdaftar.</p>
        </div>
        <a href="{{ route('admin.users.create') }}"
            class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary sm:w-auto">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
            Tambah Pengguna
        </a>
    </div>

    <section class="mt-5 rounded-xl border border-border bg-surface p-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-end">
            <div class="flex min-w-0 flex-1 flex-col gap-1.5 sm:max-w-md">
                <label for="user-q" class="text-xs font-semibold text-on-surface">Pencarian</label>
                <div class="relative">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-subtle" aria-hidden="true">search</span>
                    <input id="user-q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
                        class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface py-2 pl-10 pr-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                </div>
            </div>
            <div class="flex min-w-0 flex-col gap-1.5 sm:w-40">
                <label for="user-role" class="text-xs font-semibold text-on-surface">Role</label>
                <select id="user-role" name="role"
                    class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-2.5 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                    <option value="">Semua role</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="editor" @selected(request('role') === 'editor')>Editor</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary sm:flex-none">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_alt</span>
                    Filter
                </button>
                @if ($hasFilter)
                    <a href="{{ route('admin.users.index') }}"
                        class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface hover:bg-surface-subtle sm:flex-none">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <section class="mt-5 overflow-hidden rounded-xl border border-border bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-border bg-surface-subtle text-xs font-semibold text-on-surface-subtle">
                        <th scope="col" class="px-5 py-3">Nama</th>
                        <th scope="col" class="px-4 py-3">Email</th>
                        <th scope="col" class="px-4 py-3">Role</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($users as $user)
                        <tr class="hover:bg-surface-subtle">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-secondary text-xs font-bold text-white" aria-hidden="true">
                                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="break-words font-medium text-on-surface">{{ $user->name }}</p>
                                        @if ($user->is(auth()->user()))
                                            <p class="text-xs text-on-surface-subtle">Akun Anda</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 break-all text-on-surface-subtle">{{ $user->email }}</td>
                            <td class="px-4 py-3.5">
                                @if ($user->role === 'admin')
                                    <span class="inline-flex items-center rounded-full bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">Admin</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-surface-container px-2 py-0.5 text-[11px] font-semibold leading-4 text-primary">Editor</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($user->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-status-published px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-status-published whitespace-nowrap">
                                        <span class="h-1.5 w-1.5 rounded-full bg-on-status-published" aria-hidden="true"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-status-draft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-status-draft whitespace-nowrap">
                                        <span class="h-1.5 w-1.5 rounded-full bg-on-status-draft" aria-hidden="true"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="inline-flex min-h-[36px] items-center justify-center rounded-md border border-border bg-surface px-2.5 py-1.5 text-xs font-semibold text-primary transition-colors hover:bg-surface-subtle">
                                        Edit
                                    </a>
                                    @if (! $user->is(auth()->user()))
                                        <x-delete-button :action="route('admin.users.destroy', $user)"
                                            title="Hapus Pengguna"
                                            :message="'Akun '.$user->name.' akan dihapus permanen. Lanjutkan?'" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-on-surface-subtle">
                                @if ($hasFilter)
                                    Tidak ada pengguna yang cocok dengan filter.
                                @else
                                    Belum ada pengguna. Klik "Tambah Pengguna" untuk membuat akun.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-pagination :paginator="$users" class="mt-5" />
@endsection
