{{-- resources/views/components/pendaftaran/detail-data.blade.php --}}
@props(['pendaftaran'])

@php
    $tgl = fn ($nilai) => $nilai ? \Carbon\Carbon::parse($nilai)->translatedFormat('d M Y') : '-';
    $kelompok = $pendaftaran->tipe === 'kelompok';

    $dataDiri = [
        'Jenis Pendaftaran'     => \App\Models\PendaftaranMagang::TIPE[$pendaftaran->tipe] ?? '-',
        'Nama Lengkap'          => $pendaftaran->nama_lengkap,
        'Kategori'              => $pendaftaran->kategori,
        'NIM / NISN'            => $pendaftaran->nim_nisn,
        'Nomor Surat Pengantar' => $pendaftaran->nomor_surat_pengantar,
        'No. WhatsApp / HP'     => $pendaftaran->no_hp,
        'Asal Instansi'         => $pendaftaran->instansi,
        'Jurusan'               => $pendaftaran->jurusan,
    ];

    $labelAnggota = [
        'nama_lengkap'          => 'Nama Lengkap',
        'nim_nisn'              => 'NIM / NISN',
        'nomor_surat_pengantar' => 'Nomor Surat Pengantar',
        'instansi'              => 'Asal Instansi',
        'jurusan'               => 'Jurusan',
        'no_hp'                 => 'No. WhatsApp / HP',
    ];

    $instansiPeriode = [
        'Dinas Tujuan'    => $pendaftaran->dinas?->nama_dinas ?? $pendaftaran->dinas_tujuan,
        'Bidang'          => $pendaftaran->bidang?->nama_bidang ?? $pendaftaran->divisi,
        'Tanggal Mulai'   => $tgl($pendaftaran->tanggal_mulai),
        'Tanggal Selesai' => $tgl($pendaftaran->tanggal_selesai),
    ];

    // Grid lebih lapang (hingga 4 kolom di layar desktop lebar) karena kartu sudah melebar penuh
    $grid4 = 'grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-4';
    $grid3 = 'grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3';

    // Gaya tombol "Lihat" berkas (dipakai di kartu anggota dan kartu berkas)
    $tombolLihat = 'inline-flex h-8 shrink-0 items-center gap-1.5 whitespace-nowrap rounded-lg border border-blue-200 bg-white px-3 '
        . 'text-xs font-bold text-blue-700 shadow-sm transition hover:border-blue-300 hover:bg-blue-50 '
        . 'focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 '
        . 'dark:border-cyan-500/30 dark:bg-slate-900 dark:text-cyan-300 dark:hover:bg-cyan-500/10';

    // kolom => [nama, tulisan bila tidak diunggah]
    $berkas = [
        'surat_pengantar' => ['Surat Pengantar', 'Tidak ada surat pengantar'],
        'proposal'        => ['Proposal', 'Tidak ada proposal'],
    ];

    // CV hanya tampil bila kolomnya memang ada di tabel.
    if (array_key_exists('cv', $pendaftaran->getAttributes())) {
        $berkas['cv'] = ['CV', 'Tidak ada CV'];
    }
@endphp

