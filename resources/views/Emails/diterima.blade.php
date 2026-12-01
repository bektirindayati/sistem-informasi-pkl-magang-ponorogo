@php
    // Pendaftaran baru mengisi relasi dinas/bidang; data lama masih memakai kolom teks.
    $dinas  = $p->dinas?->nama_dinas ?? $p->dinas_tujuan;
    $bidang = $p->bidang?->nama_bidang ?? $p->divisi;
@endphp
<x-mail::message>
# Selamat, {{ $nama }}!

Pendaftaran magang Anda di **{{ $dinas }}** pada bidang **{{ $bidang }}** telah **diterima**. Seluruh berkas yang Anda ajukan sudah kami periksa dan memenuhi persyaratan, sehingga Anda dapat mulai mempersiapkan diri untuk mengikuti kegiatan magang sesuai jadwal yang Anda ajukan.

<x-mail::panel>
**Instansi tujuan:** {{ $dinas }}<br>
**Bidang penempatan:** {{ $bidang }}<br>
**Periode magang:** {{ $periode }}@if ($p->tipe === 'kelompok')<br>
**Peserta:** Kelompok, {{ $p->anggotas->count() + 1 }} orang (Anda sebagai ketua)@endif
</x-mail::panel>

Surat balasan penerimaan, surat keterangan selesai magang, dan sertifikat diterbitkan melalui sistem, bukan melalui email. **Email ini adalah satu-satunya pemberitahuan yang kami kirim lewat email**, jadi mohon cek halaman status pendaftaran Anda secara berkala. Tombol unduh akan muncul di halaman tersebut begitu dokumen diterbitkan.
@if ($p->tipe === 'kelompok')

Sebagai ketua kelompok, Anda dapat mengunduh dokumen tersebut dan membagikannya kepada anggota kelompok.
@endif

<x-mail::button :url="$url">
Buka Halaman Status
</x-mail::button>

Apabila ada hal yang ingin ditanyakan, silakan menghubungi dinas melalui kontak resmi yang tersedia. Terima kasih atas minat dan kepercayaan Anda kepada kami.

Hormat kami,<br>
{{ config('app.name') }}
</x-mail::message>