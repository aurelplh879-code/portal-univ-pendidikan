@extends('layouts.admin')

@section('title', $program->exists ? 'Edit Program Studi' : 'Tambah Program Studi')
@section('subtitle', $program->exists ? 'Perbarui data program studi' : 'Tambahkan program studi baru ke portal')

@section('content')
    @php
        $isEdit = $program->exists;
        $inputClass = 'min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary';
        $labelClass = 'text-xs font-semibold text-on-surface sm:text-sm';
    @endphp

    <form method="POST"
        action="{{ $isEdit ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}"
        enctype="multipart/form-data" class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Identitas Program Studi</h2>
                    <p class="text-sm text-on-surface-subtle">Data dasar program studi yang tampil pada katalog publik.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="code" class="{{ $labelClass }}">Kode Program Studi <span class="text-red-600">*</span></label>
                        <input id="code" name="code" value="{{ old('code', $program->code) }}" required placeholder="Contoh: PEND-INF"
                            @class([$inputClass, 'border-red-400' => $errors->has('code')])>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="degree" class="{{ $labelClass }}">Jenjang <span class="text-red-600">*</span></label>
                        <select id="degree" name="degree" required @class([$inputClass, 'border-red-400' => $errors->has('degree')])>
                            <option value="">Pilih jenjang</option>
                            @foreach (\App\Models\StudyProgram::DEGREES as $degree)
                                <option value="{{ $degree }}" @selected(old('degree', $program->degree) === $degree)>{{ $degree }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5 sm:col-span-2">
                        <label for="name" class="{{ $labelClass }}">Nama Program Studi <span class="text-red-600">*</span></label>
                        <input id="name" name="name" value="{{ old('name', $program->name) }}" required placeholder="Contoh: Pendidikan Informatika"
                            @class([$inputClass, 'border-red-400' => $errors->has('name')])>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="slug" class="{{ $labelClass }}">Slug <span class="font-normal text-on-surface-subtle">(opsional)</span></label>
                        <input id="slug" name="slug" value="{{ old('slug', $program->slug) }}" placeholder="otomatis dari nama"
                            @class([$inputClass, 'border-red-400' => $errors->has('slug')])>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="accreditation" class="{{ $labelClass }}">Akreditasi</label>
                        <input id="accreditation" name="accreditation" value="{{ old('accreditation', $program->accreditation) }}" placeholder="Contoh: Unggul"
                            @class([$inputClass, 'border-red-400' => $errors->has('accreditation')])>
                    </div>
                    <div class="flex flex-col gap-1.5 sm:col-span-2">
                        <label for="faculty" class="{{ $labelClass }}">Fakultas <span class="text-red-600">*</span></label>
                        <input id="faculty" name="faculty" value="{{ old('faculty', $program->faculty) }}" required placeholder="Contoh: Fakultas Pendidikan Teknologi"
                            @class([$inputClass, 'border-red-400' => $errors->has('faculty')])>
                    </div>
                </div>
            </section>

            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Deskripsi Program Studi</h2>
                    <p class="text-sm text-on-surface-subtle">Ringkasan tampil di kartu katalog, deskripsi lengkap tampil di halaman detail.</p>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="summary" class="{{ $labelClass }}">Ringkasan <span class="text-red-600">*</span></label>
                    <textarea id="summary" name="summary" rows="3" required placeholder="Ringkasan singkat program studi..."
                        @class([$inputClass, 'border-red-400' => $errors->has('summary')])>{{ old('summary', $program->summary) }}</textarea>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="description" class="{{ $labelClass }}">Deskripsi Lengkap <span class="text-red-600">*</span></label>
                    <textarea id="description" name="description" rows="7" required placeholder="Deskripsi lengkap program studi..."
                        @class([$inputClass, 'border-red-400' => $errors->has('description')])>{{ old('description', $program->description) }}</textarea>
                </div>
            </section>
        </div>

        <aside class="flex flex-col gap-6 lg:col-span-4 lg:sticky lg:top-24">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Gambar &amp; Publikasi</h2>

                @if ($isEdit && $program->image_path)
                    <div class="overflow-hidden rounded-lg border border-border bg-surface-subtle">
                        <img src="{{ \App\Support\Media::url($program->image_path) }}" alt="{{ $program->name }}" class="h-36 w-full object-cover">
                    </div>
                @endif

                <div class="flex flex-col gap-1.5">
                    <label for="image" class="{{ $labelClass }}">Gambar Program Studi <span class="font-normal text-on-surface-subtle">(opsional)</span></label>
                    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        class="w-full min-w-0 rounded-md border border-border bg-surface text-sm text-on-surface-subtle file:mr-3 file:min-h-[42px] file:border-0 file:bg-surface-subtle file:px-3 file:text-sm file:font-semibold file:text-primary">
                    <p class="text-xs text-on-surface-subtle">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    @error('image')
                        <p class="text-xs font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-start gap-2.5 rounded-lg border border-border bg-surface-subtle p-3 text-sm">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $isEdit ? $program->is_active : true))
                        class="mt-0.5 h-4 w-4 rounded border-outline text-primary focus:ring-secondary">
                    <span>
                        <span class="block font-semibold text-on-surface">Tampilkan di halaman publik</span>
                        <span class="block text-xs text-on-surface-subtle">Nonaktifkan jika program studi sedang tidak ditampilkan.</span>
                    </span>
                </label>

                <div class="flex flex-col gap-2 border-t border-border pt-4">
                    <button type="submit"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}
                    </button>
                    <a href="{{ route('admin.study-programs.index') }}"
                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </section>
        </aside>
    </form>
@endsection
