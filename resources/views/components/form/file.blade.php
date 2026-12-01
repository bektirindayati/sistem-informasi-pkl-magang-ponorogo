{{-- resources/views/components/form/file.blade.php --}}
{{-- <x-form.file name="proposal" label="Proposal Magang" accept=".pdf" :hint="..." /> --}}
@props(['label', 'name', 'required' => false, 'hint' => null, 'tersimpan' => false])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);

    $kelas = 'w-full h-11 cursor-pointer rounded-xl border bg-white p-1.5 text-sm text-slate-600 shadow-sm dark:bg-slate-900 dark:text-slate-300 dark:shadow-none '
        . ($hasError ? 'border-rose-400 ' : 'border-slate-300 dark:border-slate-600 ')
        . 'file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-blue-700 '
        . 'hover:file:bg-blue-100 dark:file:bg-blue-500/15 dark:file:text-cyan-300 dark:hover:file:bg-blue-500/25';
@endphp

<div>
    <label for="{{ $id }}" class="block text-[13px] font-semibold text-slate-600 dark:text-slate-300 mb-1.5">
        {{ $label }}

        @if ($required)
            <span class="text-rose-500">*</span>
        @elseif (! $tersimpan)
            <span class="font-normal text-slate-500 dark:text-slate-400">(Opsional)</span>
        @endif
    </label>

    <input
        type="file"
        name="{{ $name }}"
        id="{{ $id }}"
        @if ($required) required @endif
        {{ $attributes->except(['id'])->merge(['class' => $kelas]) }}
    >

    @error($name)
        <p class="text-xs text-rose-600 dark:text-rose-400 mt-1.5 font-medium">{{ $message }}</p>
    @enderror

    @if ($hint)
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">{{ $hint }}</p>
    @endif
</div>