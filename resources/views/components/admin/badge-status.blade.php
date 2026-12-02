{{--
    Komponen: <x-admin.badge-status :status="$item->status" />
    (resources/views/components/admin/badge-status.blade.php)
    Satu-satunya tempat label dan warna status pendaftaran di panel admin.
--}}
@props(['status'])

@php
    $peta = [
        'pending'  => ['adm-badge-amber',   'bg-amber-500',   'Menunggu Verifikasi'],
        'revisi'   => ['adm-badge-orange',  'bg-orange-500',  'Perlu Revisi'],
        'diterima' => ['adm-badge-emerald', 'bg-emerald-500', 'Diterima'],
        'ditolak'  => ['adm-badge-rose',    'bg-rose-500',    'Ditolak'],
        'selesai'  => ['adm-badge-cyan',    'bg-cyan-500',    'Selesai Magang'],
    ];

    [$kelas, $titik, $teks] = $peta[$status] ?? ['adm-badge-slate', 'bg-slate-400', ucfirst((string) $status)];
@endphp

<span class="adm-badge {{ $kelas }} inline-flex items-center gap-1.5 whitespace-nowrap font-semibold">
    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $titik }}" aria-hidden="true"></span>
    <span>{{ $teks }}</span>
</span>