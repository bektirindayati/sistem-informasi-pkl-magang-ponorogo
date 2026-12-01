{{-- resources/views/components/admin/dokumen.blade.php --}}
{{-- <x-admin.dokumen jenis="balasan|selesai" :pendaftaran="$p" /> --}}
@props(['pendaftaran', 'jenis'])

@php
    $p    = $pendaftaran;
    $zona = config('surat.zona_waktu', config('app.timezone'));

    // Dokumen terbuka sejak pendaftaran diterima.
    $aktif = in_array($p->status, ['diterima', 'selesai'], true);

    $c = [
        'balasan' => [
            'judul' => 'Surat Balasan (Diterima)', 'rute' => 'admin.surat',
            'status' => 'status_surat', 'pdf' => 'surat_balasan',
            'file' => 'file_surat_balasan', 'waktu' => 'surat_balasan_terbit_at', 'terbit' => $p->suratTerbit(),
        ],
        'selesai' => [
            'judul' => 'Surat Selesai Magang', 'rute' => 'admin.surat-selesai',
            'status' => 'status_surat_selesai', 'pdf' => 'surat_selesai',
            'file' => 'file_surat_selesai', 'waktu' => 'surat_selesai_terbit_at', 'terbit' => $p->suratSelesaiTerbit(),
        ],
    ][$jenis];

    $terbit = $c['terbit'];
    $adaPdf = filled($p->{$c['file']});

    // Pesan konfirmasi
    $pesanTerbit = 'Apakah Anda yakin untuk menerbitkan surat?'
        . ($adaPdf ? '' : "\n\nPDF resmi belum diunggah.");
    $pesanTarik = 'Apakah Anda ingin menarik surat yang sudah diterbitkan?';

    // Hanya satu tombol berwarna kuat (aksi utama); sisanya netral supaya baris tidak ramai.
    $btn    = 'inline-flex h-9 items-center justify-center whitespace-nowrap rounded-lg border px-3.5 text-sm font-semibold transition';
    $netral = 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700';
    $langkah = 'border-violet-300 bg-violet-50 text-violet-700 hover:bg-violet-100 dark:border-violet-500/40 dark:bg-violet-500/10 dark:text-violet-300 dark:hover:bg-violet-500/20';
    $utama  = 'border-transparent bg-emerald-600 text-white hover:bg-emerald-700';
    $batal  = 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20';

    $aksen = $terbit ? 'border-l-emerald-500' : ($aktif ? 'border-l-amber-500' : 'border-l-slate-300 dark:border-l-slate-600');

    $badge = $terbit
        ? ['Diterbitkan', 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300']
        : ($aktif
            ? ['Diproses', 'bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300']
            : ['Belum tersedia', 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400']);

    // Satu baris keterangan singkat di bawah judul.
    $waktuTerbit = $terbit ? $p->{$c['waktu']}?->timezone($zona)->format('d/m/Y H:i') : null;
    $info = collect([
        $waktuTerbit ? 'Terbit ' . $waktuTerbit : null,
        $adaPdf ? 'PDF tersimpan' : 'PDF belum diunggah',
    ])->filter()->implode(' · ');

    $urlStatus = $aktif ? route($c['rute'] . '.status', $p->id) : null;

    // Peringatan data belum lengkap (hanya surat balasan; berguna untuk data lama).
    $peringatan = collect();
    if ($jenis === 'balasan' && $aktif) {
        $dinas = $p->dinas;
        $peringatan = collect([
            'kop dinas: alamat' => $dinas?->alamat, 'kop dinas: telepon' => $dinas?->telepon,
            'kop dinas: website' => $dinas?->website, 'kop dinas: email' => $dinas?->email,
            'nomor surat pengantar' => $p->nomor_surat_pengantar, 'tanggal surat pengantar' => $p->tanggal_surat_pengantar,
            'pengirim surat' => $p->jabatan_penerima, 'kota kampus / sekolah' => $p->kota_tujuan,
        ])->filter(fn ($v) => blank($v))->keys();
    }
@endphp

@if ($aktif)
    <div class="border-l-4 {{ $aksen }} pl-4 py-4">
        {{-- Mobile: teks di kiri, semua tombol rata kanan di bawahnya. Desktop: satu baris. --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4">

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    <p class="text-base font-semibold text-slate-800 dark:text-slate-100">{{ $c['judul'] }}</p>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
                </div>
                <p class="mt-1 text-sm {{ $adaPdf ? 'text-slate-500 dark:text-slate-400' : 'text-amber-700 dark:text-amber-300' }}">{{ $info }}</p>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2">
                <a href="{{ route($c['rute'] . '.draf', $p->id) }}" title="Unduh draf DOCX"
                   class="{{ $btn }} {{ $netral }}">Draf</a>

                {{-- Unggah langsung tersimpan begitu berkas dipilih; status tidak berubah. --}}
                <form action="{{ $urlStatus }}" method="POST" enctype="multipart/form-data" class="m-0">
                    @csrf
                    <input type="hidden" name="{{ $c['status'] }}" value="{{ $terbit ? 'diterbitkan' : 'diproses' }}">
                    <label class="{{ $btn }} {{ $adaPdf ? $netral : $langkah }} cursor-pointer" title="Pilih PDF resmi yang sudah ditandatangani">
                        {{ $adaPdf ? 'Ganti' : 'Unggah' }}
                        <input type="file" name="{{ $c['pdf'] }}" accept="application/pdf" class="sr-only"
                               onchange="this.closest('label').classList.add('opacity-60', 'pointer-events-none'); this.form.submit()">
                    </label>
                </form>

                @if ($adaPdf)
                    <a href="{{ route($c['rute'] . '.show', $p->id) }}" target="_blank" rel="noopener"
                       class="{{ $btn }} {{ $netral }}">Lihat</a>
                @endif

                <span class="mx-1 hidden h-6 w-px bg-slate-200 dark:bg-slate-700 sm:block" aria-hidden="true"></span>

                @if ($terbit)
                    <form action="{{ $urlStatus }}" method="POST" class="m-0"
                          onsubmit="return confirm(@js($pesanTarik))">
                        @csrf
                        <input type="hidden" name="{{ $c['status'] }}" value="diproses">
                        <button type="submit" class="{{ $btn }} {{ $batal }}">Batalkan surat</button>
                    </form>
                @else
                    <form action="{{ $urlStatus }}" method="POST" class="m-0"
                          onsubmit="return confirm(@js($pesanTerbit))">
                        @csrf
                        <input type="hidden" name="{{ $c['status'] }}" value="diterbitkan">
                        <button type="submit" class="{{ $btn }} {{ $utama }}">Terbitkan</button>
                    </form>
                @endif
            </div>
        </div>

        @if ($peringatan->isNotEmpty())
            <p class="mt-2 text-sm text-amber-700 dark:text-amber-300">Data belum lengkap: {{ $peringatan->implode(', ') }}.</p>
        @endif

        @error($c['status'])<p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
        @error($c['pdf'])<p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>
@else
    <div class="border-l-4 {{ $aksen }} pl-4 py-4 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
            <p class="text-base font-semibold text-slate-500 dark:text-slate-400">{{ $c['judul'] }}</p>
            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
        </div>
        <p class="text-sm text-slate-500 dark:text-slate-400">Tersedia setelah pendaftaran diterima</p>
    </div>
@endif