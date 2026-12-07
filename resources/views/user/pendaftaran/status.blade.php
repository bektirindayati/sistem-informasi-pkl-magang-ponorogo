@extends('user.layout.app')

@section('title', 'Status Pendaftaran')

@section('content')
<x-page>

    <x-page-header
        eyebrow="Pendaftaran"
        title="Status Pendaftaran"
    >
        Pantau progres verifikasi pengajuan magang/PKL kamu.

        <x-slot:action>
            <x-button :href="route('user.pendaftaran.riwayat')" variant="secondary" size="sm">
                Lihat Riwayat
            </x-button>
        </x-slot:action>
    </x-page-header>

    @if(session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    @if(session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    @if(!$pendaftaran)

        {{-- BELUM PERNAH MENDAFTAR --}}
        <x-card class="text-center !py-14">
            <div class="mx-auto mb-3.5 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                <x-ikon name="inbox" class="h-6 w-6" />
            </div>

            <h2 class="text-base font-bold text-slate-900 dark:text-white">
                Belum Ada Pendaftaran
            </h2>

            <p class="mx-auto mt-1 mb-6 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                Kamu belum pernah mengajukan pendaftaran magang atau PKL. Mulai ajukan sekarang.
            </p>

            <x-button :href="route('user.pendaftaran.create')">
                Daftar Sekarang
            </x-button>
        </x-card>

    @else

        @php
            $status = $pendaftaran->status;

            // Tiga langkah: dikirim -> verifikasi -> keputusan
            $langkah = [
                ['label' => 'Data Dikirim', 'state' => $status === 'draft' ? 'active' : 'done'],
                ['label' => 'Verifikasi', 'state' => match (true) {
                    $status === 'draft'                      => 'todo',
                    in_array($status, ['pending', 'revisi']) => 'active',
                    default                                  => 'done',
                }],
                ['label' => 'Keputusan', 'state' => match ($status) {
                    'diterima', 'selesai' => 'done',
                    'ditolak'             => 'rejected',
                    default               => 'todo',
                }],
            ];

            $warnaBulat = [
                'done'     => 'bg-emerald-500 text-white shadow-sm shadow-emerald-500/20',
                'active'   => 'bg-blue-600 text-white ring-4 ring-blue-100 dark:ring-blue-500/20',
                'rejected' => 'bg-rose-500 text-white shadow-sm shadow-rose-500/20',
                'todo'     => 'bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-400',
            ];

            $warnaGaris = fn ($state) => match ($state) {
                'done'     => 'bg-emerald-500',
                'active'   => 'bg-blue-500',
                'rejected' => 'bg-rose-400',
                default    => 'bg-slate-200 dark:bg-slate-700',
            };

            $bolehBatal = in_array($status, ['draft', 'pending', 'revisi', 'ditolak']);
        @endphp

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

            {{-- ===== KOLOM KIRI: PROGRES & DOKUMEN (2/3) ===== --}}
            <div class="space-y-6 lg:col-span-2">

                <x-card :pad="false">

                    {{-- Header Kartu --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800 sm:px-6">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="text-base font-bold text-slate-900 dark:text-white">
                                Pendaftaran #{{ $nomorUrut }}
                            </span>
                            <x-status-badge :status="$status" />
                        </div>

                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-400 dark:text-slate-500">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $pendaftaran->created_at->translatedFormat('d M Y') }}
                        </span>
                    </div>

                    {{-- Stepper --}}
                    @if($status !== 'revisi')
                        <div class="border-b border-slate-100 bg-slate-50/50 px-5 py-5 dark:border-slate-800 dark:bg-slate-800/30 sm:px-6">
                            <div class="mx-auto flex max-w-md items-start">
                                @foreach($langkah as $i => $item)
                                    @if($i > 0)
                                        <div class="mx-1.5 mt-[13px] h-0.5 flex-1 rounded-full {{ $warnaGaris($item['state']) }}"></div>
                                    @endif

                                    <div class="flex w-20 shrink-0 flex-col items-center">
                                        <div class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold transition {{ $warnaBulat[$item['state']] }}">
                                            @switch($item['state'])
                                                @case('done')
                                                    <x-ikon name="check" class="h-4 w-4" />
                                                    @break
                                                @case('rejected')
                                                    <x-ikon name="x" class="h-4 w-4" />
                                                    @break
                                                @default
                                                    <span class="h-2 w-2 rounded-full bg-current"></span>
                                            @endswitch
                                        </div>

                                        <span class="mt-2 text-center text-xs font-semibold leading-tight {{ $item['state'] === 'todo' ? 'text-slate-400 dark:text-slate-500' : 'text-slate-700 dark:text-slate-200' }}">
                                            {{ $item['label'] }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Konten Utama Sesuai Status --}}
                    <div class="p-5 sm:p-6">

                        @if($status === 'pending')

                            <div class="flex items-start gap-4 rounded-xl border border-blue-100 bg-blue-50/60 p-4 dark:border-blue-500/20 dark:bg-blue-500/10">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-lg text-blue-700 dark:bg-blue-500/20 dark:text-cyan-300">
                                    ⏳
                                </div>

                                <div>
                                    <h3 class="text-base font-bold text-slate-900 dark:text-white">
                                        Sedang dalam proses verifikasi
                                    </h3>
                                    <p class="mt-1 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                                        Admin sedang memeriksa kelengkapan data dan dokumen kamu. Kamu akan diberi tahu begitu ada keputusan.
                                    </p>
                                </div>
                            </div>

                            <p class="mt-4 text-xs text-slate-400 dark:text-slate-500">
                                * Data pendaftaran tidak dapat diubah selama masih dalam proses verifikasi.
                            </p>

                        @elseif($status === 'revisi')

                            <div class="rounded-xl border border-orange-200 bg-orange-50/80 p-4 sm:p-5 dark:border-orange-500/30 dark:bg-orange-500/10">
                                <h3 class="text-base font-bold text-orange-800 dark:text-orange-300">
                                    Perlu Perbaikan Data
                                </h3>

                                <p class="mt-1 mb-4 text-sm text-orange-900/80 dark:text-orange-200/80">
                                    Silakan perbaiki data sesuai catatan admin di bawah ini.
                                </p>

                                <div class="rounded-lg border border-orange-200/80 bg-white p-4 dark:border-orange-500/20 dark:bg-slate-800">
                                    <p class="mb-1 text-[11px] font-bold uppercase tracking-wider text-orange-600 dark:text-orange-400">
                                        Catatan Admin
                                    </p>
                                    <p class="text-sm leading-relaxed text-slate-700 dark:text-slate-200">
                                        "{{ $pendaftaran->alasan_revisi ?? 'Tidak ada catatan khusus.' }}"
                                    </p>
                                </div>

                                <x-button :href="route('user.pendaftaran.edit', $pendaftaran->id)" variant="orange" class="mt-4">
                                    Perbaiki Pendaftaran
                                </x-button>
                            </div>

                       @elseif($status === 'diterima')

                            {{-- Banner Sukses Terpisah dengan Kontras Lembut --}}
                            <div class="flex items-start gap-3.5 rounded-xl border border-emerald-200/80 bg-emerald-50/70 p-4 dark:border-emerald-500/20 dark:bg-emerald-500/10">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400">
                                    <x-ikon name="check-circle" class="h-5 w-5" />
                                </div>

                                <div>
                                    <h3 class="text-base font-bold text-emerald-950 dark:text-emerald-200">
                                        Selamat, pendaftaran kamu diterima!
                                    </h3>
                                    <p class="mt-0.5 text-sm leading-relaxed text-emerald-800/80 dark:text-emerald-300/80">
                                        Pengajuan magang/PKL kamu telah disetujui oleh instansi tujuan. Unduh dokumen resmi di bawah ini.
                                    </p>
                                </div>
                            </div>

                            {{-- Satu List Berbingkai untuk Semua Dokumen --}}
                            <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white divide-y divide-slate-200 dark:border-slate-700 dark:bg-slate-900/40 dark:divide-slate-700">
                                <x-user.dokumen jenis="balasan" :pendaftaran="$pendaftaran" />
                                <x-user.dokumen jenis="selesai" :pendaftaran="$pendaftaran" />
                                <x-user.dokumen jenis="sertifikat" :pendaftaran="$pendaftaran" />
                            </div>

                        @elseif($status === 'ditolak')

                            <div class="rounded-xl border border-rose-200 bg-rose-50/80 p-4 sm:p-5 dark:border-rose-500/30 dark:bg-rose-500/10">
                                <h3 class="text-base font-bold text-rose-800 dark:text-rose-300">
                                    Pendaftaran Ditolak
                                </h3>

                                <div class="mt-3 rounded-lg border border-rose-200/80 bg-white p-4 dark:border-rose-500/20 dark:bg-slate-800">
                                    <p class="mb-1 text-[11px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400">
                                        Alasan Penolakan
                                    </p>
                                    <p class="text-sm leading-relaxed text-slate-700 dark:text-slate-200">
                                        "{{ $pendaftaran->alasan_penolakan ?? 'Tidak ada catatan khusus.' }}"
                                    </p>
                                </div>

                                <x-button :href="route('user.pendaftaran.create')" class="mt-4">
                                    Daftar Magang Lagi
                                </x-button>
                            </div>

                        @elseif($status === 'selesai')

                            <div class="flex items-start gap-3.5 rounded-xl border border-cyan-200/80 bg-cyan-50/70 p-4 dark:border-cyan-500/20 dark:bg-cyan-500/10">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700 dark:bg-cyan-500/20 dark:text-cyan-300">
                                    <x-ikon name="flag" class="h-5 w-5" />
                                </div>

                                <div>
                                    <h3 class="text-base font-bold text-cyan-950 dark:text-cyan-200">
                                        Magang telah selesai
                                    </h3>
                                    <p class="mt-0.5 text-sm leading-relaxed text-cyan-800/80 dark:text-cyan-300/80">
                                        Periode magang/PKL kamu di instansi ini sudah berakhir. Terima kasih atas kontribusinya!
                                    </p>
                                </div>
                            </div>

                            {{-- Satu List Berbingkai untuk Semua Dokumen --}}
                            <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white divide-y divide-slate-200 dark:border-slate-700 dark:bg-slate-900/40 dark:divide-slate-700">
                                <x-user.dokumen jenis="balasan" :pendaftaran="$pendaftaran" />
                                <x-user.dokumen jenis="selesai" :pendaftaran="$pendaftaran" />
                                <x-user.dokumen jenis="sertifikat" :pendaftaran="$pendaftaran" />
                            </div>
                        @elseif($status === 'draft')

                            <div class="flex items-start gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800/50">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-200/70 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                                    <x-ikon name="edit" class="h-5 w-5" />
                                </div>

                                <div>
                                    <h3 class="text-base font-bold text-slate-900 dark:text-white">
                                        Masih draft, belum dikirim
                                    </h3>
                                    <p class="mt-1 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                                        Lanjutkan mengisi formulir dan kirim pengajuan kalau sudah yakin datanya benar.
                                    </p>
                                </div>
                            </div>

                            <x-button :href="route('user.pendaftaran.edit', $pendaftaran->id)" variant="warning" class="mt-4">
                                Lanjutkan Draft
                            </x-button>

                        @endif
                    </div>
                </x-card>

            </div>

            {{-- ===== KOLOM KANAN: DETAIL PENGAJUAN (1/3) ===== --}}
            <x-card class="lg:col-span-1">

                <div class="border-b border-slate-100 pb-3 dark:border-slate-800">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                        Detail Pengajuan
                    </h2>
                </div>

                <dl class="mt-4 space-y-4">
                    @foreach([
                        'Jenis Pendaftaran' => $pendaftaran->tipe === 'kelompok'
                            ? 'Berkelompok · ' . ($pendaftaran->anggotas->count() + 1) . ' orang'
                            : 'Mandiri',

                        'Instansi Tujuan' => $pendaftaran->dinas_tujuan,
                        'Bidang'          => $pendaftaran->divisi,
                        'Kategori'        => $pendaftaran->kategori,

                        'Periode Magang' => ($pendaftaran->tanggal_mulai && $pendaftaran->tanggal_selesai)
                            ? \Carbon\Carbon::parse($pendaftaran->tanggal_mulai)->translatedFormat('d M Y')
                                . ' – '
                                . \Carbon\Carbon::parse($pendaftaran->tanggal_selesai)->translatedFormat('d M Y')
                            : null,

                        'Tanggal Diajukan' => $pendaftaran->created_at->translatedFormat('d M Y, H:i'),
                    ] as $label => $nilai)

                        @if(filled($nilai))
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                                    {{ $label }}
                                </dt>

                                <dd class="mt-0.5 text-sm font-semibold leading-snug text-slate-900 dark:text-slate-100 break-words">
                                    {{ $nilai }}
                                </dd>
                            </div>
                        @endif

                    @endforeach
                </dl>

                {{-- DAFTAR ANGGOTA KELOMPOK --}}
                @if ($pendaftaran->tipe === 'kelompok')
                    <div class="mt-5 border-t border-slate-100 pt-4 dark:border-slate-800">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                            Anggota Kelompok ({{ $pendaftaran->anggotas->count() + 1 }})
                        </p>

                        <ul class="mt-2.5 space-y-2">
                            <li class="flex items-center justify-between gap-2 text-sm font-semibold text-slate-900 dark:text-slate-100">
                                <span class="truncate">{{ $pendaftaran->nama_lengkap }}</span>
                                <span class="shrink-0 rounded-md bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-cyan-300">
                                    Ketua
                                </span>
                            </li>

                            @foreach ($pendaftaran->anggotas as $a)
                                <li class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300">
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                                    <span class="truncate">{{ $a->nama_lengkap }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- TOMBOL BATAL PENGAJUAN --}}
                @if($bolehBatal)
                    <form action="{{ route('user.pendaftaran.destroy', $pendaftaran->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?')"
                          class="mt-5 border-t border-slate-100 pt-4 dark:border-slate-800">

                        @csrf
                        @method('DELETE')

                        <x-button type="submit" variant="danger" size="sm" class="w-full">
                            {{ $status === 'draft' ? 'Hapus Draft' : 'Batalkan Pengajuan' }}
                        </x-button>
                    </form>
                @endif
                </x-card>
            </div>

        </div>

        {{-- Pengingat SKM sebelum sertifikat diunduh --}}
        @if (in_array($status, ['diterima', 'selesai'], true))
            <x-pendaftaran.skm-popup :dinas="$pendaftaran->dinas" />
        @endif

    @endif

</x-page>
@endsection
