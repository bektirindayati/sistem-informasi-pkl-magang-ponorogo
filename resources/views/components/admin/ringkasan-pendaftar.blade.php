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

    $grid = 'grid grid-cols-1 gap-x-8 gap-y-4 sm:grid-cols-2';
@endphp

<div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-3">

    <div class="space-y-5 xl:col-span-2">

        {{-- DATA DIRI / KETUA KELOMPOK --}}
        <x-admin.kartu :title="$kelompok ? 'Data Ketua Kelompok' : 'Data Diri & Akademik'">
            <dl class="{{ $grid }}">
                @foreach ($dataDiri as $nama => $nilai)
                    <div>
                        <dt class="adm-label">{{ $nama }}</dt>
                        <dd class="adm-value">{{ $nilai ?: '-' }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-admin.kartu>

        {{-- ANGGOTA KELOMPOK --}}
        @if ($kelompok)
            <x-admin.kartu :title="'Anggota Kelompok (' . $pendaftaran->anggotas->count() . ')'">
                <div class="space-y-3">
                    @forelse ($pendaftaran->anggotas as $a)
                        <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                            <p class="adm-label">Anggota {{ $loop->iteration }}</p>

                            <dl class="mt-3 {{ $grid }}">
                                @foreach ($labelAnggota as $kolom => $label)
                                    <div>
                                        <dt class="adm-label">{{ $label }}</dt>
                                        <dd class="adm-value">{{ $a->{$kolom} ?: '-' }}</dd>
                                    </div>
                                @endforeach
                            </dl>

                            @if ($a->surat_pengantar)
                                <div class="mt-3">
                                    <x-admin.file-link :href="asset('storage/' . $a->surat_pengantar)" label="Lihat Surat Pengantar" />
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="adm-muted">Belum ada anggota.</p>
                    @endforelse
                </div>
            </x-admin.kartu>
        @endif

        {{-- INSTANSI TUJUAN & PERIODE --}}
        <x-admin.kartu title="Instansi Tujuan &amp; Periode">
            <dl class="{{ $grid }}">
                @foreach ($instansiPeriode as $nama => $nilai)
                    <div>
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

    {{-- INFORMASI PENGAJUAN --}}
    <x-admin.kartu>
        <div class="space-y-2 text-sm text-slate-500 dark:text-slate-400">
            <p>Diajukan: {{ $pendaftaran->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</p>
            <p>Terakhir diperbarui: {{ $pendaftaran->updated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</p>
        </div>
    </x-admin.kartu>

</div>