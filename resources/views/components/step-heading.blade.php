{{-- <x-step-heading number="1">Judul <x-slot name="desc">Keterangan</x-slot></x-step-heading> --}}
@props(['number', 'variant' => 'blue'])

<div class="mb-5">
    <h2 class="flex items-center gap-3 text-lg font-bold text-slate-900 dark:text-white">
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white shadow-sm dark:bg-blue-500 dark:shadow-none">
            {{ $number }}
        </span>
        {{ $slot }}
    </h2>

    @if (isset($desc) && $desc->isNotEmpty())
        {{-- 2.75rem = lebar lingkaran (2rem) + jarak (0.75rem), supaya sejajar dengan teks judul --}}
        <p class="mt-1.5 text-sm leading-relaxed text-slate-500 dark:text-slate-400 sm:ml-[2.75rem]">{{ $desc }}</p>
    @endif
</div>