<div class="space-y-6">

    {{-- BARIS INFORMASI PENGAJUAN DI ATAS SENDIRI --}}
    <div class="usr-card flex flex-col gap-3 px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between md:px-6">
        <div class="flex items-center gap-2.5">
            <span class="usr-label">Status Pengajuan</span>
            <x-status-badge :status="$pendaftaran->status" />
        </div>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs sm:text-sm text-slate-500 dark:text-slate-300">
            <span class="inline-flex items-center gap-1.5">
                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Diajukan: <strong class="font-semibold text-slate-700 dark:text-white">{{ $pendaftaran->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</strong></span>
            </span>

            <span class="hidden text-slate-300 dark:text-slate-700 sm:inline" aria-hidden="true">•</span>

            <span class="inline-flex items-center gap-1.5">
                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Terakhir diperbarui: <strong class="font-semibold text-slate-700 dark:text-white">{{ $pendaftaran->updated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</strong></span>
            </span>
        </div>
    </div>

    {{-- DATA DIRI / KETUA KELOMPOK --}}
    <section class="usr-card usr-card-body">
        <h3 class="usr-title">{{ $kelompok ? 'Data Ketua Kelompok' : 'Data Diri & Akademik' }}</h3>

        <dl class="mt-4 {{ $grid4 }}">
            @foreach ($dataDiri as $nama => $nilai)
                <div class="min-w-0">
                    <dt class="usr-label">{{ $nama }}</dt>
                    <dd class="usr-value">{{ $nilai ?: '-' }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- ANGGOTA KELOMPOK --}}
    @if ($kelompok)
        <section class="usr-card usr-card-body">
            <h3 class="usr-title">Anggota Kelompok ({{ $pendaftaran->anggotas->count() }})</h3>

            <div class="mt-4 space-y-3">
                @forelse ($pendaftaran->anggotas as $a)
                    <div class="rounded-xl border border-slate-200 bg-slate-50/40 p-4 dark:border-slate-700 dark:bg-slate-800/30">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/80 pb-2.5 dark:border-slate-700/80">
                            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-cyan-400">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-blue-100 text-[11px] text-blue-700 dark:bg-cyan-500/20 dark:text-cyan-300">{{ $loop->iteration }}</span>
                                Anggota {{ $loop->iteration }}
                            </span>

                            @if ($a->surat_pengantar)
                                <a href="{{ asset('storage/' . $a->surat_pengantar) }}" target="_blank" rel="noopener" class="{{ $tombolLihat }}">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Surat Pengantar
                                </a>
                            @else
                                <span class="text-xs text-slate-400 dark:text-slate-500">Tidak ada surat pengantar</span>
                            @endif
                        </div>

                        <dl class="mt-3 {{ $grid3 }}">
                            @foreach ($labelAnggota as $kolom => $label)
                                <div class="min-w-0">
                                    <dt class="usr-label">{{ $label }}</dt>
                                    <dd class="usr-value">{{ $a->{$kolom} ?: '-' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @empty
                    <p class="usr-muted">Belum ada anggota.</p>
                @endforelse
            </div>
        </section>
    @endif

    {{-- INSTANSI TUJUAN & PERIODE --}}
    <section class="usr-card usr-card-body">
        <h3 class="usr-title">Instansi Tujuan &amp; Periode</h3>

        <dl class="mt-4 {{ $grid4 }}">
            @foreach ($instansiPeriode as $nama => $nilai)
                <div class="min-w-0">
                    <dt class="usr-label">{{ $nama }}</dt>
                    <dd class="usr-value">{{ $nilai ?: '-' }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- BERKAS TERLAMPIR --}}
    <section class="usr-card usr-card-body">
        <h3 class="usr-title">Berkas Terlampir</h3>
        <p class="usr-muted mt-0.5 text-xs">Dokumen persyaratan yang diunggah saat pengajuan. Klik "Lihat" untuk membukanya di tab baru.</p>

        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($berkas as $kolom => [$nama, $kosong])
                @php $ada = filled($pendaftaran->{$kolom}); @endphp

                <div class="flex items-center justify-between gap-3 rounded-xl border p-3.5
                            {{ $ada
                                ? 'border-slate-200 bg-slate-50/60 dark:border-slate-700 dark:bg-slate-800/40'
                                : 'border-dashed border-slate-200 dark:border-slate-700' }}">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg
                                     {{ $ada
                                        ? 'bg-blue-100 text-blue-700 dark:bg-cyan-500/15 dark:text-cyan-300'
                                        : 'bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500' }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </span>

                        <div class="min-w-0">
                            <p class="text-sm font-semibold {{ $ada ? 'text-slate-800 dark:text-white' : 'text-slate-500 dark:text-slate-300' }}">{{ $nama }}</p>
                            <p class="truncate text-xs {{ $ada ? 'text-emerald-700 dark:text-emerald-300' : 'text-slate-400 dark:text-slate-400' }}">
                                {{ $ada ? 'Berkas terunggah' : $kosong }}
                            </p>
                        </div>
                    </div>

                    @if ($ada)
                        <a href="{{ asset('storage/' . $pendaftaran->{$kolom}) }}" target="_blank" rel="noopener" class="{{ $tombolLihat }}">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Lihat
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

</div>