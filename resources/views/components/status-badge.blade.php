{{-- <x-status-badge :status="$item->status" />  (resources/views/components/status-badge.blade.php)
     Label dan warna sama dengan x-user.badge-status (sisi pengguna) dan x-admin.badge-status (panel admin).
     Kelas usr-* dan adm-* ditulis berdampingan karena komponen ini dipakai di dua layout; yang tidak
     didefinisikan layout aktif diabaikan browser. Bila nanti semua pemakai sudah berganti, cukup pakai komponen khusus tiap sisi. --}}
@props(['status'])

@php
    $peta = [
        'draft'    => ['usr-badge usr-badge-slate adm-badge adm-badge-slate',     'Draft'],
        'pending'  => ['usr-badge usr-badge-amber adm-badge adm-badge-amber',     'Menunggu Verifikasi'],
        'revisi'   => ['usr-badge usr-badge-orange adm-badge adm-badge-orange',   'Perlu Revisi'],
        'diterima' => ['usr-badge usr-badge-emerald adm-badge adm-badge-emerald', 'Diterima'],
        'ditolak'  => ['usr-badge usr-badge-rose adm-badge adm-badge-rose',       'Ditolak'],
        'selesai'  => ['usr-badge usr-badge-cyan adm-badge adm-badge-cyan',       'Selesai'],
    ];

    [$kelas, $label] = $peta[$status] ?? ['usr-badge usr-badge-slate adm-badge adm-badge-slate', ucfirst((string) $status)];
@endphp

<span {{ $attributes->class([$kelas]) }}>{{ $label }}</span>