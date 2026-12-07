@extends('admin.layout.app')

@section('page-title', 'Pengaturan Surat & SKM')

@section('content')

    @php
        $dinasId = $superAdmin ? null : $dinas?->id;
        $lingkup = $superAdmin ? 'Template Utama' : 'Template ' . ($dinas?->nama_dinas ?? 'Dinas');

        $dipilih = array_key_exists((string) request('jenis'), $slot) ? (string) request('jenis') : array_key_first($slot);

        // Status tiap jenis surat (untuk daftar di kiri).
        $ringkas = collect($slot)->map(function ($info, $jenis) use ($milik, $bawaan, $superAdmin) {
            $daftar  = $milik->get($jenis, collect());
            $draf    = $daftar->firstWhere('status', 'draf');
            $aktif   = $daftar->firstWhere('status', 'aktif');
            $warisan = $superAdmin ? null : $bawaan->get($jenis);

            [$label, $warna] = match (true) {
                (bool) $draf    => ['Menunggu Aktivasi', 'amber'],
                (bool) $aktif   => [$superAdmin ? 'Template Utama' : 'Template Dinas', 'emerald'],
                (bool) $warisan => ['Template Utama', 'blue'],
                default         => ['File Cadangan', 'slate'],
            };

            return compact('info', 'draf', 'aktif', 'warisan', 'label', 'warna');
        });

        // Jenis yang sedang dibuka.
        $s          = $ringkas[$dipilih];
        $draf       = $s['draf'];
        $aktif      = $s['aktif'];
        $warisan    = $s['warisan'];
        $tampil     = $draf ?? $aktif ?? $warisan;
        $galat      = $errors->getBag($dipilih);
        $bisaKelola = $tampil && (int) $tampil->dinas_id === (int) $dinasId;

        $keadaan = ! $tampil ? 'kosong'
            : ($tampil->pratinjau_status === 'siap' && $tampil->pratinjau ? 'siap'
            : ($tampil->pratinjau_status === 'gagal' ? 'gagal' : 'menunggu'));
        $macet = $keadaan === 'menunggu' && $tampil->updated_at->diffInSeconds(now(), true) > 90;

        $keterangan = $draf ? 'Template baru menunggu aktivasi'
            : ($aktif ? 'Template aktif' : ($warisan ? 'Memakai template bawaan' : 'Memakai file cadangan sistem'));

        $lencana = [
            'amber'   => 'adm-badge-amber',
            'emerald' => 'adm-badge-emerald',
            'blue'    => 'adm-badge-blue',
            'slate'   => 'adm-badge-slate',
        ];
    @endphp

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if (session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif
        <x-admin.tab-pengaturan />
{{-- PENGANTAR (Simpel & kompak) --}}
    <x-admin.kartu>
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <p class="adm-eyebrow">Pengaturan</p>
                <h2 class="adm-heading mt-0.5">{{ $lingkup }}</h2>
                <p class="adm-desc">
                    @if ($superAdmin)
                        Template bawaan dipakai oleh semua dinas yang belum membuat template sendiri.
                    @else
                        Draf surat memakai template dinas ini. Bila belum ada, dipakai template bawaan.
                    @endif
                </p>
            </div>

            <ol class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300">
                @foreach (['Unduh dan ubah di Word', 'Unggah dan lihat contoh', 'Aktifkan'] as $i => $langkah)
                    <li class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 py-1 pl-1.5 pr-3 dark:border-slate-700 dark:bg-slate-800/70">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-600 text-[11px] font-bold text-white dark:bg-cyan-600">
                            {{ $i + 1 }}
                        </span>
                        {{ $langkah }}
                    </li>
                @endforeach
            </ol>
        </div>
    </x-admin.kartu>


    <div class="grid items-start gap-5 lg:grid-cols-[17.5rem_minmax(0,1fr)]">

        {{-- DAFTAR JENIS SURAT --}}
        <nav class="flex gap-2.5 overflow-x-auto pb-1 lg:flex-col lg:overflow-visible lg:pb-0" aria-label="Jenis surat">
            @foreach ($ringkas as $jenis => $r)
                @php $dibuka = $jenis === $dipilih; @endphp

                <a href="{{ route('admin.template.index', ['jenis' => $jenis]) }}"
                   @if ($dibuka) aria-current="page" @endif
                   class="group relative min-w-[13.5rem] shrink-0 rounded-2xl border px-4 py-3.5 transition-all lg:min-w-0
                          {{ $dibuka
                              ? 'border-blue-300 bg-sky-100 shadow-sm dark:border-cyan-500/40 dark:bg-[#0b1a33]'
                              : 'border-slate-200 bg-white hover:border-blue-200 hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700 dark:hover:bg-slate-800/70' }}">

                    {{-- Garis indikator kiri saat aktif --}}
                    @if ($dibuka)
                        <span class="hidden lg:block absolute left-0 top-1/2 h-8 w-1 -translate-y-1/2 rounded-r-full bg-blue-600 dark:bg-cyan-400"></span>
                    @endif

                    <p class="text-sm font-bold {{ $dibuka ? 'text-blue-800 dark:text-cyan-300' : 'text-slate-800 group-hover:text-slate-900 dark:text-slate-100' }}">
                        {{ $r['info']['judul'] }}
                    </p>
                    <span class="adm-badge {{ $lencana[$r['warna']] }} mt-2">{{ $r['label'] }}</span>
                </a>
            @endforeach
        </nav>

        {{-- PANEL JENIS YANG DIBUKA --}}
        <x-admin.kartu :title="$s['info']['judul']" :description="$keterangan">
            <x-slot:actions>
                <span class="adm-badge {{ $lencana[$s['warna']] }}">{{ $s['label'] }}</span>
            </x-slot:actions>

            <div class="grid gap-6 xl:grid-cols-5">

                {{-- CONTOH HASIL --}}
                <div class="min-w-0 xl:col-span-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="adm-label !mb-0">Contoh hasil</p>
                        @if ($tampil)
                            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Pratinjau PDF</span>
                        @endif
                    </div>

                    <div class="mt-2.5 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-950/50">
                        @if ($keadaan === 'siap')
                            <iframe src="{{ route('admin.template.pratinjau', $tampil) }}#toolbar=0&navpanes=0"
                                    title="Contoh hasil {{ $s['info']['judul'] }}" class="h-[32rem] w-full bg-white"></iframe>

                        @elseif ($keadaan === 'menunggu')
                            <div data-menunggu class="flex min-h-[20rem] flex-col items-center justify-center gap-3 px-6 py-8 text-center">
                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-blue-200 bg-blue-50 text-blue-600 dark:border-slate-700 dark:bg-slate-800 dark:text-cyan-300">
                                    <svg class="h-6 w-6 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-20"/>
                                        <path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                </span>

                                <div>
                                    <p class="adm-strong">Contoh hasil sedang dibuat</p>
                                    <p class="adm-muted mx-auto mt-1 max-w-sm">Biasanya selesai dalam beberapa detik. Halaman diperbarui otomatis.</p>
                                </div>

                                @if ($macet)
                                    <div class="mt-2 max-w-md rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-left dark:border-amber-500/25 dark:bg-amber-500/10">
                                        <p class="text-sm font-bold text-amber-800 dark:text-amber-200">Belum selesai juga?</p>
                                        <p class="mt-0.5 text-sm text-amber-800 dark:text-amber-200">
                                            Proses antrean (<code class="font-mono text-xs">php artisan queue:work</code>) mungkin belum berjalan.
                                            Anda bisa membuat contohnya sekarang tanpa antrean.
                                        </p>

                                        @if ($bisaKelola)
                                            <form method="POST" action="{{ route('admin.template.pratinjau.sekarang', $tampil) }}" class="mt-3">
                                                @csrf
                                                <button type="submit" class="adm-btn adm-btn-aman">Buat Sekarang</button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </div>

                        @elseif ($keadaan === 'gagal')
                            <div class="flex min-h-[20rem] flex-col items-center justify-center gap-3 px-6 py-8 text-center">
                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-300">
                                    <x-ikon name="alert" class="h-6 w-6" />
                                </span>

                                <div>
                                    <p class="adm-strong">Contoh PDF tidak dapat dibuat</p>
                                    <p class="adm-muted mx-auto mt-1 max-w-md">
                                        {{ $tampil->pratinjau_pesan ?: 'Terjadi kesalahan saat mengubah dokumen menjadi PDF.' }}
                                    </p>
                                    <p class="adm-sub mx-auto mt-2 max-w-md">
                                        Pastikan LibreOffice terpasang dan <code class="font-mono">LIBREOFFICE_PATH</code> di .env benar.
                                        Anda tetap dapat mengunduh contoh dalam bentuk DOCX di bawah.
                                    </p>
                                </div>
                            </div>

                        @else
                            <div class="flex min-h-[20rem] flex-col items-center justify-center gap-3 px-6 py-8 text-center">
                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                    <x-ikon name="document" class="h-6 w-6" />
                                </span>

                                <div>
                                    <p class="adm-strong">Belum ada template di pengaturan</p>
                                    <p class="adm-muted mx-auto mt-1 max-w-sm">
                                        Draf saat ini memakai file cadangan sistem. Unggah template agar contoh hasilnya tampil di sini.
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($tampil)
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.template.contoh', $tampil) }}" class="adm-btn adm-btn-netral">Unduh Contoh (DOCX)</a>

                            @if ($bisaKelola)
                                <form method="POST" action="{{ route('admin.template.pratinjau.buat', $tampil) }}">
                                    @csrf
                                    <button type="submit" class="adm-btn adm-btn-netral">Perbarui Contoh</button>
                                </form>
                            @endif
                        </div>

                        <p class="adm-sub mt-2">
                            Contoh memakai data fiktif dan hasilnya mendekati. Hasil akhir tetap mengikuti tampilan di Microsoft Word.
                        </p>
                    @endif
                </div>

                {{-- TEMPLATE (KODE WORD) --}}
                <div class="min-w-0 space-y-4 xl:col-span-2">
                    <p class="adm-label !mb-0">Template (kode Word)</p>

                    {{-- Keadaan template --}}
                    @if ($draf)
                        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-500/25 dark:bg-amber-500/10">
                            <p class="text-sm font-bold text-amber-900 dark:text-amber-200">Menunggu aktivasi</p>
                            <p class="mt-1 break-words text-sm text-amber-800 dark:text-amber-200">
                                <strong>{{ $draf->nama_asli }}</strong> belum dipakai untuk draf surat. Periksa contoh hasilnya, lalu aktifkan.
                            </p>

                            <div class="mt-3.5 flex flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('admin.template.aktifkan', $draf) }}">
                                    @csrf
                                    <button type="submit" class="adm-btn adm-btn-aman">Aktifkan</button>
                                </form>
                                <a href="{{ route('admin.template.unduh', $draf) }}" class="adm-btn adm-btn-biru">Unduh</a>
                                <form method="POST" action="{{ route('admin.template.hapus', $draf) }}"
                                      onsubmit="return confirm('Hapus template yang belum aktif ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-bahaya">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if ($aktif)
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                            <p class="adm-strong text-sm">Template aktif</p>
                            <p class="adm-muted mt-1 break-words font-medium text-slate-700 dark:text-slate-200">{{ $aktif->nama_asli }}</p>
                            <p class="adm-sub mt-0.5">Aktif sejak {{ $aktif->diaktifkan_at?->translatedFormat('d M Y, H:i') }}</p>

                            <div class="mt-3.5 flex flex-wrap items-center gap-2">
                                <a href="{{ route('admin.template.unduh', $aktif) }}" class="adm-btn adm-btn-biru">Unduh Template</a>

                                <form method="POST" action="{{ route('admin.template.hapus', $aktif) }}"
                                      onsubmit="return confirm('{{ $superAdmin ? 'Hapus template bawaan? Draf akan memakai file cadangan sistem.' : 'Kembalikan ke template bawaan? Template dinas ini akan dihapus.' }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-bahaya">
                                        {{ $superAdmin ? 'Hapus Template' : 'Kembalikan ke Utama' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (! $draf && ! $aktif)
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-900/60">
                            <p class="adm-muted">
                                @if ($warisan)
                                    Dinas ini memakai template bawaan. Unduh sebagai dasar, ubah di Word, lalu unggah sebagai template dinas.
                                @else
                                    Belum ada template di pengaturan, jadi draf memakai file cadangan sistem. Unduh sebagai dasar, ubah, lalu unggah.
                                @endif
                            </p>

                            <div class="mt-3.5">
                                <a href="{{ $warisan ? route('admin.template.unduh', $warisan) : route('admin.template.sistem', $dipilih) }}"
                                   class="adm-btn adm-btn-biru">
                                    {{ $warisan ? 'Unduh Template Utama' : 'Unduh Template Sistem' }}
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Unggah (Selaras dengan tema biru-cyan SIMANTARA) --}}
                    <form method="POST" action="{{ route('admin.template.unggah', $dipilih) }}" enctype="multipart/form-data"
                          class="rounded-2xl border border-dashed border-blue-300 bg-sky-100 p-4 dark:border-slate-700 dark:bg-[#0b1a33]">
                        @csrf

                        <p class="adm-strong text-sm">
                            {{ $draf || $aktif ? 'Unggah template pengganti' : 'Unggah template baru' }}
                        </p>
                        <p class="adm-sub mt-1">
                            Format .docx, maksimal 5 MB. Kode <code class="font-mono">${...}</code> jangan diubah.
                            @if ($draf) Mengunggah lagi akan menggantikan draf yang menunggu aktivasi. @endif
                        </p>

                        <div class="mt-3.5 flex flex-col gap-2 sm:flex-row sm:items-center">
                            <input type="file" name="template" accept=".docx" required
                                   class="adm-input min-w-0 flex-1 cursor-pointer bg-white p-1 text-slate-600 dark:bg-slate-900 dark:text-slate-300
                                          file:mr-3 file:h-full file:rounded-md file:border-0 file:bg-blue-100 file:px-3 file:text-xs file:font-semibold file:text-blue-700
                                          dark:file:bg-slate-800 dark:file:text-cyan-300">
                            <button type="submit" class="adm-btn adm-btn-utama shrink-0">Unggah</button>
                        </div>

                        @if ($galat->has('template'))
                            <p class="mt-3 text-sm font-medium text-rose-700 dark:text-rose-300">{{ $galat->first('template') }}</p>
                        @endif
                    </form>

                    {{-- Kode yang terdeteksi --}}
                    @php $sumberKode = $draf ?? $aktif; @endphp
                    @if ($sumberKode && $sumberKode->kode)
                        <details class="rounded-2xl border border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900/60">
                            <summary class="cursor-pointer text-sm font-semibold text-slate-700 dark:text-slate-200">
                                {{ count($sumberKode->kode) }} kode terdeteksi
                                @if ($sumberKode->peringatan)
                                    <span class="ml-1 font-normal text-amber-700 dark:text-amber-300">· {{ count($sumberKode->peringatan) }} peringatan</span>
                                @endif
                            </summary>

                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($sumberKode->kode as $k)
                                    <code class="rounded-md border border-blue-200 bg-blue-50 px-2 py-0.5 font-mono text-xs text-blue-800 dark:border-slate-700 dark:bg-slate-800 dark:text-cyan-300">${{ '{' . $k . '}' }}</code>
                                @endforeach
                            </div>

                            @foreach ($sumberKode->peringatan ?? [] as $pesan)
                                <p class="mt-2 text-xs text-amber-700 dark:text-amber-300">{{ $pesan }}</p>
                            @endforeach
                        </details>
                    @endif
                </div>
            </div>
        </x-admin.kartu>
    </div>

    {{-- DAFTAR KODE --}}
    <details class="adm-card adm-card-body rounded-2xl">
        <summary class="adm-title cursor-pointer">Daftar Kode yang Tersedia</summary>

        <p class="adm-desc">
            Tulis kode persis seperti di bawah, dengan tanda <code class="font-mono text-xs">${</code> dan <code class="font-mono text-xs">}</code>.
            Bila Word memecah kode (misalnya karena pemeriksa ejaan), ketik kodenya di Notepad, lalu tempel dengan opsi "Keep Text Only".
        </p>

        @foreach ($kode as $grup => $daftarKode)
            <p class="adm-label mt-5">{{ $grup }}</p>

            <div class="mt-1.5 overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
                <table class="min-w-[560px] w-full text-left text-sm">
                    <tbody class="divide-y divide-slate-100 text-slate-600 dark:divide-slate-800 dark:text-slate-300">
                        @foreach ($daftarKode as $nama => [$arti, $contoh])
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/40">
                                <td class="w-56 px-3 py-2 font-mono text-xs font-semibold text-blue-700 dark:text-cyan-300">${{ '{' . $nama . '}' }}</td>
                                <td class="px-3 py-2">{{ $arti }}</td>
                                <td class="px-3 py-2 text-slate-500 dark:text-slate-400">{{ $contoh }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach

        <p class="adm-sub mt-5">
            Template kelompok wajib memuat satu tabel dengan satu baris berisi <code class="font-mono">${no}</code>, <code class="font-mono">${nama_anggota}</code>,
            dan seterusnya. Baris itu otomatis digandakan sesuai jumlah peserta. Jangan memakai pasangan <code class="font-mono">${blok_...}</code>.
        </p>
    </details>

@endsection

@push('scripts')
<script>
    // Muat ulang otomatis selama contoh hasil dibuat (maksimal sekitar 1 menit).
    if (document.querySelector('[data-menunggu]')) {
        const n = Number(sessionStorage.getItem('muatUlangTemplate') || 0);

        if (n < 12) {
            sessionStorage.setItem('muatUlangTemplate', n + 1);
            setTimeout(() => location.reload(), 5000);
        }
    } else {
        sessionStorage.removeItem('muatUlangTemplate');
    }
</script>
@endpush