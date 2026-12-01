{{-- <x-form.subjudul judul="Data surat pengantar">Keterangan singkat</x-form.subjudul> --}}
@props(['judul'])

<div class="mb-3">
    <h3 class="text-[15px] font-bold text-slate-800 dark:text-slate-100">{{ $judul }}</h3>

    @if ($slot->isNotEmpty())
        <p class="mt-0.5 text-xs leading-relaxed text-slate-500 dark:text-slate-400">{{ $slot }}</p>
    @endif
</div>