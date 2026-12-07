{{-- <x-user.dokumen jenis="balasan|selesai|sertifikat" :pendaftaran="$pendaftaran" /> --}}
@props(['pendaftaran', 'jenis'])

@php
    $p = $pendaftaran;

    $c = [
        'balasan'    => ['judul' => 'Surat balasan', 'status' => $p->statusSurat(), 'rute' => 'user.pendaftaran.surat'],
        'selesai'    => ['judul' => 'Surat selesai magang', 'status' => $p->statusSuratSelesai(), 'rute' => 'user.pendaftaran.surat-selesai'],
        'sertifikat' => ['judul' => 'Sertifikat', 'status' => $p->statusSertifikat(), 'rute' => 'user.pendaftaran.sertifikat'],
    ][$jenis];

    $perOrang = $jenis === 'sertifikat';
@endphp

@if ($c['status'] === 'diterbitkan')
    <div class="p-4 sm:px-5">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0 flex-1">
                <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $c['judul'] }} telah diterbitkan</p>
                @if ($perOrang && $p->tipe === 'kelompok')
                    <p class="mt-0.5 max-w-lg text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                        Setiap anggota memiliki sertifikat sendiri. Unduh, lalu bagikan kepada masing-masing anggota.
                    </p>
                @endif
            </div>

            @if (! $perOrang)
                <div class="flex shrink-0 items-center gap-2">
                    <x-button :href="route($c['rute'], ['pendaftaran' => $p->id, 'unduh' => 1])" variant="success" size="sm">Unduh</x-button>
                    <x-button :href="route($c['rute'], $p->id)" variant="secondary" size="sm" target="_blank">Lihat</x-button>
                </div>
            @elseif ($p->sertifikatFiles->count() > 1)
                <x-button :href="route($c['rute'], ['pendaftaran' => $p->id, 'unduh' => 1])" variant="secondary" size="sm" class="shrink-0" data-skm-unduh>
                    Unduh Semua (ZIP)
                </x-button>
            @endif
        </div>

        @if ($perOrang)
            <ul class="mt-3 divide-y divide-slate-100 border-t border-slate-100 dark:divide-slate-800 dark:border-slate-800">
                @foreach ($p->pesertaSertifikat() as $x)
                    <li class="flex flex-wrap items-center justify-between gap-x-3 gap-y-2 py-3 first:pt-3 last:pb-0">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    {{ $x['nama'] }}
                                </span>
                                @if ($x['peran'])
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        {{ $x['peran'] }}
                                    </span>
                                @endif
                            </div>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                {{ $x['nim'] }}@if ($x['jurusan']) · {{ $x['jurusan'] }}@endif
                            </p>
                        </div>

                        @if ($x['file'])
                            <div class="flex shrink-0 items-center gap-2">
                                <x-button :href="route($c['rute'], ['pendaftaran' => $p->id, 'berkas' => $x['file']->id, 'unduh' => 1])" variant="success" size="sm" data-skm-unduh>Unduh</x-button>
                                <x-button :href="route($c['rute'], ['pendaftaran' => $p->id, 'berkas' => $x['file']->id])" variant="secondary" size="sm" target="_blank">Lihat</x-button>
                            </div>
                        @else
                            <span class="text-xs font-medium text-amber-700 dark:text-amber-300">Belum tersedia</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

@elseif ($c['status'] === 'diproses')
    <div class="bg-amber-50/50 p-4 sm:px-5 dark:bg-amber-500/5">
        <p class="text-sm font-bold text-amber-800 dark:text-amber-300">{{ $c['judul'] }} sedang diproses</p>
        <p class="mt-0.5 text-xs leading-relaxed text-amber-800/90 dark:text-amber-200/90">
            Dinas sedang menyiapkan dan menandatangani dokumen ini. Tombol unduh muncul di sini setelah diterbitkan.
        </p>
    </div>

@elseif ($jenis === 'sertifikat' && $p->status === 'diterima')
    <div class="bg-slate-50/60 p-4 sm:px-5 dark:bg-slate-800/30">
        <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-300">
            Sertifikat dan surat selesai magang tersedia setelah masa magang selesai
            @if ($p->tanggal_selesai)({{ \Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d M Y') }})@endif.
        </p>
    </div>
@endif