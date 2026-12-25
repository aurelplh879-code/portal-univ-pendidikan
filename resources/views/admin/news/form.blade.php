@extends('layouts.admin')

@section('title', $news->exists ? 'Edit Berita' : 'Tambah Berita')
@section('subtitle', $news->exists ? 'Perbarui konten berita kampus' : 'Tulis berita baru untuk halaman publik')

@section('content')
    @php
        $isEdit = $news->exists;
        $inputClass = 'min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary';
        $labelClass = 'text-xs font-semibold text-on-surface sm:text-sm';
    @endphp

    <form method="POST" action="{{ $isEdit ? route('admin.news.update', $news) : route('admin.news.store') }}"
        enctype="multipart/form-data" class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Konten Berita</h2>
                    <p class="text-sm text-on-surface-subtle">Judul, ringkasan, dan isi berita yang akan tampil di portal publik.</p>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="title" class="{{ $labelClass }}">Judul <span class="text-red-600">*</span></label>
                    <input id="title" name="title" value="{{ old('title', $news->title) }}" required
                        placeholder="Contoh: UPN Gelar Seminar Nasional Pendidikan"
                        @class([$inputClass, 'border-red-400' => $errors->has('title')])>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="slug" class="{{ $labelClass }}">Slug <span class="font-normal text-on-surface-subtle">(opsional)</span></label>
                    <input id="slug" name="slug" value="{{ old('slug', $news->slug) }}" placeholder="otomatis dari judul"
                        @class([$inputClass, 'border-red-400' => $errors->has('slug')])>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="excerpt" class="{{ $labelClass }}">Ringkasan <span class="text-red-600">*</span></label>
                    <textarea id="excerpt" name="excerpt" rows="3" required placeholder="Ringkasan singkat berita..."
                        @class([$inputClass, 'border-red-400' => $errors->has('excerpt')])>{{ old('excerpt', $news->excerpt) }}</textarea>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="content" class="{{ $labelClass }}">Isi Berita <span class="text-red-600">*</span></label>
                    <textarea id="content" name="content" rows="10" required placeholder="Tulis isi berita lengkap..."
                        @class([$inputClass, 'border-red-400' => $errors->has('content')])>{{ old('content', $news->content) }}</textarea>
                </div>
            </section>

            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Gambar Sampul</h2>
                    <p class="text-sm text-on-surface-subtle">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                </div>

                @if ($isEdit && $news->thumbnail_path)
                    <div class="overflow-hidden rounded-lg border border-border bg-surface-subtle">
                        <img src="{{ \App\Support\Media::url($news->thumbnail_path) }}" alt="Sampul {{ $news->title }}" class="h-40 w-full object-cover">
                    </div>
                    <p class="text-xs text-on-surface-subtle">Gambar saat ini aktif. Unggah gambar baru untuk menggantinya.</p>
                @endif

                <div x-data="{ fileName: '' }">
                    <label for="thumbnail"
                        class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-outline bg-surface-subtle/60 px-4 py-7 text-center transition-colors hover:border-secondary">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-container text-secondary">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">image</span>
                        </span>
                        <span class="text-sm font-semibold text-primary">Klik untuk memilih gambar sampul</span>
                        <span class="text-xs text-on-surface-subtle">JPG, PNG, WEBP &middot; Maks. 2 MB</span>
                        <span class="text-xs font-medium text-secondary" x-show="fileName" x-text="'Dipilih: ' + fileName" x-cloak></span>
                        <input id="thumbnail" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="sr-only"
                            x-on:change="fileName = $event.target.files[0]?.name ?? ''">
                    </label>
                    @error('thumbnail')
                        <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </section>
        </div>

        <aside class="flex flex-col gap-6 lg:col-span-4 lg:sticky lg:top-24">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Publikasi</h2>
                <div class="flex flex-col gap-1.5">
                    <label for="status" class="{{ $labelClass }}">Status <span class="text-red-600">*</span></label>
                    <select id="status" name="status" required @class([$inputClass, 'border-red-400' => $errors->has('status')])>
                        <option value="draft" @selected(old('status', $news->status ?? 'draft') === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $news->status) === 'published')>Published</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="published_at" class="{{ $labelClass }}">Tanggal Terbit</label>
                    <input id="published_at" type="datetime-local" name="published_at"
                        value="{{ old('published_at', $news->published_at?->format('Y-m-d\TH:i')) }}"
                        @class([$inputClass, 'border-red-400' => $errors->has('published_at')])>
                    <p class="text-xs text-on-surface-subtle">Kosongkan untuk mengisi otomatis saat status Published.</p>
                </div>
                <div class="flex flex-col gap-2 border-t border-border pt-4">
                    <button type="submit"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}
                    </button>
                    <a href="{{ route('admin.news.index') }}"
                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </section>
        </aside>
    </form>
@endsection
