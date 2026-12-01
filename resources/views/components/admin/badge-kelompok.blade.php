{{-- resources/views/components/admin/badge-kelompok.blade.php --}}
@props(['pendaftaran'])

@if ($pendaftaran->tipe === 'kelompok')
    <span class="adm-badge adm-badge-indigo">
        Kelompok · {{ ($pendaftaran->anggotas_count ?? $pendaftaran->anggotas->count()) + 1 }} orang
    </span>
@endif