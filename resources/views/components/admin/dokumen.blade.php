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

    // Desktop: lebar tombol berkas (sm:w-24) & tombol utama (sm:w-32) dikunci agar sejajar lurus antarbaris
    $btn        = 'inline-flex h-8 sm:h-9 w-full items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border px-2.5 sm:px-3 text-xs sm:text-sm font-bold shadow-sm transition-all duration-150 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-offset-1';
    $btnBerkas  = $btn . ' sm:w-24';
    $btnUtama   = $btn . ' sm:w-32';

    $netral   = 'border-slate-300 bg-slate-50 text-slate-700 hover:border-slate-400 hover:bg-slate-100 hover:text-slate-900 focus:ring-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-slate-500 dark:hover:bg-slate-700';
    $disabled = 'border-slate-200 bg-slate-50 text-slate-400 opacity-50 cursor-not-allowed shadow-none dark:border-slate-800 dark:bg-slate-900 dark:text-slate-600';
    $langkah  = 'border-blue-600 bg-blue-600 text-white hover:bg-blue-700 hover:border-blue-700 focus:ring-blue-400 dark:border-cyan-600 dark:bg-cyan-600 dark:hover:bg-cyan-500';
    $utama    = 'border-emerald-700 bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-400';
    $batal    = 'border-rose-600 bg-rose-600 text-white hover:bg-rose-700 focus:ring-rose-400';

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
    <div class="border-l-4 {{ $aksen }} pl-3.5 sm:pl-4 py-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4">

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    <p class="text-base font-semibold text-slate-800 dark:text-slate-100">{{ $c['judul'] }}</p>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
                </div>
                <p class="mt-1 text-sm {{ $adaPdf ? 'text-slate-500 dark:text-slate-400' : 'text-amber-700 dark:text-amber-300' }}">{{ $info }}</p>
            </div>

            {{-- Slot tombol terkunci agar sejajar vertikal antarbaris --}}
            <div class="grid grid-cols-2 gap-2 sm:flex sm:shrink-0 sm:items-center">
                {{-- Slot 1: Unduh Draf --}}
                <a href="{{ route($c['rute'] . '.draf', $p->id) }}" title="Unduh draf DOCX"
                   class="{{ $btnBerkas }} {{ $netral }}">
                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Draf</span>
                </a>

                {{-- Slot 2: Unggah / Ganti PDF --}}
                <form action="{{ $urlStatus }}" method="POST" enctype="multipart/form-data" class="m-0">
                    @csrf
                    <input type="hidden" name="{{ $c['status'] }}" value="{{ $terbit ? 'diterbitkan' : 'diproses' }}">
                    <label class="{{ $btnBerkas }} {{ $adaPdf ? $netral : $langkah }} cursor-pointer select-none" title="Pilih PDF resmi yang sudah ditandatangani">
                        <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0 {{ $adaPdf ? 'text-slate-500 dark:text-slate-400' : 'text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <span>{{ $adaPdf ? 'Ganti' : 'Unggah' }}</span>
                        <input type="file" name="{{ $c['pdf'] }}" accept="application/pdf" class="sr-only"
                               onchange="this.closest('label').classList.add('opacity-60', 'pointer-events-none'); this.form.submit()">
                    </label>
                </form>

                {{-- Slot 3: Lihat PDF (tetap tampil disabled saat PDF belum ada agar posisi tombol lain tidak bergeser) --}}
                @if ($adaPdf)
                    <a href="{{ route($c['rute'] . '.show', $p->id) }}" target="_blank" rel="noopener"
                       class="{{ $btnBerkas }} {{ $netral }}">
                        <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>Lihat</span>
                    </a>
                @else
                    <span title="Unggah PDF terlebih dahulu untuk melihat"
                          class="{{ $btnBerkas }} {{ $disabled }} select-none">
                        <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>Lihat</span>
                    </span>
                @endif

                <span class="mx-1 hidden h-6 w-px bg-slate-200 dark:bg-slate-700 sm:block" aria-hidden="true"></span>

                {{-- Slot 4: Tombol Utama Terbitkan / Batalkan --}}
                @if ($terbit)
                    <form action="{{ $urlStatus }}" method="POST" class="m-0"
                          onsubmit="return confirm(@js($pesanTarik))">
                        @csrf
                        <input type="hidden" name="{{ $c['status'] }}" value="diproses">
                        <button type="submit" class="{{ $btnUtama }} {{ $batal }}">
                            <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Batalkan</span>
                        </button>
                    </form>
                @else
                    <form action="{{ $urlStatus }}" method="POST" class="m-0"
                          onsubmit="return confirm(@js($pesanTerbit))">
                        @csrf
                        <input type="hidden" name="{{ $c['status'] }}" value="diterbitkan">
                        <button type="submit" class="{{ $btnUtama }} {{ $utama }}">
                            <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Terbitkan</span>
                        </button>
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
    <div class="border-l-4 {{ $aksen }} pl-3.5 sm:pl-4 py-4 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
            <p class="text-base font-semibold text-slate-500 dark:text-slate-400">{{ $c['judul'] }}</p>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
        </div>
        <p class="text-sm text-slate-500 dark:text-slate-400">Tersedia setelah pendaftaran diterima</p>
    </div>
@endif