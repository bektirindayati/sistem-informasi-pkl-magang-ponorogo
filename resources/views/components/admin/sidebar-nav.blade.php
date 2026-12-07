{{-- resources/views/components/admin/sidebar-nav.blade.php --}}
@php
    $dariVerifikasi = request()->routeIs('admin.verifikasi.*')
        || (
            request()->routeIs('admin.pendaftar.*')
            && ! request()->routeIs('admin.pendaftar.index')
            && (
                request()->query('from') === 'verifikasi'
                || str_contains(url()->previous(), '/admin/verifikasi')
            )
        );

    $menu = [
        ['lihat-dashboard', 'admin.dashboard', 'dashboard', 'Dashboard', null],
        ['lihat-pendaftar', 'admin.pendaftar.index', 'users', 'Data Pendaftar', request()->routeIs('admin.pendaftar.*') && ! $dariVerifikasi],
        ['verifikasi-pendaftar', 'admin.verifikasi.index', 'clipboard-check', 'Verifikasi Berkas', $dariVerifikasi],
        ['kelola-dokumentasi', 'admin.dokumentasi.index', 'photo', 'Kelola Dokumentasi', null],
    ];

    $dataMaster = [
        ['kelola-dinas', 'admin.dinas.index', 'office', 'Kelola Dinas'],
        ['kelola-instansi', 'admin.instansi.index', 'building', 'Kelola Instansi/Bidang'],
    ];

    $sistem = [
        ['kelola-admin', 'admin.pengguna.index', 'shield', 'Kelola Admin', true],
        ['kelola-admin', 'admin.pengguna.user', 'users', 'Kelola Pengguna'],
    ];

    $pengaturan = [
        ['kelola-template-surat', 'admin.template.index', 'template', 'Pengaturan Surat & SKM', request()->routeIs('admin.template.*', 'admin.skm.*')],
    ];

    $judul = 'mb-2 px-3 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400';
@endphp

{{-- NAVIGASI SIDEBAR --}}
<nav class="flex-1 min-h-0 overflow-y-auto px-3 py-5
            [scrollbar-color:#cbd5e1_transparent]
            dark:[scrollbar-color:#334155_transparent]
            [scrollbar-width:thin]">

    {{-- MENU UTAMA --}}
    <p class="{{ $judul }}">Menu Utama</p>

    <div class="space-y-1">
        @foreach ($menu as [$izin, $rute, $ikon, $nama, $aktifCustom])
            @can($izin)
                <x-admin.nav-link :route="$rute" :icon="$ikon" :active="$aktifCustom">{{ $nama }}</x-admin.nav-link>
            @endcan
        @endforeach
    </div>

    {{-- DATA MASTER --}}
    @canany(['kelola-dinas', 'kelola-instansi'])
        <div class="mt-6 border-t border-slate-200 pt-5 dark:border-slate-800">
            <p class="{{ $judul }}">Data Master</p>

            <div class="space-y-1">
                @foreach ($dataMaster as [$izin, $rute, $ikon, $nama])
                    @can($izin)
                        <x-admin.nav-link :route="$rute" :icon="$ikon">{{ $nama }}</x-admin.nav-link>
                    @endcan
                @endforeach
            </div>
        </div>
    @endcanany

    {{-- MANAJEMEN SISTEM --}}
    @can('kelola-admin')
        <div class="mt-6 border-t border-slate-200 pt-5 dark:border-slate-800">
            <p class="{{ $judul }}">Manajemen Sistem</p>

            <div class="space-y-1">
                @foreach ($sistem as $item)
                    <x-admin.nav-link :route="$item[1]" :icon="$item[2]" :exact="$item[4] ?? false">{{ $item[3] }}</x-admin.nav-link>
                @endforeach
            </div>
        </div>
    @endcan

    {{-- PENGATURAN --}}
    @can('kelola-template-surat')
        <div class="mt-6 border-t border-slate-200 pt-5 dark:border-slate-800">
            <p class="{{ $judul }}">Pengaturan</p>

            <div class="space-y-1">
                    @foreach ($pengaturan as [$izin, $rute, $ikon, $nama, $aktifCustom])
                    @can($izin)
                        <x-admin.nav-link :route="$rute" :icon="$ikon" :active="$aktifCustom">{{ $nama }}</x-admin.nav-link>
                    @endcan
                @endforeach
            </div>
        </div>
    @endcan
</nav>

{{-- BAGIAN BAWAH SIDEBAR --}}
<div class="shrink-0 border-t border-slate-200 p-3 dark:border-slate-800">
    <form action="{{ route('logout') }}" method="POST" class="m-0">
        @csrf

        <button type="submit"
                class="group flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-semibold
                       text-slate-700 transition-colors duration-150
                       hover:bg-rose-50 hover:text-rose-700
                       dark:text-slate-200 dark:hover:bg-rose-500/10 dark:hover:text-rose-300
                       focus:outline-none focus:ring-2 focus:ring-rose-400/40">

            <x-ikon name="logout" class="h-5 w-5 text-slate-500 group-hover:text-rose-500 dark:text-slate-400" />

            Keluar Sistem
        </button>
    </form>

    {{-- IDENTITAS SISTEM --}}
    <div class="mt-3 flex items-center gap-2 px-3 pb-1">
        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>

        <p class="text-xs text-slate-500 dark:text-slate-400">SIMANTARA · Kabupaten Ponorogo</p>
    </div>
</div>