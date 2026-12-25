@extends('layouts.admin')

@section('title', 'Pengaturan Profil Institusi')
@section('subtitle', 'Kelola teks dan gambar profil institusi yang tampil di portal publik')

@section('content')
    @php
        $inputClass = 'min-h-[44px] w-full min-w-0 rounded-md border border-border bg-surface px-3 py-2 text-sm text-on-surface focus:border-secondary focus:outline-none focus:ring-1 focus:ring-secondary';
        $labelClass = 'text-xs font-semibold text-on-surface sm:text-sm';
        $textSettings = $settings->where('type', '!=', 'image');
        $imageSettings = $settings->where('type', 'image');
    @endphp

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data"
        class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        @csrf
        @method('PUT')

        <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Teks &amp; Konten Profil</h2>
                    <p class="text-sm text-on-surface-subtle">Konten ini tampil pada beranda dan halaman profil institusi.</p>
                </div>

                @forelse ($textSettings as $setting)
                    <div class="flex flex-col gap-1.5">
                        <label for="setting-{{ $setting->key }}" class="{{ $labelClass }}">{{ $setting->label }}</label>
                        @if ($setting->type === 'textarea')
                            <textarea id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="4"
                                placeholder="{{ $setting->label }}"
                                @class([$inputClass, 'border-red-400' => $errors->has('settings.'.$setting->key)])>{{ old('settings.'.$setting->key, $setting->value) }}</textarea>
                        @else
                            <input id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]"
                                value="{{ old('settings.'.$setting->key, $setting->value) }}" placeholder="{{ $setting->label }}"
                                @class([$inputClass, 'border-red-400' => $errors->has('settings.'.$setting->key)])>
                        @endif
                        @error('settings.'.$setting->key)
                            <p class="text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                @empty
                    <p class="text-sm text-on-surface-subtle">Belum ada pengaturan teks.</p>
                @endforelse
            </section>
        </div>

        <aside class="flex flex-col gap-6 lg:col-span-4 lg:sticky lg:top-24">
            <section class="flex flex-col gap-4 rounded-xl border border-border bg-surface p-5 sm:p-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-base font-semibold text-primary sm:text-lg">Gambar &amp; Foto</h2>
                    <p class="text-sm text-on-surface-subtle">Format JPG, PNG, atau WEBP. Maksimal 2 MB per gambar.</p>
                </div>

                @forelse ($imageSettings as $setting)
                    <div class="flex flex-col gap-2 rounded-lg border border-border bg-surface-subtle p-3">
                        <label for="image-{{ $setting->key }}" class="{{ $labelClass }}">{{ $setting->label }}</label>
                        @if ($setting->value)
                            <div class="overflow-hidden rounded-md border border-border bg-surface">
                                <img src="{{ \App\Support\Media::url($setting->value) }}" alt="{{ $setting->label }}"
                                    class="h-32 w-full object-cover">
                            </div>
                        @endif
                        <input id="image-{{ $setting->key }}" type="file" name="images[{{ $setting->key }}]"
                            accept="image/jpeg,image/png,image/webp"
                            class="w-full min-w-0 rounded-md border border-border bg-surface text-xs text-on-surface-subtle file:mr-3 file:min-h-[40px] file:border-0 file:bg-surface-subtle file:px-3 file:text-xs file:font-semibold file:text-primary">
                        @error('images.'.$setting->key)
                            <p class="text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                @empty
                    <p class="text-sm text-on-surface-subtle">Belum ada pengaturan gambar.</p>
                @endforelse

                <div class="border-t border-border pt-4">
                    <button type="submit"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-secondary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                        Simpan Pengaturan
                    </button>
                </div>
            </section>
        </aside>
    </form>
@endsection
