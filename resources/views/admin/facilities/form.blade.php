@extends('layouts.admin')

@section('title', $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')
@section('subtitle', $facility->exists ? 'Perbarui data fasilitas kampus' : 'Tambahkan fasilitas kampus baru')

@section('content')
    @php
        $isEdit = $facility->exists;
        $inputClass = 'min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary';
        $labelClass = 'text-xs font-semibold text-on-surface sm:text-sm';
    @endphp

    <form method="POST"
        action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
        enctype="multipart/form-data" class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Informasi Fasilitas</h2>
                    <p class="text-sm text-on-surface-subtle">Data fasilitas yang tampil di halaman publik kampus.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="name" class="{{ $labelClass }}">Nama Fasilitas <span class="text-red-600">*</span></label>
                        <input id="name" name="name" value="{{ old('name', $facility->name) }}" required placeholder="Contoh: Lab Microteaching"
                            @class([$inputClass, 'border-red-400' => $errors->has('name')])>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="slug" class="{{ $labelClass }}">Slug <span class="font-normal text-on-surface-subtle">(opsional)</span></label>
                        <input id="slug" name="slug" value="{{ old('slug', $facility->slug) }}" placeholder="otomatis dari nama"
                            @class([$inputClass, 'border-red-400' => $errors->has('slug')])>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="category" class="{{ $labelClass }}">Kategori <span class="text-red-600">*</span></label>
                        <select id="category" name="category" required @class([$inputClass, 'border-red-400' => $errors->has('category')])>
                            <option value="">Pilih kategori</option>
                            @foreach (\App\Models\Facility::CATEGORY_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected(old('category', $facility->category) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="location" class="{{ $labelClass }}">Lokasi</label>
                        <input id="location" name="location" value="{{ old('location', $facility->location) }}" placeholder="Contoh: Gedung A Lt. 2"
                            @class([$inputClass, 'border-red-400' => $errors->has('location')])>
                    </div>
                    <div class="flex flex-col gap-1.5 sm:max-w-xs">
                        <label for="capacity" class="{{ $labelClass }}">Kapasitas (orang)</label>
                        <input id="capacity" type="number" min="0" name="capacity" value="{{ old('capacity', $facility->capacity) }}" placeholder="40"
                            @class([$inputClass, 'border-red-400' => $errors->has('capacity')])>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="description" class="{{ $labelClass }}">Deskripsi <span class="text-red-600">*</span></label>
                    <textarea id="description" name="description" rows="6" required placeholder="Deskripsi fasilitas..."
                        @class([$inputClass, 'border-red-400' => $errors->has('description')])>{{ old('description', $facility->description) }}</textarea>
                </div>
            </section>
        </div>

        <aside class="flex flex-col gap-6 lg:col-span-4 lg:sticky lg:top-24">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Foto &amp; Publikasi</h2>

                @if ($isEdit && $facility->image_path)
                    <div class="overflow-hidden rounded-lg border border-border bg-surface-subtle">
                        <img src="{{ \App\Support\Media::url($facility->image_path) }}" alt="{{ $facility->name }}" class="h-36 w-full object-cover">
                    </div>
                @endif

                <div class="flex flex-col gap-1.5">
                    <label for="image" class="{{ $labelClass }}">Foto Fasilitas <span class="font-normal text-on-surface-subtle">(opsional)</span></label>
                    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        class="w-full min-w-0 rounded-md border border-border bg-surface text-sm text-on-surface-subtle file:mr-3 file:min-h-[42px] file:border-0 file:bg-surface-subtle file:px-3 file:text-sm file:font-semibold file:text-primary">
                    <p class="text-xs text-on-surface-subtle">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    @error('image')
                        <p class="text-xs font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-start gap-2.5 rounded-lg border border-border bg-surface-subtle p-3 text-sm">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $isEdit ? $facility->is_featured : false))
                        class="mt-0.5 h-4 w-4 rounded border-outline text-primary focus:ring-secondary">
                    <span>
                        <span class="block font-semibold text-on-surface">Tampilkan sebagai fasilitas unggulan</span>
                        <span class="block text-xs text-on-surface-subtle">Fasilitas unggulan diprioritaskan pada beranda dan katalog.</span>
                    </span>
                </label>

                <div class="flex flex-col gap-2 border-t border-border pt-4">
                    <button type="submit"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}
                    </button>
                    <a href="{{ route('admin.facilities.index') }}"
                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </section>
        </aside>
    </form>
@endsection
