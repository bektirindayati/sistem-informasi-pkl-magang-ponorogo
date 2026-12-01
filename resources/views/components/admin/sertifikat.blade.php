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

    // Gaya tombol disamakan dengan x-admin.dokumen.
    $btn    = 'inline-flex h-9 items-center justify-center whitespace-nowrap rounded-lg border px-3.5 text-sm font-semibold transition';
    $kecil  = 'inline-flex h-8 items-center justify-center whitespace-nowrap rounded-md border px-3 text-xs font-semibold transition';
    $netral = 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700';
    $langkah = 'border-violet-300 bg-violet-50 text-violet-700 hover:bg-violet-100 dark:border-violet-500/40 dark:bg-violet-500/10 dark:text-violet-300 dark:hover:bg-violet-500/20';
    $utama  = 'border-transparent bg-emerald-600 text-white hover:bg-emerald-700';
    $batal  = 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20';
    $hapus  = 'border-transparent bg-transparent text-slate-500 hover:bg-rose-50 hover:text-rose-700 dark:text-slate-400 dark:hover:bg-rose-500/10 dark:hover:text-rose-300';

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
    <div class="border-l-4 {{ $aksen }} pl-4 py-4 space-y-3">

        {{-- Judul + aksi umum (Mobile: teks kiri, tombol rata kanan di bawahnya) --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    <p class="text-base font-semibold text-slate-800 dark:text-slate-100">Sertifikat Magang</p>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
                </div>
                <p class="mt-1 text-sm {{ $punya === $total ? 'text-slate-500 dark:text-slate-400' : 'text-amber-700 dark:text-amber-300' }}">{{ $info }}</p>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2">
                <a href="{{ route('admin.sertifikat.draf', $p->id) }}"
                   title="{{ $kelompok ? 'Unduh draf ZIP (satu DOCX per orang)' : 'Unduh draf DOCX' }}"
                   class="{{ $btn }} {{ $netral }}">Draf{{ $kelompok ? ' (ZIP)' : '' }}</a>

                <span class="mx-1 hidden h-6 w-px bg-slate-200 dark:bg-slate-700 sm:block" aria-hidden="true"></span>

                @if ($terbit)
                    <form action="{{ $urlStatus }}" method="POST" class="m-0"
                          onsubmit="return confirm(@js($pesanTarik))">
                        @csrf
                        <input type="hidden" name="status_sertifikat" value="diproses">
                        <button type="submit" class="{{ $btn }} {{ $batal }}">Batalkan sertifikat</button>
                    </form>
                @else
                    <form action="{{ $urlStatus }}" method="POST" class="m-0"
                          onsubmit="return confirm(@js($pesanTerbit))">
                        @csrf
                        <input type="hidden" name="status_sertifikat" value="diterbitkan">
                        <button type="submit" class="{{ $btn }} {{ $utama }}">Terbitkan</button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Daftar bernomor: satu kotak per peserta, PDF menempel ke nama pemiliknya --}}
        <div class="space-y-2">
            @foreach ($peserta as $x)
                <form action="{{ $urlStatus }}" method="POST" enctype="multipart/form-data"
                      class="flex flex-wrap items-center gap-x-3 gap-y-2 rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-3">
                    @csrf
                    {{-- Status dikirim apa adanya; unggah/hapus tidak mengubah status terbit. --}}
                    <input type="hidden" name="status_sertifikat" value="{{ $terbit ? 'diterbitkan' : 'diproses' }}">

                    <span class="w-5 text-sm text-slate-400">{{ $loop->iteration }}</span>

                    <div class="min-w-0 flex-1 basis-40">
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                            {{ $x['nama'] }}
                            @if ($x['peran'])<span class="ml-1 text-xs font-medium text-slate-500 dark:text-slate-400">{{ $x['peran'] }}</span>@endif
                        </p>
                        <p class="mt-0.5 truncate text-xs">
                            @if ($x['file'])
                                <span class="text-emerald-700 dark:text-emerald-300" title="{{ $x['file']->nama }}">Tersimpan: {{ $x['file']->nama }}</span>
                            @else
                                <span class="text-amber-700 dark:text-amber-300">Belum diunggah</span>
                            @endif
                        </p>
                    </div>

                    {{-- ml-auto: bila turun ke baris baru di mobile, tombol tetap menempel di kanan --}}
                    <div class="ml-auto flex items-center gap-2">
                        <label class="{{ $kecil }} {{ $x['file'] ? $netral : $langkah }} cursor-pointer" title="Pilih PDF sertifikat yang sudah ditandatangani">
                            {{ $x['file'] ? 'Ganti' : 'Unggah' }}
                            <input type="file" name="sertifikat[{{ $x['kunci'] }}]" accept="application/pdf" class="sr-only"
                                   onchange="this.closest('label').classList.add('opacity-60', 'pointer-events-none'); this.form.submit()">
                        </label>

                        @if ($x['file'])
                            <a href="{{ route('admin.sertifikat.show', ['id' => $p->id, 'berkas' => $x['file']->id]) }}" target="_blank" rel="noopener"
                               class="{{ $kecil }} {{ $netral }}">Lihat</a>

                            <button type="submit" name="hapus[]" value="{{ $x['kunci'] }}"
                                    onclick="return confirm(@js('Hapus PDF sertifikat ' . $x['nama'] . '?'))"
                                    class="{{ $kecil }} {{ $hapus }}">Hapus</button>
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
    <div class="border-l-4 {{ $aksen }} pl-4 py-4 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
            <p class="text-base font-semibold text-slate-500 dark:text-slate-400">Sertifikat Magang</p>
            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
        </div>
        <p class="text-sm text-slate-500 dark:text-slate-400">Tersedia setelah pendaftaran diterima</p>
    </div>
@endif