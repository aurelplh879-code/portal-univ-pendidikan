@extends('layouts.admin')

@section('title', 'Program Studi')
@section('subtitle', 'Kelola data master program studi yang tampil di portal publik')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <h2 class="font-title text-lg font-semibold text-primary">Daftar Program Studi</h2>
            <p class="text-sm text-on-surface-subtle">{{ number_format($programs->total()) }} program studi tercatat.</p>
        </div>
        <a href="{{ route('admin.study-programs.create') }}"
            class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary sm:w-auto">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            Tambah Program Studi
        </a>
    </div>

    <section class="mt-5 overflow-hidden rounded-xl border border-border bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-border bg-surface-subtle text-xs font-semibold text-on-surface-subtle">
                        <th scope="col" class="px-5 py-3">Kode</th>
                        <th scope="col" class="px-4 py-3">Nama Program Studi</th>
                        <th scope="col" class="px-4 py-3">Jenjang</th>
                        <th scope="col" class="px-4 py-3">Akreditasi</th>
                        <th scope="col" class="px-4 py-3">Fakultas</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($programs as $program)
                        <tr class="hover:bg-surface-subtle">
                            <td class="px-5 py-3.5 font-semibold text-primary">{{ $program->code }}</td>
                            <td class="max-w-[260px] px-4 py-3.5">
                                <p class="break-words font-medium text-on-surface">{{ $program->name }}</p>
                                <p class="mt-0.5 break-all text-xs text-on-surface-subtle">{{ $program->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="rounded bg-surface-container px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-surface-container">{{ $program->degree }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-on-surface-subtle">{{ $program->accreditation ?? '-' }}</td>
                            <td class="max-w-[220px] px-4 py-3.5 break-words text-on-surface-subtle">{{ $program->faculty }}</td>
                            <td class="px-4 py-3.5">
                                @if ($program->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-status-published px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-status-published whitespace-nowrap">
                                        <span class="h-1.5 w-1.5 rounded-full bg-on-status-published" aria-hidden="true"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-status-draft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-status-draft whitespace-nowrap">
                                        <span class="h-1.5 w-1.5 rounded-full bg-on-status-draft" aria-hidden="true"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.study-programs.edit', $program) }}"
                                        class="inline-flex min-h-[36px] items-center justify-center rounded-md border border-border bg-surface px-2.5 py-1.5 text-xs font-semibold text-primary transition-colors hover:bg-surface-subtle">
                                        Edit
                                    </a>
                                    <x-delete-button :action="route('admin.study-programs.destroy', $program)"
                                        title="Hapus Program Studi"
                                        :message="'Program studi '.$program->name.' akan dihapus permanen. Lanjutkan?'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-on-surface-subtle">
                                Belum ada program studi. Klik "Tambah Program Studi" untuk mulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <x-pagination :paginator="$programs" class="mt-5" />
@endsection
