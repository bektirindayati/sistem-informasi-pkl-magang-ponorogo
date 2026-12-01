{{-- <x-admin.file-link :href="asset('storage/'.$item->surat_pengantar)" label="Surat Pengantar" empty-text="Tidak ada" />
     Parameter color dipertahankan agar pemanggilan lama tidak error; semua tautan berkas kini satu warna (biru). --}}
@props(['href' => null, 'label', 'color' => 'blue', 'emptyText' => 'Tidak tersedia'])

@if ($href)
    <a href="{{ $href }}" target="_blank" rel="noopener noreferrer" class="adm-btn adm-btn-sm adm-btn-biru">
        <x-ikon name="document" class="h-4 w-4" />
        {{ $label }}
    </a>
@else
    <span class="adm-badge adm-badge-slate">{{ $emptyText }}</span>
@endif