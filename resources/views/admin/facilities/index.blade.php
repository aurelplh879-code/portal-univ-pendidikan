@extends('layouts.admin')

@section('title', 'Fasilitas Kampus')
@section('subtitle', 'Kelola data master fasilitas kampus yang tampil di portal publik')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <h2 class="font-title text-lg font-semibold text-primary">Daftar Fasilitas</h2>
            <p class="text-sm text-on-surface-subtle">{{ number_format($facilities->total()) }} fasilitas tercatat.</p>
        </div>
        <a href="{{ route('admin.facilities.create') }}"
            class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary sm:w-auto">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Fasilitas
        </a>
    </div>

    <section class="mt-5 overflow-hidden rounded-xl border border-border bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[880px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-border bg-surface-subtle text-xs font-semibold text-on-surface-subtle">
                        <th scope="col" class="px-5 py-3">Nama Fasilitas</th>
                        <th scope="col" class="px-4 py-3">Kategori</th>
                        <th scope="col" class="px-4 py-3">Lokasi</th>
                        <th scope="col" class="px-4 py-3 text-right">Kapasitas</th>
                        <th scope="col" class="px-4 py-3">Unggulan</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($facilities as $facility)
                        <tr class="hover:bg-surface-subtle">
                            <td class="max-w-[280px] px-5 py-3.5">
                                <p class="break-words font-medium text-on-surface">{{ $facility->name }}</p>
                                <p class="mt-0.5 break-all text-xs text-on-surface-subtle">{{ $facility->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="rounded bg-surface-container px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-surface-container">
                                    {{ \App\Models\Facility::CATEGORY_LABELS[$facility->category] ?? $facility->category }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-on-surface-subtle">{{ $facility->location ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-right tabular-nums text-on-surface-subtle">{{ $facility->capacity ? number_format($facility->capacity) : '-' }}</td>
                            <td class="px-4 py-3.5">
                                @if ($facility->is_featured)
                                    <span class="rounded-full bg-accent-soft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-accent-soft">Unggulan</span>
                                @else
                                    <span class="text-xs text-on-surface-subtle">Reguler</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}"
                                        class="inline-flex min-h-[36px] items-center justify-center rounded-md border border-border bg-surface px-2.5 py-1.5 text-xs font-semibold text-primary transition-colors hover:bg-surface-subtle">
                                        Edit
                                    </a>
                                    <x-delete-button :action="route('admin.facilities.destroy', $facility)"
                                        title="Hapus Fasilitas"
                                        :message="'Fasilitas '.$facility->name.' akan dihapus permanen. Lanjutkan?'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-on-surface-subtle">
                                Belum ada fasilitas. Klik "Tambah Fasilitas" untuk mulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-pagination :paginator="$facilities" class="mt-5" />
@endsection
