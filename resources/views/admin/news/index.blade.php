@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('subtitle', 'Kelola berita dan kabar terbaru kampus untuk halaman publik')

@section('content')
    @php
        $statusTabs = ['' => 'Semua', 'published' => 'Published', 'draft' => 'Draft'];
        $hasFilter = filled(request('q')) || filled(request('status'));
    @endphp

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <h2 class="font-title text-lg font-semibold text-primary">Daftar Berita</h2>
            <p class="text-sm text-on-surface-subtle">{{ number_format($news->total()) }} berita tercatat.</p>
        </div>
        <a href="{{ route('admin.news.create') }}"
            class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary sm:w-auto">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Berita
        </a>
    </div>

    <section class="mt-5 rounded-xl border border-border bg-surface p-4">
        <div class="flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
            <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-1 flex-col gap-2 sm:flex-row sm:items-center">
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="relative min-w-0 flex-1 xl:max-w-md">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-subtle" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..."
                        class="min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface py-2 pl-10 pr-3 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary">
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary sm:flex-none">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                        Cari
                    </button>
                    @if ($hasFilter)
                        <a href="{{ route('admin.news.index') }}"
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
                        $url = route('admin.news.index', array_filter([
                            'q' => request('q'),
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
            <table class="w-full min-w-[780px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-border bg-surface-subtle text-xs font-semibold text-on-surface-subtle">
                        <th scope="col" class="px-5 py-3">Judul Berita</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">Tanggal Terbit</th>
                        <th scope="col" class="px-4 py-3">Penulis</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($news as $item)
                        <tr class="hover:bg-surface-subtle">
                            <td class="max-w-[360px] px-5 py-3.5">
                                <p class="break-words font-medium text-on-surface">{{ $item->title }}</p>
                                <p class="mt-0.5 break-all text-xs text-on-surface-subtle">{{ $item->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5"><x-status-badge :status="$item->status" /></td>
                            <td class="px-4 py-3.5 tabular-nums text-on-surface-subtle">{{ $item->published_at?->format('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-on-surface-subtle">{{ $item->user->name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.news.edit', $item) }}"
                                        class="inline-flex min-h-[36px] items-center justify-center rounded-md border border-border bg-surface px-2.5 py-1.5 text-xs font-semibold text-primary transition-colors hover:bg-surface-subtle">
                                        Edit
                                    </a>
                                    <x-delete-button :action="route('admin.news.destroy', $item)"
                                        title="Hapus Berita"
                                        :message="'Berita '.$item->title.' akan dihapus permanen. Lanjutkan?'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-on-surface-subtle">
                                @if ($hasFilter)
                                    Tidak ada berita yang cocok dengan filter.
                                @else
                                    Belum ada berita. Klik "Tambah Berita" untuk mulai menulis.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-pagination :paginator="$news" class="mt-5" />
@endsection
