{{-- <x-admin.tab-pengaturan /> : tab Template Surat | Barcode SKM, dipasang di atas kedua halaman --}}
@php
    $tab = [
        ['admin.template.index', 'admin.template.*', 'Template Surat'],
        ['admin.skm.index',      'admin.skm.*',      'Barcode SKM'],
    ];
@endphp

<nav class="adm-card flex gap-6 overflow-x-auto px-5 md:px-6" role="tablist" aria-label="Pengaturan surat dan SKM">
    @foreach ($tab as [$rute, $pola, $nama])
        <a href="{{ route($rute) }}" role="tab"
           aria-selected="{{ request()->routeIs($pola) ? 'true' : 'false' }}"
           class="flex items-center whitespace-nowrap border-b-2 border-transparent py-3.5 text-sm font-semibold
                  text-slate-500 transition hover:text-slate-800 dark:text-slate-400 dark:hover:text-white
                  aria-selected:border-cyan-600 aria-selected:text-cyan-700
                  dark:aria-selected:border-cyan-400 dark:aria-selected:text-cyan-300">
            {{ $nama }}
        </a>
    @endforeach
</nav>