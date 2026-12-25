@props(['type' => 'success'])

@php
    $styles = match ($type) {
        'error' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        default => 'border-green-200 bg-green-50 text-green-800',
    };
    $icon = match ($type) {
        'error' => 'error',
        'warning' => 'warning',
        default => 'check_circle',
    };
@endphp

<div x-data="{ show: true }" x-show="show" x-transition.opacity
    class="flex items-start gap-3 rounded-lg border px-4 py-3 text-sm {{ $styles }}" role="alert">
    <span class="material-symbols-outlined mt-px text-[20px]" aria-hidden="true">{{ $icon }}</span>
    <div class="min-w-0 flex-1">{{ $slot }}</div>
    <button type="button" x-on:click="show = false" aria-label="Tutup notifikasi"
        class="-mr-1 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded hover:bg-black/5">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
    </button>
</div>
