@props(['ext' => 'FILE', 'info' => null])

@php
    $normalized = strtolower((string) $ext);
    $classes = match ($normalized) {
        'pdf' => 'bg-badge-pdf text-on-badge-pdf',
        'doc', 'docx' => 'bg-badge-docx text-on-badge-docx',
        'ppt', 'pptx' => 'bg-badge-pptx text-on-badge-pptx',
        'zip' => 'bg-badge-zip text-on-badge-zip',
        default => 'bg-surface-container text-on-surface',
    };
@endphp

<span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold leading-4 whitespace-nowrap {{ $classes }}">
    {{ strtoupper((string) $ext) }}@if ($info) <span aria-hidden="true">&middot;</span> {{ $info }}@endif
</span>
