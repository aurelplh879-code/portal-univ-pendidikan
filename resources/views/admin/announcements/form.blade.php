@extends('layouts.admin')

@section('title', $announcement->exists ? 'Edit Pengumuman' : 'Tambah Pengumuman')
@section('subtitle', $announcement->exists ? 'Perbarui informasi pengumuman kampus' : 'Buat pengumuman baru untuk halaman publik')

@section('content')
    @php
        $isEdit = $announcement->exists;
        $inputClass = 'min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary';
        $labelClass = 'text-xs font-semibold text-on-surface sm:text-sm';
    @endphp

    <form method="POST"
        action="{{ $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
        class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Konten Pengumuman</h2>
                    <p class="text-sm text-on-surface-subtle">Informasi yang akan ditampilkan kepada mahasiswa, dosen, dan pengunjung portal.</p>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="title" class="{{ $labelClass }}">Judul <span class="text-red-600">*</span></label>
                    <input id="title" name="title" value="{{ old('title', $announcement->title) }}" required
                        placeholder="Contoh: Jadwal Ujian Tengah Semester"
                        @class([$inputClass, 'border-red-400' => $errors->has('title')])>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="slug" class="{{ $labelClass }}">Slug <span class="font-normal text-on-surface-subtle">(opsional)</span></label>
                    <input id="slug" name="slug" value="{{ old('slug', $announcement->slug) }}" placeholder="otomatis dari judul"
                        @class([$inputClass, 'border-red-400' => $errors->has('slug')])>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="content" class="{{ $labelClass }}">Isi Pengumuman <span class="text-red-600">*</span></label>
                    <textarea id="content" name="content" rows="9" required placeholder="Tulis isi pengumuman lengkap..."
                        @class([$inputClass, 'border-red-400' => $errors->has('content')])>{{ old('content', $announcement->content) }}</textarea>
                </div>
            </section>
        </div>

        <aside class="flex flex-col gap-6 lg:col-span-4 lg:sticky lg:top-24">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Publikasi</h2>
                <div class="flex flex-col gap-1.5">
                    <label for="status" class="{{ $labelClass }}">Status <span class="text-red-600">*</span></label>
                    <select id="status" name="status" required @class([$inputClass, 'border-red-400' => $errors->has('status')])>
                        <option value="draft" @selected(old('status', $announcement->status ?? 'draft') === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $announcement->status) === 'published')>Published</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="published_at" class="{{ $labelClass }}">Tanggal Terbit</label>
                    <input id="published_at" type="datetime-local" name="published_at"
                        value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}"
                        @class([$inputClass, 'border-red-400' => $errors->has('published_at')])>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="expires_at" class="{{ $labelClass }}">Berlaku Hingga</label>
                    <input id="expires_at" type="datetime-local" name="expires_at"
                        value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d\TH:i')) }}"
                        @class([$inputClass, 'border-red-400' => $errors->has('expires_at')])>
                </div>

                <label class="flex items-start gap-2.5 rounded-lg border border-border bg-surface-subtle p-3 text-sm">
                    <input type="hidden" name="is_pinned" value="0">
                    <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $announcement->is_pinned))
                        class="mt-0.5 h-4 w-4 rounded border-outline text-primary focus:ring-secondary">
                    <span>
                        <span class="block font-semibold text-on-surface">Tandai sebagai Penting</span>
                        <span class="block text-xs text-on-surface-subtle">Pengumuman akan ditempatkan di urutan teratas dan diberi badge Penting.</span>
                    </span>
                </label>

                <div class="flex flex-col gap-2 border-t border-border pt-4">
                    <button type="submit"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}
                    </button>
                    <a href="{{ route('admin.announcements.index') }}"
                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </section>
        </aside>
    </form>
@endsection
