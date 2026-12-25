@props(['status' => 'draft'])

@if ($status === 'published')
    <span {{ $attributes->class('inline-flex items-center gap-1.5 rounded-full bg-status-published px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-status-published whitespace-nowrap') }}>
        <span class="h-1.5 w-1.5 rounded-full bg-on-status-published" aria-hidden="true"></span>
        Published
    </span>
@else
    <span {{ $attributes->class('inline-flex items-center gap-1.5 rounded-full bg-status-draft px-2 py-0.5 text-[11px] font-semibold leading-4 text-on-status-draft whitespace-nowrap') }}>
        <span class="h-1.5 w-1.5 rounded-full bg-on-status-draft" aria-hidden="true"></span>
        Draft
    </span>
@endif
