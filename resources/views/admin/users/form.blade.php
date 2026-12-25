@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('subtitle', $user->exists ? 'Perbarui data akun dan hak akses panel admin' : 'Buat akun admin atau editor baru')

@section('content')
    @php
        $isEdit = $user->exists;
        $inputClass = 'min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary';
        $labelClass = 'text-xs font-semibold text-on-surface sm:text-sm';
    @endphp

    <form method="POST"
        action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}"
        class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Informasi Akun</h2>
                    <p class="text-sm text-on-surface-subtle">Identitas dan kredensial pengguna panel admin.</p>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="name" class="{{ $labelClass }}">Nama Lengkap <span class="text-red-600">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" required placeholder="Contoh: Admin Portal"
                        @class([$inputClass, 'border-red-400' => $errors->has('name')])>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="{{ $labelClass }}">Email <span class="text-red-600">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="nama@univ.ac.id"
                        @class([$inputClass, 'border-red-400' => $errors->has('email')])>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="{{ $labelClass }}">
                        Kata Sandi @if (! $isEdit)<span class="text-red-600">*</span>@else <span class="font-normal text-on-surface-subtle">(kosongkan jika tidak diganti)</span>@endif
                    </label>
                    <input id="password" type="password" name="password" @required(! $isEdit) autocomplete="new-password"
                        placeholder="{{ $isEdit ? 'Biarkan kosong untuk mempertahankan kata sandi' : 'Minimal 8 karakter' }}"
                        @class([$inputClass, 'border-red-400' => $errors->has('password')])>
                </div>
            </section>
        </div>

        <aside class="flex flex-col gap-6 lg:col-span-4 lg:sticky lg:top-24">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Hak Akses</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="role" class="{{ $labelClass }}">Role <span class="text-red-600">*</span></label>
                    <select id="role" name="role" required @class([$inputClass, 'border-red-400' => $errors->has('role')])>
                        <option value="editor" @selected(old('role', $user->role ?? 'editor') === 'editor')>Editor</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    </select>
                    <p class="text-xs leading-relaxed text-on-surface-subtle">
                        Editor dapat mengelola berita, pengumuman, dan perangkat ajar. Admin memiliki akses penuh termasuk data master dan pengguna.
                    </p>
                </div>

                <label class="flex items-start gap-2.5 rounded-lg border border-border bg-surface-subtle p-3 text-sm">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $isEdit ? $user->is_active : true))
                        class="mt-0.5 h-4 w-4 rounded border-outline text-primary focus:ring-secondary">
                    <span>
                        <span class="block font-semibold text-on-surface">Akun aktif</span>
                        <span class="block text-xs text-on-surface-subtle">Akun nonaktif tidak dapat masuk ke panel admin.</span>
                    </span>
                </label>

                <div class="flex flex-col gap-2 border-t border-border pt-4">
                    <button type="submit"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </section>
        </aside>
    </form>
@endsection
