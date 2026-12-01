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

    $grid = 'grid grid-cols-1 gap-x-8 gap-y-4 sm:grid-cols-2';
@endphp

<div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

    <div class="space-y-6 xl:col-span-2">

        {{-- DATA DIRI / KETUA KELOMPOK --}}
        <section class="usr-card usr-card-body">
            <h3 class="usr-title">{{ $kelompok ? 'Data Ketua Kelompok' : 'Data Diri & Akademik' }}</h3>

            <dl class="mt-5 {{ $grid }}">
                @foreach ($dataDiri as $nama => $nilai)
                    <div>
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
                        <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                            <p class="usr-label">Anggota {{ $loop->iteration }}</p>

                            <dl class="mt-3 {{ $grid }}">
                                @foreach ($labelAnggota as $kolom => $label)
                                    <div>
                                        <dt class="usr-label">{{ $label }}</dt>
                                        <dd class="usr-value">{{ $a->{$kolom} ?: '-' }}</dd>
                                    </div>
                                @endforeach
                            </dl>

                            @if ($a->surat_pengantar)
                                <a href="{{ asset('storage/' . $a->surat_pengantar) }}" target="_blank" rel="noopener"
                                   class="usr-btn usr-btn-sm usr-btn-lembut mt-3">
                                    Lihat Surat Pengantar
                                </a>
                            @endif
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

            <dl class="mt-5 {{ $grid }}">
                @foreach ($instansiPeriode as $nama => $nilai)
                    <div>
                        <dt class="usr-label">{{ $nama }}</dt>
                        <dd class="usr-value">{{ $nilai ?: '-' }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        {{-- BERKAS TERLAMPIR --}}
        <section class="usr-card usr-card-body">
            <h3 class="usr-title">Berkas Terlampir</h3>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                @foreach (['surat_pengantar' => 'Surat Pengantar', 'proposal' => 'Proposal'] as $kolom => $nama)
                    @if (filled($pendaftaran->{$kolom}))
                        <a href="{{ asset('storage/' . $pendaftaran->{$kolom}) }}" target="_blank" rel="noopener"
                           class="usr-btn usr-btn-sm usr-btn-lembut">
                            {{ $nama }}
                        </a>
                    @else
                        <span class="usr-badge usr-badge-slate">Tidak ada {{ strtolower($nama) }}</span>
                    @endif
                @endforeach
            </div>
        </section>

    </div>

    {{-- INFORMASI PENGAJUAN --}}
    <aside class="usr-card usr-card-top usr-card-body space-y-3">
        <div>
            <p class="usr-label">Status</p>
            <div class="mt-1"><x-status-badge :status="$pendaftaran->status" /></div>
        </div>

        <div class="space-y-1 border-t border-slate-200 pt-3 text-sm text-slate-500 dark:border-slate-800 dark:text-slate-400">
            <p>Diajukan: {{ $pendaftaran->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</p>
            <p>Terakhir diperbarui: {{ $pendaftaran->updated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</p>
        </div>
    </aside>

</div>