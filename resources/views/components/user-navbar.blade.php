{{-- resources/views/components/user-navbar.blade.php --}}

@php
    $isDokumentasi = request()->routeIs('dokumentasi.show');

    // Kelas link navigasi (desktop & mobile) dikumpulkan di sini supaya tidak berulang
    $aktif    = 'bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300';
    $nonaktif = 'text-slate-600 hover:bg-slate-50 hover:text-blue-600 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-blue-400';
    $nonaktifMobile = 'text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800';
@endphp

{{-- Halaman Dokumentasi memakai navbar utama (x-navbar) supaya sama dengan halaman publik. --}}
@if ($isDokumentasi)

    <x-navbar />

@else

<div class="fixed top-0 left-0 right-0 z-50 px-4 sm:px-6 lg:px-8 pt-3 sm:pt-4">

    <nav class="mx-auto w-full max-w-6xl rounded-2xl border border-slate-200/80 dark:border-slate-700/80
                bg-white/90 dark:bg-slate-900/90 shadow-sm backdrop-blur-md">

        <div class="flex h-16 items-center justify-between gap-3 px-3 sm:px-5">

            <x-brand-logo subtitle="Sistem Informasi Magang Terintegrasi" subtitle-class="hidden lg:block" />

            {{-- Navigasi desktop --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('user.dashboard') }}"
                   class="inline-flex h-9 items-center rounded-xl px-4 text-sm font-bold transition
                          {{ request()->routeIs('user.dashboard') ? $aktif : $nonaktif }}">
                    Dashboard
                </a>

                <a href="{{ route('user.pendaftaran.status') }}"
                   class="inline-flex h-9 items-center rounded-xl px-4 text-sm font-bold transition
                          {{ request()->routeIs('user.pendaftaran.status') ? $aktif : $nonaktif }}">
                    Status Pengajuan
                </a>

                <a href="{{ route('user.pendaftaran.riwayat') }}"
                   class="inline-flex h-9 items-center rounded-xl px-4 text-sm font-bold transition
                          {{ request()->routeIs('user.pendaftaran.riwayat') ? $aktif : $nonaktif }}">
                    Riwayat
                </a>
            </div>

            {{-- Menu kanan --}}
            <div class="flex shrink-0 items-center gap-2">

                <x-theme-toggle />

                @auth
                    <x-nav-akun :href="route('user.profil')" show-from="lg" logout="desktop" />
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex h-9 items-center rounded-xl bg-blue-600 px-5 text-sm font-bold text-white
                              shadow-sm transition hover:bg-blue-700">
                        Masuk
                    </a>
                @endauth

                {{-- Tombol menu mobile --}}
                <button type="button" id="user-mobile-menu-button" aria-label="Menu"
                        class="md:hidden flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition
                               text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                    <svg id="user-mobile-menu-open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="user-mobile-menu-close" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M6 18L18 6"/>
                    </svg>
                </button>

            </div>
        </div>

        {{-- Navigasi mobile --}}
        <div id="user-mobile-menu" class="hidden md:hidden border-t border-slate-100 dark:border-slate-700">
            <div class="space-y-1 px-3 sm:px-5 py-3">

                <a href="{{ route('user.dashboard') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-bold {{ request()->routeIs('user.dashboard') ? $aktif : $nonaktifMobile }}">
                    Dashboard
                </a>

                <a href="{{ route('user.pendaftaran.status') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-bold {{ request()->routeIs('user.pendaftaran.status') ? $aktif : $nonaktifMobile }}">
                    Status Pengajuan
                </a>

                <a href="{{ route('user.pendaftaran.riwayat') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-bold {{ request()->routeIs('user.pendaftaran.riwayat') ? $aktif : $nonaktifMobile }}">
                    Riwayat
                </a>

                <a href="{{ route('user.profil') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-bold {{ request()->routeIs('user.profil') ? $aktif : $nonaktifMobile }}">
                    Profil Saya
                </a>

                <div class="border-t border-slate-100 pt-2 dark:border-slate-700">
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-xl px-4 py-3 text-left text-sm font-bold transition
                                       text-rose-600 hover:bg-rose-50
                                       dark:text-rose-400 dark:hover:bg-rose-500/10">
                            Keluar
                        </button>
                    </form>
                </div>

            </div>
        </div>

    </nav>
</div>

@endif


@once
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('user-mobile-menu-button');
        const menu = document.getElementById('user-mobile-menu');
        const openIcon = document.getElementById('user-mobile-menu-open');
        const closeIcon = document.getElementById('user-mobile-menu-close');

        if (button && menu) {
            button.addEventListener('click', function () {
                menu.classList.toggle('hidden');
                if (openIcon) openIcon.classList.toggle('hidden');
                if (closeIcon) closeIcon.classList.toggle('hidden');
            });
        }
    });
</script>
@endonce