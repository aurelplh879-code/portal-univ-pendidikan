@extends('layouts.admin')

@section('title', $material->exists ? 'Edit Perangkat Ajar' : 'Tambah Perangkat Ajar')
@section('subtitle', $material->exists ? 'Perbarui informasi dan berkas perangkat ajar' : 'Unggah perangkat ajar baru ke repositori')

@section('content')
    @php
        $isEdit = $material->exists;
        $inputClass = 'min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary';
        $labelClass = 'text-xs font-semibold text-on-surface sm:text-sm';
        $ext = $isEdit ? (pathinfo($material->file_name ?? $material->file_path, PATHINFO_EXTENSION) ?: 'FILE') : null;
    @endphp

    <form method="POST"
        action="{{ $isEdit ? route('admin.teaching-materials.update', $material) : route('admin.teaching-materials.store') }}"
        enctype="multipart/form-data" class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Informasi Utama</h2>
                    <p class="text-sm text-on-surface-subtle">Identitas perangkat ajar yang tampil di halaman repositori publik.</p>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="title" class="{{ $labelClass }}">Judul <span class="text-red-600">*</span></label>
                    <input id="title" name="title" value="{{ old('title', $material->title) }}" required
                        placeholder="Contoh: RPS Algoritma dan Pemrograman"
                        @class([$inputClass, 'border-red-400' => $errors->has('title')])>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="slug" class="{{ $labelClass }}">Slug <span class="font-normal text-on-surface-subtle">(opsional)</span></label>
                        <input id="slug" name="slug" value="{{ old('slug', $material->slug) }}"
                            placeholder="otomatis dari judul"
                            @class([$inputClass, 'border-red-400' => $errors->has('slug')])>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="study_program_id" class="{{ $labelClass }}">Program Studi <span class="text-red-600">*</span></label>
                        <select id="study_program_id" name="study_program_id" required
                            @class([$inputClass, 'border-red-400' => $errors->has('study_program_id')])>
                            <option value="">Pilih program studi</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->id }}" @selected((string) old('study_program_id', $material->study_program_id) === (string) $program->id)>
                                    {{ $program->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="material_type" class="{{ $labelClass }}">Jenis Perangkat Ajar <span class="text-red-600">*</span></label>
                        <select id="material_type" name="material_type" required
                            @class([$inputClass, 'border-red-400' => $errors->has('material_type')])>
                            <option value="">Pilih jenis</option>
                            @foreach (\App\Models\TeachingMaterial::TYPE_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected(old('material_type', $material->material_type) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="author_name" class="{{ $labelClass }}">Nama Penyusun <span class="text-red-600">*</span></label>
                        <input id="author_name" name="author_name" value="{{ old('author_name', $material->author_name) }}" required
                            placeholder="Contoh: Dr. Rina Wijaya"
                            @class([$inputClass, 'border-red-400' => $errors->has('author_name')])>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="flex flex-col gap-1.5 sm:col-span-2">
                        <label for="course_name" class="{{ $labelClass }}">Mata Kuliah <span class="text-red-600">*</span></label>
                        <input id="course_name" name="course_name" value="{{ old('course_name', $material->course_name) }}" required
                            placeholder="Contoh: Algoritma dan Pemrograman"
                            @class([$inputClass, 'border-red-400' => $errors->has('course_name')])>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="course_code" class="{{ $labelClass }}">Kode MK</label>
                        <input id="course_code" name="course_code" value="{{ old('course_code', $material->course_code) }}"
                            placeholder="INF101"
                            @class([$inputClass, 'border-red-400' => $errors->has('course_code')])>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="flex flex-col gap-1.5">
                        <label for="academic_year" class="{{ $labelClass }}">Tahun Akademik <span class="text-red-600">*</span></label>
                        <input id="academic_year" name="academic_year" value="{{ old('academic_year', $material->academic_year) }}"
                            required placeholder="2026/2027"
                            @class([$inputClass, 'border-red-400' => $errors->has('academic_year')])>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="semester" class="{{ $labelClass }}">Semester <span class="text-red-600">*</span></label>
                        <select id="semester" name="semester" required
                            @class([$inputClass, 'border-red-400' => $errors->has('semester')])>
                            <option value="" @selected(! old('semester', $material->semester))>Pilih semester</option>
                            <option value="ganjil" @selected(old('semester', $material->semester) === 'ganjil')>Ganjil</option>
                            <option value="genap" @selected(old('semester', $material->semester) === 'genap')>Genap</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="status" class="{{ $labelClass }}">Status <span class="text-red-600">*</span></label>
                        <select id="status" name="status" required
                            @class([$inputClass, 'border-red-400' => $errors->has('status')])>
                            <option value="draft" @selected(old('status', $material->status ?? 'draft') === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $material->status) === 'published')>Published</option>
                        </select>
                    </div>
                </div>
            </section>

            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <label for="description" class="font-title text-base font-semibold text-primary sm:text-lg">Deskripsi &amp; Capaian Pembelajaran <span class="text-red-600">*</span></label>
                    <p class="text-sm text-on-surface-subtle">Jelaskan isi materi, capaian pembelajaran, dan catatan penggunaan.</p>
                </div>
                <textarea id="description" name="description" rows="7" required placeholder="Tuliskan deskripsi lengkap perangkat ajar..."
                    @class([$inputClass, 'border-red-400' => $errors->has('description')])>{{ old('description', $material->description) }}</textarea>
            </section>

            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Berkas Perangkat Ajar</h2>
                    <p class="text-sm text-on-surface-subtle">Format: PDF, DOCX, PPTX, ZIP (Maks. 10 MB). {{ $isEdit ? 'Kosongkan jika tidak mengganti berkas.' : '' }}</p>
                </div>

                @if ($isEdit && $material->file_name)
                    <div class="flex flex-wrap items-center gap-2 rounded-lg border border-border bg-surface-subtle px-4 py-3 text-sm">
                        <x-file-badge :ext="$ext" />
                        <span class="min-w-0 break-all font-medium text-on-surface">{{ $material->file_name }}</span>
                        <span class="text-xs text-on-surface-subtle">({{ \App\Support\Media::fileSize($material->file_size) }})</span>
                    </div>
                @endif

                <div x-data="{ dragging: false, fileName: '' }">
                    <label for="file"
                        class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed px-4 py-8 text-center transition-colors"
                        x-bind:class="dragging ? 'border-secondary bg-surface-subtle' : 'border-outline bg-surface-subtle/60 hover:border-secondary'"
                        x-on:dragover.prevent="dragging = true" x-on:dragleave.prevent="dragging = false"
                        x-on:drop.prevent="dragging = false; if ($event.dataTransfer.files.length) { $refs.fileInput.files = $event.dataTransfer.files; fileName = $event.dataTransfer.files[0].name; }">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-surface-container text-secondary">
                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">upload_file</span>
                        </span>
                        <span class="text-sm font-semibold text-primary">Seret dan lepas berkas di sini atau klik untuk memilih</span>
                        <span class="text-xs text-on-surface-subtle">Format: PDF, DOCX, PPTX, ZIP (Maks. 10 MB)</span>
                        <span class="text-xs font-medium text-secondary" x-show="fileName" x-text="'Berkas dipilih: ' + fileName" x-cloak></span>
                        <input id="file" x-ref="fileInput" type="file" name="file" accept=".pdf,.docx,.pptx,.zip"
                            class="sr-only" @required(! $isEdit)
                            x-on:change="fileName = $event.target.files[0]?.name ?? ''">
                    </label>
                </div>
                @error('file')
                    <p class="text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </section>
        </div>

        <aside class="flex flex-col gap-6 lg:col-span-4 lg:sticky lg:top-24">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Publikasi</h2>
                <div class="flex flex-col gap-1.5">
                    <label for="published_at" class="{{ $labelClass }}">Tanggal Publikasi</label>
                    <input id="published_at" type="datetime-local" name="published_at"
                        value="{{ old('published_at', $material->published_at?->format('Y-m-d\TH:i')) }}"
                        @class([$inputClass, 'border-red-400' => $errors->has('published_at')])>
                    <p class="text-xs text-on-surface-subtle">Kosongkan untuk mengisi otomatis saat status Published.</p>
                </div>
                <p class="rounded-lg border border-border bg-surface-subtle p-3 text-xs leading-relaxed text-on-surface-subtle">
                    Perangkat berstatus <strong class="font-semibold text-on-surface">Draft</strong> tidak tampil di halaman publik dan tidak dapat diunduh. Berkas lama otomatis dibersihkan saat diganti atau dihapus.
                </p>
                <div class="flex flex-col gap-2 border-t border-border pt-4">
                    <button type="submit"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Perangkat Ajar' }}
                    </button>
                    <a href="{{ route('admin.teaching-materials.index') }}"
                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-subtle">
                        Batal
                    </a>
                </div>
            </section>
        </aside>
    </form>
@endsection
