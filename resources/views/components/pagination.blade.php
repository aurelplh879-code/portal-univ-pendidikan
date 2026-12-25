@props(['paginator'])

@php
    $current = $paginator->currentPage();
    $last = max(1, $paginator->lastPage());
    $start = max(1, $current - 2);
    $end = min($last, $current + 2);
    $btn = 'inline-flex h-10 min-w-10 items-center justify-center gap-1 rounded-md border px-3 text-sm font-medium transition-colors';
@endphp

@if ($paginator->total() > 0)
    <nav aria-label="Navigasi halaman"
        {{ $attributes->merge(['class' => 'flex flex-col gap-3 border-t border-border pt-6 sm:flex-row sm:items-center sm:justify-between']) }}>
        <p class="text-sm text-on-surface-subtle">
            Menampilkan <span class="font-semibold text-on-surface">{{ $paginator->firstItem() }}</span>&ndash;<span
                class="font-semibold text-on-surface">{{ $paginator->lastItem() }}</span> dari <span
                class="font-semibold text-on-surface">{{ $paginator->total() }}</span>
        </p>

        @if ($paginator->hasPages())
            <div class="flex flex-wrap items-center gap-1.5">
                @if ($paginator->onFirstPage())
                    <span class="{{ $btn }} cursor-not-allowed border-border bg-surface text-slate-300" aria-disabled="true">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                        <span class="sr-only sm:not-sr-only">Sebelumnya</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                        class="{{ $btn }} border-border bg-surface text-primary hover:bg-surface-subtle">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                        <span class="sr-only sm:not-sr-only">Sebelumnya</span>
                    </a>
                @endif

                @if ($start > 1)
                    <a href="{{ $paginator->url(1) }}"
                        class="{{ $btn }} border-border bg-surface text-primary hover:bg-surface-subtle">1</a>
                    @if ($start > 2)
                        <span class="px-1 text-sm text-on-surface-subtle">&hellip;</span>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page === $current)
                        <span aria-current="page"
                            class="{{ $btn }} border-primary bg-primary text-on-primary">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}"
                            class="{{ $btn }} border-border bg-surface text-primary hover:bg-surface-subtle"
                            aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endfor

                @if ($end < $last)
                    @if ($end < $last - 1)
                        <span class="px-1 text-sm text-on-surface-subtle">&hellip;</span>
                    @endif
                    <a href="{{ $paginator->url($last) }}"
                        class="{{ $btn }} border-border bg-surface text-primary hover:bg-surface-subtle">{{ $last }}</a>
                @endif

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                        class="{{ $btn }} border-border bg-surface text-primary hover:bg-surface-subtle">
                        <span class="sr-only sm:not-sr-only">Berikutnya</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                    </a>
                @else
                    <span class="{{ $btn }} cursor-not-allowed border-border bg-surface text-slate-300" aria-disabled="true">
                        <span class="sr-only sm:not-sr-only">Berikutnya</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                    </span>
                @endif
            </div>
        @endif
    </nav>
@endif
