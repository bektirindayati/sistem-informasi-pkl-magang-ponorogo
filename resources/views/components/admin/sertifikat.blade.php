{{-- resources/views/components/admin/sertifikat.blade.php --}}
{{-- <x-admin.sertifikat :pendaftaran="$p" /> : sertifikat per peserta (ketua + anggota), satu PDF untuk tiap orang --}}
@props(['pendaftaran'])

@php
    $p        = $pendaftaran;
    $aktif    = in_array($p->status, ['diterima', 'selesai'], true);
    $terbit   = $p->sertifikatTerbit();
    $kelompok = $p->tipe === 'kelompok';
    $zona     = config('surat.zona_waktu', config('app.timezone'));

    $peserta = $p->pesertaSertifikat();
    $total   = $peserta->count();
    $punya   = $peserta->filter(fn ($x) => $x['file'])->count();

    // Pesan konfirmasi
    $pesanTerbit = 'Apakah Anda yakin untuk menerbitkan sertifikat?'
        . ($punya < $total ? "\n\nBaru {$punya} dari {$total} peserta yang memiliki PDF sertifikat." : '');
    $pesanTarik = 'Apakah Anda ingin menarik sertifikat yang sudah diterbitkan?';

    // Gaya tombol disamakan persis dengan x-admin.dokumen (taktil, berikon, rapi di mobile & desktop).
    $btn     = 'inline-flex h-8 sm:h-9 w-full sm:w-auto items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border px-2.5 sm:px-3.5 text-xs sm:text-sm font-bold shadow-sm transition-all duration-150 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-offset-1';
    $kecil   = 'inline-flex h-8 w-full sm:w-auto items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border px-2.5 sm:px-3 text-xs font-bold shadow-sm transition-all duration-150 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-offset-1';
    $netral  = 'border-slate-300 bg-slate-50 text-slate-700 hover:border-slate-400 hover:bg-slate-100 hover:text-slate-900 focus:ring-slate-300 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-slate-500 dark:hover:bg-slate-700';
    $langkah = 'border-blue-600 bg-blue-600 text-white hover:bg-blue-700 hover:border-blue-700 focus:ring-blue-400 dark:border-cyan-600 dark:bg-cyan-600 dark:hover:bg-cyan-500';
    $utama   = 'border-emerald-700 bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-400';
    $batal   = 'border-rose-600 bg-rose-600 text-white hover:bg-rose-700 focus:ring-rose-400';
    $hapus   = 'border-rose-200 bg-rose-50 text-rose-700 hover:border-rose-300 hover:bg-rose-100 focus:ring-rose-300 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20';

    $aksen = $terbit ? 'border-l-emerald-500' : ($aktif ? 'border-l-amber-500' : 'border-l-slate-300 dark:border-l-slate-600');
    $badge = $terbit
        ? ['Diterbitkan', 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300']
        : ($aktif
            ? ['Diproses', 'bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300']
            : ['Belum tersedia', 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400']);

    $waktuTerbit = $terbit ? $p->sertifikat_terbit_at?->timezone($zona)->format('d/m/Y H:i') : null;
    $info = collect([
        $waktuTerbit ? 'Terbit ' . $waktuTerbit : null,
        "{$punya} dari {$total} PDF terunggah",
    ])->filter()->implode(' · ');

    $urlStatus = route('admin.sertifikat.status', $p->id);
@endphp

@if ($aktif)
    <div class="border-l-4 {{ $aksen }} pl-3.5 sm:pl-4 py-4 space-y-3">

        {{-- Judul + aksi umum (Mobile: grid 2 kolom sejajar kiri-kanan; Desktop: sejajar kanan) --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    <p class="text-base font-semibold text-slate-800 dark:text-slate-100">Sertifikat Magang</p>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
                </div>
                <p class="mt-1 text-sm {{ $punya === $total ? 'text-slate-500 dark:text-slate-400' : 'text-amber-700 dark:text-amber-300' }}">{{ $info }}</p>
            </div>

            <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:justify-end">
                <a href="{{ route('admin.sertifikat.draf', $p->id) }}"
                   title="{{ $kelompok ? 'Unduh draf ZIP (satu DOCX per orang)' : 'Unduh draf DOCX' }}"
                   class="{{ $btn }} {{ $netral }}">
                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Draf{{ $kelompok ? ' (ZIP)' : '' }}</span>
                </a>

                <span class="mx-1 hidden h-6 w-px bg-slate-200 dark:bg-slate-700 sm:block" aria-hidden="true"></span>

                @if ($terbit)
                    <form action="{{ $urlStatus }}" method="POST" class="m-0"
                          onsubmit="return confirm(@js($pesanTarik))">
                        @csrf
                        <input type="hidden" name="status_sertifikat" value="diproses">
                        <button type="submit" class="{{ $btn }} {{ $batal }}">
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
                        <input type="hidden" name="status_sertifikat" value="diterbitkan">
                        <button type="submit" class="{{ $btn }} {{ $utama }}">
                            <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Terbitkan</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Daftar bernomor: satu kotak per peserta, PDF menempel ke nama pemiliknya --}}
        <div class="space-y-2.5">
            @foreach ($peserta as $x)
                <form action="{{ $urlStatus }}" method="POST" enctype="multipart/form-data"
                      class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white px-3.5 py-3 dark:border-slate-700 dark:bg-slate-900/50 sm:flex-row sm:items-center sm:justify-between sm:px-4">
                    @csrf
                    {{-- Status dikirim apa adanya; unggah/hapus tidak mengubah status terbit. --}}
                    <input type="hidden" name="status_sertifikat" value="{{ $terbit ? 'diterbitkan' : 'diproses' }}">

                    <div class="flex min-w-0 flex-1 items-start gap-3 sm:items-center">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            {{ $loop->iteration }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                {{ $x['nama'] }}
                                @if ($x['peran'])<span class="ml-1 text-xs font-medium text-slate-500 dark:text-slate-400">· {{ $x['peran'] }}</span>@endif
                            </p>
                            <p class="mt-0.5 truncate text-xs">
                                @if ($x['file'])
                                    <span class="text-emerald-700 dark:text-emerald-300" title="{{ $x['file']->nama }}">Tersimpan: {{ $x['file']->nama }}</span>
                                @else
                                    <span class="text-amber-700 dark:text-amber-300">Belum diunggah</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    {{-- Mobile: Grid 3 kolom (jika sudah ada file) atau tombol penuh (jika belum). Desktop: Flex sejajar kanan --}}
                    <div class="{{ $x['file'] ? 'grid grid-cols-3 gap-1.5' : 'grid grid-cols-1' }} sm:flex sm:shrink-0 sm:items-center sm:gap-2">
                        <label class="{{ $kecil }} {{ $x['file'] ? $netral : $langkah }} cursor-pointer select-none" title="Pilih PDF sertifikat yang sudah ditandatangani">
                            <svg class="h-3.5 w-3.5 shrink-0 {{ $x['file'] ? 'text-slate-500 dark:text-slate-400' : 'text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span>{{ $x['file'] ? 'Ganti' : 'Unggah' }}</span>
                            <input type="file" name="sertifikat[{{ $x['kunci'] }}]" accept="application/pdf" class="sr-only"
                                   onchange="this.closest('label').classList.add('opacity-60', 'pointer-events-none'); this.form.submit()">
                        </label>

                        @if ($x['file'])
                            <a href="{{ route('admin.sertifikat.show', ['id' => $p->id, 'berkas' => $x['file']->id]) }}" target="_blank" rel="noopener"
                               class="{{ $kecil }} {{ $netral }}">
                                <svg class="h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <span>Lihat</span>
                            </a>

                            <button type="submit" name="hapus[]" value="{{ $x['kunci'] }}"
                                    onclick="return confirm(@js('Hapus PDF sertifikat ' . $x['nama'] . '?'))"
                                    class="{{ $kecil }} {{ $hapus }}">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <span>Hapus</span>
                            </button>
                        @endif
                    </div>
                </form>
            @endforeach
        </div>

        @if ($kelompok)
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Draf ZIP berisi {{ $total }} file DOCX (satu per orang). Tanda tangani, ekspor ke PDF, lalu unggah di baris nama yang sesuai.
            </p>
        @endif

        @error('status_sertifikat')<p class="text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
        @if ($errors->first('sertifikat') || $errors->first('sertifikat.*'))
            <p class="text-sm font-medium text-rose-600">{{ $errors->first('sertifikat') ?: $errors->first('sertifikat.*') }}</p>
        @endif
    </div>
@else
    <div class="border-l-4 {{ $aksen }} pl-3.5 sm:pl-4 py-4 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
            <p class="text-base font-semibold text-slate-500 dark:text-slate-400">Sertifikat Magang</p>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
        </div>
        <p class="text-sm text-slate-500 dark:text-slate-400">Tersedia setelah pendaftaran diterima</p>
    </div>
@endif