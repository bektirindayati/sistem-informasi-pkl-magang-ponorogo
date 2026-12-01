{{--
    Komponen: <x-admin.badge-status :status="$item->status" />
    (resources/views/components/admin/badge-status.blade.php)
    Satu-satunya tempat label dan warna status pendaftaran di panel admin.
--}}
@props(['status'])

@php
    $peta = [
        'pending'  => ['adm-badge-amber',   'Menunggu Verifikasi'],
        'revisi'   => ['adm-badge-orange',  'Perlu Revisi'],
        'diterima' => ['adm-badge-emerald', 'Diterima'],
        'ditolak'  => ['adm-badge-rose',    'Ditolak'],
        'selesai'  => ['adm-badge-cyan',    'Selesai Magang'],
    ];

    [$kelas, $teks] = $peta[$status] ?? ['adm-badge-slate', ucfirst((string) $status)];
@endphp

<span class="adm-badge {{ $kelas }}">{{ $teks }}</span>