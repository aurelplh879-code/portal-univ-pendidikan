@props([
    'action',
    'label' => 'Hapus',
    'title' => 'Konfirmasi Hapus',
    'message' => 'Data yang dihapus tidak dapat dikembalikan. Lanjutkan?',
    'confirmLabel' => 'Ya, Hapus',
])

<div x-data="{ open: false }" {{ $attributes }}>
    <button type="button" x-on:click="open = true"
        class="inline-flex min-h-[36px] items-center justify-center rounded-md border border-border bg-surface px-2.5 py-1.5 text-xs font-semibold text-red-700 transition-colors hover:border-red-200 hover:bg-red-50">
        {{ $label }}
    </button>

    <template x-teleport="body">
        <div x-show="open" x-cloak x-transition.opacity x-on:keydown.escape.window="open = false"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/50 p-4" role="dialog"
            aria-modal="true" aria-label="{{ $title }}">
            <div class="absolute inset-0" x-on:click="open = false" aria-hidden="true"></div>
            <div x-show="open" x-transition.scale.origin.center
                class="relative w-full max-w-sm rounded-xl border border-border bg-surface p-5 shadow-xl">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-700">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">delete</span>
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-title text-base font-bold text-primary">{{ $title }}</h2>
                        <p class="mt-1 text-sm text-on-surface-subtle">{{ $message }}</p>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" x-on:click="open = false"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-md border border-border bg-surface px-4 text-sm font-semibold text-on-surface hover:bg-surface-subtle">Batal</button>
                    <form method="POST" action="{{ $action }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-md bg-red-600 px-4 text-sm font-semibold text-white hover:bg-red-700">{{ $confirmLabel }}</button>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
