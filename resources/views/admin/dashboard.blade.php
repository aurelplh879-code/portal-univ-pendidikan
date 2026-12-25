@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan aktivitas portal akademik & repositori perangkat ajar')

@section('content')
    @php
        $cards = [
            ['label' => 'Total Perangkat Ajar', 'value' => $stats['materials'], 'icon' => 'folder_open', 'badge' => 'Repositori', 'badgeClass' => 'bg-surface-container text-primary'],
            ['label' => 'Total Unduhan', 'value' => $stats['downloads'], 'icon' => 'download', 'badge' => 'Akumulasi', 'badgeClass' => 'bg-status-published text-on-status-published', 'iconClass' => 'text-accent'],
            ['label' => 'Total Berita', 'value' => $stats['news'], 'icon' => 'article', 'badge' => 'Aktif', 'badgeClass' => 'bg-surface-container text-primary'],
            ['label' => 'Total Program Studi', 'value' => $stats['study_programs'], 'icon' => 'school', 'badge' => 'Akademik', 'badgeClass' => 'bg-accent-soft text-on-accent-soft'],
        ];
    @endphp

    <section aria-label="Statistik Utama" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $card)
            <article class="flex flex-col justify-between gap-4 rounded-xl border border-border bg-surface p-5">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm font-medium text-on-surface-subtle">{{ $card['label'] }}</span>
                    <span class="material-symbols-outlined text-[24px] {{ $card['iconClass'] ?? 'text-secondary' }}" aria-hidden="true">{{ $card['icon'] }}</span>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="font-display text-3xl font-bold tabular-nums leading-none text-primary">{{ number_format($card['value']) }}</span>
                    <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold leading-4 whitespace-nowrap {{ $card['badgeClass'] }}">{{ $card['badge'] }}</span>
                </div>
            </article>
        @endforeach
    </section>

    <section class="mt-6 overflow-hidden rounded-xl border border-border bg-surface">
        <div class="flex flex-col gap-3 border-b border-border px-5 py-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="flex flex-col gap-1">
                <h2 class="font-title text-lg font-semibold text-primary">5 Perangkat Ajar Terpopuler</h2>
                <p class="text-sm text-on-surface-subtle">Materi pembelajaran dengan jumlah unduhan tertinggi.</p>
            </div>
            <a href="{{ route('admin.teaching-materials.index') }}"
                class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-secondary hover:underline">
                Kelola Semua
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-border bg-surface-subtle text-xs font-semibold text-on-surface-subtle">
                        <th scope="col" class="px-5 py-3">Judul Perangkat Ajar</th>
                        <th scope="col" class="px-4 py-3">Program Studi</th>
                        <th scope="col" class="px-4 py-3">Jenis &amp; Berkas</th>
                        <th scope="col" class="px-4 py-3">Dosen Penyusun</th>
                        <th scope="col" class="px-4 py-3 text-right">Total Unduhan</th>
                        <th scope="col" class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($topMaterials as $material)
                        @php
                            $ext = pathinfo($material->file_name ?? $material->file_path, PATHINFO_EXTENSION) ?: 'FILE';
                        @endphp
                        <tr class="hover:bg-surface-subtle">
                            <td class="max-w-[280px] px-5 py-3.5">
                                <p class="break-words font-medium text-on-surface">{{ $material->title }}</p>
                                <p class="mt-0.5 truncate text-xs text-on-surface-subtle">{{ $material->course_name }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-on-surface-subtle">{{ $material->studyProgram->name ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded bg-surface-container px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-surface-container">{{ $material->typeLabel() }}</span>
                                    <x-file-badge :ext="$ext" :info="\App\Support\Media::fileSize($material->file_size)" />
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-on-surface-subtle">{{ $material->author_name }}</td>
                            <td class="px-4 py-3.5 text-right font-semibold tabular-nums text-primary">{{ number_format($material->download_count) }}</td>
                            <td class="px-5 py-3.5"><x-status-badge :status="$material->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-on-surface-subtle">
                                Belum ada perangkat ajar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
