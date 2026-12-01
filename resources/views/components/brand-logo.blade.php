{{--
    Komponen: <x-brand-logo />  (resources/views/components/brand-logo.blade.php)
    Logo + nama aplikasi, dipakai di navbar utama, navbar user, dan sidebar admin
    supaya ukuran, huruf, dan warnanya selalu sama.

      href          : tujuan klik (default beranda)
      subtitle      : teks kecil di bawah nama (opsional)
      subtitleClass : kapan subtitle tampil (default: mulai layar sm)
--}}
@props(['href' => null, 'subtitle' => null, 'subtitleClass' => 'hidden sm:block'])

<a href="{{ $href ?? url('/') }}" {{ $attributes->merge(['class' => 'group flex min-w-0 items-center gap-3']) }}>

    {{-- Kotak logo tetap putih agar logo ber-latar putih tetap rapi di mode gelap --}}
    <div class="flex h-10 w-10 sm:h-11 sm:w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl
                border border-slate-200 dark:border-slate-600 bg-white shadow-sm
                transition-transform group-hover:scale-105">
        <img src="{{ asset('images/logo-simantara.png') }}" alt="Logo SIMANTARA" class="h-full w-full object-contain">
    </div>

    <div class="min-w-0 leading-tight">
        <span class="block text-base sm:text-lg font-extrabold tracking-tight text-slate-900 dark:text-white">SIMANTARA</span>

        @if ($subtitle)
            <span class="{{ $subtitleClass }} mt-0.5 truncate text-[10px] sm:text-xs font-semibold text-blue-700 dark:text-cyan-400">
                {{ $subtitle }}
            </span>
        @endif
    </div>
</a>