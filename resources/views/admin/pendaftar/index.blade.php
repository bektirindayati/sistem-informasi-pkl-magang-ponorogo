@extends('admin.layout.app')

@section('page-title', 'Data Pendaftar')

@section('content')

    @php
        $tgl = fn ($d) => $d ? \Carbon\Carbon::parse($d)->translatedFormat('d M Y') : null;

        $seksi = $filter ? [[
            'kunci' => 'filter',
            'title' => $filter['judul'], 'description' => $filter['keterangan'],
            'data' => $daftarFilter, 'kosong' => 'Tidak ada pendaftar pada daftar ini.',
        ]] : [
            [
                'kunci' => 'aktif', 'title' => 'Aktif / Proses',
                'description' => 'Peserta yang sedang menjalani magang atau dalam tahap verifikasi.',
                'data' => $pemagangAktif ?? [], 'kosong' => 'Tidak ada pemagang aktif saat ini.',
            ],
            [
                'kunci' => 'selesai', 'title' => 'Selesai',
                'description' => 'Arsip peserta yang telah diterima dan masa magangnya sudah selesai.',
                'data' => $pemagangSelesai ?? [], 'kosong' => 'Belum ada riwayat pemagang selesai.',
            ],
            [
                'kunci' => 'ditolak', 'title' => 'Ditolak',
                'description' => 'Arsip peserta yang pengajuan magang atau PKL-nya ditolak.',
                'data' => $pemagangDitolak ?? [], 'kosong' => 'Belum ada pendaftar yang ditolak.',
            ],
        ];

        $total = collect($seksi)->sum(fn ($s) => count($s['data']));
    @endphp

    <section class="adm-card min-w-0 overflow-hidden">

               {{-- HEADER: judul + pencarian + pilihan tahun + unduh rekap --}}
        <div class="adm-card-head lg:items-center">
            <div>
                <h2 class="adm-title">Data Pendaftar</h2>
                <p class="adm-desc">
                    <span id="hitungTampil" class="font-semibold text-slate-700 dark:text-slate-200">{{ $total }}</span>
                    dari {{ $total }} pengajuan
                    @if ($tahun)
                        <span class="mx-1 text-slate-300 dark:text-slate-600" aria-hidden="true">•</span>
                        mulai magang tahun {{ $tahun }}
                    @endif
                </p>
            </div>

            <div class="flex w-full flex-col gap-3 sm:flex-row sm:items-center lg:w-auto">

                {{-- Pencarian --}}
                <div class="relative w-full sm:flex-1 lg:w-[340px] lg:flex-none">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/>
                    </svg>
                    <input type="search" id="cari" autocomplete="off"
                           placeholder="Cari nama atau NIM, termasuk anggota kelompok..."
                           class="adm-input pl-9">
                </div>

                @unless ($filter)
                    {{-- Pilihan tahun: memuat ulang halaman dengan ?tahun=... --}}
                    <form method="GET" action="{{ route('admin.pendaftar.index') }}" class="relative w-full sm:w-44">
                        <label for="tahun" class="sr-only">Tahun mulai magang</label>
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
                        </svg>
                        <select id="tahun" name="tahun" onchange="this.form.submit()"
                                class="adm-input cursor-pointer appearance-none pl-9 pr-9">
                            <option value="">Semua tahun</option>
                            @foreach ($daftarTahun as $th)
                                <option value="{{ $th }}" @selected($th === $tahun)>{{ $th }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                        </svg>
                    </form>

                                        {{-- Unduh rekap: Excel (utama) + CSV, mengikuti tahun yang sedang dipilih --}}
                    <div class="flex w-full shrink-0 sm:w-auto" role="group" aria-label="Unduh rekap">
                        <a href="{{ route('admin.pendaftar.rekap', array_filter(['tahun' => $tahun, 'format' => 'xlsx'])) }}"
                           title="{{ $tahun ? 'Unduh rekap Excel tahun ' . $tahun : 'Unduh rekap Excel semua tahun' }}"
                           class="inline-flex h-10 flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-l-xl bg-cyan-600 px-4
                                  text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-700
                                  focus:outline-none focus-visible:z-10 focus-visible:ring-2 focus-visible:ring-cyan-500 focus-visible:ring-offset-2
                                  dark:bg-cyan-500 dark:text-slate-950 dark:hover:bg-cyan-400 dark:focus-visible:ring-offset-slate-900 sm:flex-none">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0 4-4m-4 4-4-4M5 20h14"/>
                            </svg>
                            Unduh Excel
                        </a>
                        <a href="{{ route('admin.pendaftar.rekap', array_filter(['tahun' => $tahun, 'format' => 'csv'])) }}"
                           title="{{ $tahun ? 'Unduh rekap CSV tahun ' . $tahun : 'Unduh rekap CSV semua tahun' }}"
                           class="inline-flex h-10 items-center justify-center whitespace-nowrap rounded-r-xl border border-l-0 border-slate-300 bg-white px-3.5
                                  text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50
                                  focus:outline-none focus-visible:z-10 focus-visible:ring-2 focus-visible:ring-cyan-500 focus-visible:ring-offset-2
                                  dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus-visible:ring-offset-slate-900">
                            CSV
                        </a>
                    </div>
                @endunless
            </div>
        </div>

        {{-- TAB --}}
        <div class="flex gap-6 overflow-x-auto border-b border-slate-200 px-5 md:px-6 dark:border-slate-800" role="tablist">
            @foreach ($seksi as $s)
                <button type="button" role="tab" data-tab="{{ $s['kunci'] }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        class="-mb-px flex items-center gap-2 whitespace-nowrap border-b-2 border-transparent py-3 text-sm font-semibold
                               text-slate-500 transition hover:text-slate-800 dark:text-slate-400 dark:hover:text-white
                               aria-selected:border-cyan-600 aria-selected:text-cyan-700
                               dark:aria-selected:border-cyan-400 dark:aria-selected:text-cyan-300">
                    {{ $s['title'] }}
                    <span data-hitung class="adm-badge adm-badge-slate !py-0.5">{{ count($s['data']) }}</span>
                </button>
            @endforeach
        </div>

        {{-- PANEL TIAP TAB --}}
        @foreach ($seksi as $s)
            <div data-seksi="{{ $s['kunci'] }}" role="tabpanel" class="{{ $loop->first ? '' : 'hidden' }}">
                <p class="adm-muted px-5 py-3 md:px-6">{{ $s['description'] }}</p>

                <div class="overflow-x-auto">
                    <table class="adm-table min-w-[720px]">
                        <thead>
                            <tr>
                                <th>Nama Pendaftar</th>
                                <th>Asal Instansi / Sekolah</th>
                                <th>Periode Magang</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($s['data'] as $item)
                                @php
                                    $cari = \Illuminate\Support\Str::lower(
                                        collect([$item->nama_lengkap, $item->nim_nisn, $item->instansi])
                                            ->merge($item->anggotas->flatMap(fn ($a) => [$a->nama_lengkap, $a->nim_nisn]))
                                            ->filter()->implode(' ')
                                    );
                                    $mulai = $tgl($item->tanggal_mulai);
                                    $akhir = $tgl($item->tanggal_selesai);
                                @endphp

                                <tr data-cari="{{ $cari }}">
                                    <td>
                                        <p class="adm-strong">{{ $item->nama_lengkap ?? '-' }}</p>
                                        @if ($item->nim_nisn)
                                            <p class="adm-sub">{{ $item->nim_nisn }}</p>
                                        @endif
                                        @if ($item->tipe === 'kelompok')
                                            <div class="mt-1"><x-admin.badge-kelompok :pendaftaran="$item" /></div>
                                        @endif
                                    </td>

                                    <td>{{ $item->instansi ?? '-' }}</td>

                                    <td class="whitespace-nowrap">
                                        {{ ($mulai || $akhir) ? ($mulai ?? '-') . ' – ' . ($akhir ?? '-') : '-' }}
                                    </td>

                                    <td><x-admin.badge-status :status="$item->status" /></td>

                                    <td>
                                        <div class="flex justify-end">
                                            <a href="{{ route('admin.pendaftar.show', $item->id) }}" class="adm-btn adm-btn-sm adm-btn-netral">Detail</a>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Anggota kelompok: tersembunyi, baru tampil saat pencarian cocok --}}
                                @if ($item->tipe === 'kelompok' && $item->anggotas->isNotEmpty())
                                    <tr data-anggota class="hidden">
                                        <td colspan="5" class="!pt-0">
                                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 dark:border-slate-800 dark:bg-slate-950/40">
                                                <p class="adm-label">Anggota kelompok ({{ $item->anggotas->count() }})</p>

                                                <ul class="mt-2 divide-y divide-slate-200/70 dark:divide-slate-800">
                                                    @foreach ($item->anggotas as $a)
                                                        <li data-nama-anggota="{{ \Illuminate\Support\Str::lower($a->nama_lengkap . ' ' . $a->nim_nisn) }}"
                                                            class="-mx-2 grid grid-cols-1 gap-x-4 gap-y-0.5 rounded-lg px-2 py-2 text-xs
                                                                   text-slate-500 dark:text-slate-400 sm:grid-cols-4">
                                                            <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $a->nama_lengkap }}</span>
                                                            <span>{{ $a->nim_nisn ?: '-' }}</span>
                                                            <span>{{ $a->jurusan ?: '-' }}</span>
                                                            <span>{{ $a->instansi ?: '-' }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach

                            @if (count($s['data']) === 0)
                                <tr data-kosong>
                                    <td colspan="5" class="adm-kosong">{{ $s['kosong'] }}</td>
                                </tr>
                            @endif

                            <tr data-hasil-kosong class="hidden">
                                <td colspan="5" class="adm-kosong">Tidak ada hasil untuk pencarian ini di tab ini.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </section>

@endsection

@push('scripts')
<script>
    (() => {
        const input  = document.getElementById('cari');
        const tampil = document.getElementById('hitungTampil');
        const tabs   = [...document.querySelectorAll('[data-tab]')];
        const seksi  = [...document.querySelectorAll('[data-seksi]')];

        const pilihTab = kunci => {
            tabs.forEach(t => t.setAttribute('aria-selected', t.dataset.tab === kunci ? 'true' : 'false'));
            seksi.forEach(s => s.classList.toggle('hidden', s.dataset.seksi !== kunci));
        };

        const saring = () => {
            const kata = input.value.toLowerCase().split(/\s+/).filter(Boolean);
            let total = 0;

            seksi.forEach(s => {
                let cocok = 0;

                s.querySelectorAll('tr[data-cari]').forEach(tr => {
                    const ok = kata.every(k => tr.dataset.cari.includes(k));
                    tr.classList.toggle('hidden', !ok);
                    if (ok) cocok++;

                    // Anggota kelompok: tampil hanya saat sedang mencari dan baris ini cocok.
                    const anggota = tr.nextElementSibling?.matches('[data-anggota]') ? tr.nextElementSibling : null;
                    if (!anggota) return;

                    anggota.classList.toggle('hidden', !(ok && kata.length));
                    anggota.querySelectorAll('[data-nama-anggota]').forEach(li => {
                        const sorot = kata.length > 0 && kata.some(k => li.dataset.namaAnggota.includes(k));
                        li.classList.toggle('bg-cyan-50', sorot);
                        li.classList.toggle('dark:bg-cyan-500/10', sorot);
                    });
                });

                tabs.find(t => t.dataset.tab === s.dataset.seksi).querySelector('[data-hitung]').textContent = cocok;
                s.querySelector('[data-kosong]')?.classList.toggle('hidden', kata.length > 0);
                s.querySelector('[data-hasil-kosong]').classList.toggle('hidden', kata.length === 0 || cocok > 0);
                total += cocok;
            });

            tampil.textContent = total;
        };

        tabs.forEach(t => t.addEventListener('click', () => pilihTab(t.dataset.tab)));
        input.addEventListener('input', saring);
        saring();   // juga menangani isian yang dipulihkan browser
    })();
</script>
@endpush