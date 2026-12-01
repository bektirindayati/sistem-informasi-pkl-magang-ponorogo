{{--
    Komponen: <x-admin.kolom-cari :action="route(...)" placeholder="Cari ..." :nilai="request('search')" />
    (resources/views/components/admin/kolom-cari.blade.php)
    Kolom pencarian standar (GET ?search=...). Tombol Reset muncul bila sedang mencari.
--}}
@props(['action', 'placeholder' => 'Cari...', 'nilai' => null])

<form method="GET" action="{{ $action }}" class="flex w-full items-center gap-2 lg:w-[420px]">
    <div class="relative min-w-0 flex-1">
        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/>
        </svg>
        <input type="search" name="search" value="{{ $nilai }}" placeholder="{{ $placeholder }}"
               class="adm-input pl-9">
    </div>

    <button type="submit" class="adm-btn adm-btn-utama">Cari</button>

    @if (filled($nilai))
        <a href="{{ $action }}" class="adm-btn adm-btn-netral">Reset</a>
    @endif
</form>