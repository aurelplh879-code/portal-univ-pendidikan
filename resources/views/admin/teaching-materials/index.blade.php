@extends('layouts.admin')

@section('title', 'Kelola Perangkat Ajar')
@section('subtitle', 'Kelola konten repositori perangkat ajar yang tersedia untuk publik')

@section('content')
    @php
        $statusTabs = ['' => 'Semua', 'published' => 'Published', 'draft' => 'Draft'];
        $hasFilter = filled(request('q')) || filled(request('status')) || filled(request('material_type'));
    @endphp

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <h2 class="font-title text-lg font-semibold text-primary">Daftar Perangkat Ajar</h2>
            <p class="text-sm text-on-surface-subtle">{{ number_format($materials->total()) }} perangkat ajar tercatat di repositori.</p>
        </div>
        <a href="{{ route('admin.teaching-materials.create') }}"
            class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary sm:w-auto">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Perangkat Ajar
        </a>
    </div>

    <section class="mt-5 rounded-xl border border-border bg-surface p-4">
        <div class="flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
            <form method="GET" action="{{ route('admin.teaching-materials.index') }}"
                class="flex flex-1 flex-col gap-2 sm:flex-row sm:items-center">
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="relative min-w-0 flex-1">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-subtle" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, mata kuliah, atau dosen..."
                        class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface py-2 pl-10 pr-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                </div>
                <select name="material_type" aria-label="Filter jenis perangkat ajar"
                    class="min-h-[44px] w-full rounded-md border border-border bg-surface px-2.5 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary sm:w-44">
                    <option value="">Semua jenis</option>
                    @foreach (\App\Models\TeachingMaterial::TYPE_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(request('material_type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button type="submit"
                        class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary sm:flex-none">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_alt</span>
                        Filter
                    </button>
                    @if ($hasFilter)
                        <a href="{{ route('admin.teaching-materials.index') }}"
                            class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface hover:bg-surface-subtle sm:flex-none">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter status publikasi">
                @foreach ($statusTabs as $value => $label)
                    @php
                        $active = (string) request('status', '') === (string) $value;
                        $url = route('admin.teaching-materials.index', array_filter([
                            'q' => request('q'),
                            'material_type' => request('material_type'),
                            'status' => $value !== '' ? $value : null,
                        ]));
                    @endphp
                    <a href="{{ $url }}"
                        class="inline-flex min-h-[40px] items-center justify-center rounded-md px-3.5 text-sm font-semibold transition-colors {{ $active ? 'bg-primary text-white' : 'border border-border bg-surface text-on-surface-subtle hover:bg-surface-subtle' }}"
                        @if ($active) aria-current="true" @endif>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mt-5 overflow-hidden rounded-xl border border-border bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[880px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-border bg-surface-subtle text-xs font-semibold text-on-surface-subtle">
                        <th scope="col" class="px-5 py-3">Judul &amp; Mata Kuliah</th>
                        <th scope="col" class="px-4 py-3">Program Studi</th>
                        <th scope="col" class="px-4 py-3">Jenis &amp; Ukuran</th>
                        <th scope="col" class="px-4 py-3 text-right">Unduhan</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($materials as $material)
                        @php
                            $ext = pathinfo($material->file_name ?? $material->file_path, PATHINFO_EXTENSION) ?: 'FILE';
                        @endphp
                        <tr class="hover:bg-surface-subtle">
                            <td class="max-w-[300px] px-5 py-3.5">
                                <p class="break-words font-medium text-on-surface">{{ $material->title }}</p>
                                <p class="mt-0.5 break-words text-xs text-on-surface-subtle">
                                    {{ $material->course_name }} &middot; {{ $material->author_name }}
                                </p>
                            </td>
                            <td class="px-4 py-3.5 text-on-surface-subtle">{{ $material->studyProgram->name ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded bg-surface-container px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-surface-container">{{ $material->typeLabel() }}</span>
                                    <x-file-badge :ext="$ext" :info="\App\Support\Media::fileSize($material->file_size)" />
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-right tabular-nums text-on-surface">
                                <span class="inline-flex items-center justify-end gap-1">
                                    <span class="material-symbols-outlined text-[16px] text-secondary" aria-hidden="true">download</span>
                                    {{ number_format($material->download_count) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5"><x-status-badge :status="$material->status" /></td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.teaching-materials.edit', $material) }}"
                                        class="inline-flex min-h-[36px] items-center justify-center rounded-md border border-border bg-surface px-2.5 py-1.5 text-xs font-semibold text-primary transition-colors hover:bg-surface-subtle">
                                        Edit
                                    </a>
                                    <x-delete-button :action="route('admin.teaching-materials.destroy', $material)"
                                        title="Hapus Perangkat Ajar"
                                        :message="'Perangkat ajar '.$material->title.' beserta berkasnya akan dihapus permanen. Lanjutkan?'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-on-surface-subtle">
                                @if ($hasFilter)
                                    Tidak ada perangkat ajar yang cocok dengan filter.
                                @else
                                    Belum ada perangkat ajar. Klik "Tambah Perangkat Ajar" untuk mulai mengunggah.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-pagination :paginator="$materials" class="mt-5" />
@endsection
