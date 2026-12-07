@php
    $dinas  = $p->dinas?->nama_dinas ?? $p->dinas_tujuan;
    $bidang = $p->bidang?->nama_bidang ?? $p->divisi;
@endphp
<x-mail::message>
# Halo, {{ $namaAdmin }}

@if ($ulang)
Pendaftar berikut **mengirim ulang pengajuannya setelah revisi** dan menunggu pemeriksaan Anda.
@else
Ada **pendaftar baru** magang/PKL di {{ $dinas }}. Mohon cek sistem SIMANTARA untuk memeriksa berkasnya.
@endif

<x-mail::panel>
**Nama:** {{ $p->nama_lengkap }}<br>
**Asal instansi:** {{ $p->instansi }}<br>
**Bidang tujuan:** {{ $bidang }}<br>
**Periode magang:** {{ $periode }}@if ($p->tipe === 'kelompok')<br>
**Peserta:** Kelompok, {{ $p->anggotas->count() + 1 }} orang (ketua: {{ $p->nama_lengkap }})@endif
</x-mail::panel>

<x-mail::button :url="$url">
Periksa Pengajuan
</x-mail::button>

Anda perlu masuk ke SIMANTARA untuk melihat berkas dan menentukan status pengajuan.

Hormat kami,<br>
{{ config('app.name') }}
</x-mail::message>