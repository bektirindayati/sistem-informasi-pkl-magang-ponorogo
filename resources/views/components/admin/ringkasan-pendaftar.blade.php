{{-- resources/views/components/admin/ringkasan-pendaftar.blade.php (data pengajuan lengkap) --}}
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

    // Kartu sudah melebar penuh, sehingga grid 4 kolom & 3 kolom membuat tampilan jauh lebih ringkas
    $grid4 = 'grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-4';
    $grid3 = 'grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3';
@endphp

<div class="space-y-5">

{{-- BARIS INFORMASI PENGAJUAN DI ATAS SENDIRI --}}
    <div class="adm-card flex flex-col gap-2 px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between md:px-6">
        <div class="flex items-center gap-2">
            <span class="adm-label">Status Saat Ini</span>
            <x-admin.badge-status :status="$pendaftaran->status" />
        </div>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
            <span class="inline-flex items-center gap-1.5">
                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Diajukan: <strong class="font-semibold text-slate-700 dark:text-slate-200">{{ $pendaftaran->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</strong></span>
            </span>

            <span class="hidden text-slate-300 dark:text-slate-700 sm:inline" aria-hidden="true">•</span>

            <span class="inline-flex items-center gap-1.5">
                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Terakhir diperbarui: <strong class="font-semibold text-slate-700 dark:text-slate-200">{{ $pendaftaran->updated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</strong></span>
            </span>
        </div>
    </div>

    {{-- DATA DIRI / KETUA KELOMPOK (4 kolom x 2 baris) --}}
    <x-admin.kartu :title="$kelompok ? 'Data Ketua Kelompok' : 'Data Diri & Akademik'">
        <dl class="{{ $grid4 }}">
            @foreach ($dataDiri as $nama => $nilai)
                <div class="min-w-0">
                    <dt class="adm-label">{{ $nama }}</dt>
                    <dd class="adm-value">{{ $nilai ?: '-' }}</dd>
                </div>
            @endforeach
        </dl>
    </x-admin.kartu>

    {{-- ANGGOTA KELOMPOK (2 kartu berdampingan di layar besar, masing-masing 2x3 kolom) --}}
    @if ($kelompok)
        @php
            $jumlahAnggota = $pendaftaran->anggotas->count();
            $gridKartuAnggota = $jumlahAnggota > 1
                ? 'grid grid-cols-1 gap-4 xl:grid-cols-2'
                : 'grid grid-cols-1 gap-4';
            $gridIsiAnggota = 'mt-3 grid grid-cols-1 gap-x-5 gap-y-3.5 sm:grid-cols-2';
        @endphp

        <x-admin.kartu :title="'Anggota Kelompok (' . $jumlahAnggota . ')'">
            @if ($jumlahAnggota > 0)
                <div class="{{ $gridKartuAnggota }}">
                    @foreach ($pendaftaran->anggotas as $a)
                        <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-slate-50/40 p-4 dark:border-slate-700 dark:bg-slate-800/30">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/80 pb-2.5 dark:border-slate-700/80">
                                    <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-cyan-400">
                                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-blue-100 text-[11px] text-blue-700 dark:bg-cyan-500/20 dark:text-cyan-300">{{ $loop->iteration }}</span>
                                        Anggota {{ $loop->iteration }}
                                    </span>

                                    @if ($a->surat_pengantar)
                                        <x-admin.file-link :href="asset('storage/' . $a->surat_pengantar)" label="Surat Pengantar" />
                                    @endif
                                </div>

                                <dl class="{{ $gridIsiAnggota }}">
                                    @foreach ($labelAnggota as $kolom => $label)
                                        <div class="min-w-0">
                                            <dt class="adm-label">{{ $label }}</dt>
                                            <dd class="adm-value break-words">{{ $a->{$kolom} ?: '-' }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="adm-muted">Belum ada anggota.</p>
            @endif
        </x-admin.kartu>
    @endif

{{-- INSTANSI TUJUAN & PERIODE (4 kolom x 1 baris) --}}
    <x-admin.kartu title="Instansi Tujuan & Periode">
        <dl class="{{ $grid4 }}">
            @foreach ($instansiPeriode as $nama => $nilai)
                <div class="min-w-0">
                    <dt class="adm-label">{{ $nama }}</dt>
                    <dd class="adm-value">{{ $nilai ?: '-' }}</dd>
                </div>
            @endforeach
        </dl>
    </x-admin.kartu>

    {{-- BERKAS TERLAMPIR --}}
    <x-admin.kartu title="Berkas Terlampir">
        <div class="flex flex-wrap gap-2">
            @foreach (['surat_pengantar' => 'Surat Pengantar', 'proposal' => 'Proposal'] as $kolom => $nama)
                <x-admin.file-link
                    :href="filled($pendaftaran->{$kolom}) ? asset('storage/' . $pendaftaran->{$kolom}) : null"
                    :label="$nama"
                    :empty-text="'Tidak ada ' . strtolower($nama)" />
            @endforeach
        </div>
    </x-admin.kartu>

</div>