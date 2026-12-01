{{-- resources/views/components/admin/table-card.blade.php
     Dipertahankan agar pemanggilan lama tidak error; kini hanya pembungkus x-admin.kartu,
     jadi tampilannya otomatis sama dengan semua kartu lain. --}}
@props([
    'title'       => '',
    'description' => null,
    'icon'        => null,   // diabaikan (tidak lagi ditampilkan)
    'titleSize'   => null,   // diabaikan (ukuran judul kartu seragam)
])

<x-admin.kartu :title="$title" :description="$description" flush {{ $attributes }}>
    @isset($actions)
        <x-slot:actions>{{ $actions }}</x-slot:actions>
    @endisset

    <div class="overflow-x-auto">
        {{ $slot }}
    </div>
</x-admin.kartu>