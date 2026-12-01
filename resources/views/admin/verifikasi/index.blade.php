@extends('admin.layout.app')

@section('page-title', 'Verifikasi Berkas')

@section('content')

    @php
        $tgl = fn ($d) => $d ? \Carbon\Carbon::parse($d)->translatedFormat('d M Y') : '-';
        $jumlah = (isset($pendaftars) && method_exists($pendaftars, 'total')) ? $pendaftars->total() : count($pendaftars ?? []);
    @endphp

    @if (session('success'))
        <x-alert type="success"> {{ session('success') }}</x-alert>
    @endif
    @if (session('error'))
        <x-alert type="error"> {{ session('error') }}</x-alert>
    @endif
    @if ($errors->any())
        <x-alert type="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-alert>
    @endif

    <x-admin.kartu flush class="overflow-hidden">

        {{-- HEADER: judul + pencarian otomatis --}}
        <div class="adm-card-head lg:items-center">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="adm-title">Daftar Pengajuan Magang</h2>
                    <span class="adm-badge adm-badge-slate">{{ $jumlah }} pengajuan</span>
                </div>
                <p class="adm-desc">Ubah status langsung melalui pilihan status pada tabel.</p>
            </div>

            <form method="GET" id="formCari" class="flex w-full items-center gap-2 lg:w-[420px]">
                <div class="relative min-w-0 flex-1">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/>
                    </svg>
                    <input type="search" name="search" id="inputCari" value="{{ request('search') }}" autocomplete="off"
                           placeholder="Cari nama atau NIM, termasuk anggota kelompok..."
                           class="adm-input pl-9">
                </div>

                @if (request('search'))
                    <a href="{{ route('admin.verifikasi.index') }}" class="adm-btn adm-btn-netral">Reset</a>
                @endif
            </form>
        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">
            <table class="adm-table min-w-[760px]">
                <thead>
                    <tr>
                        <th>Nama Pendaftar</th>
                        <th>Instansi Tujuan &amp; Periode</th>
                        <th class="w-56">Status Verifikasi</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pendaftars ?? [] as $item)
                        <tr class="align-top">

                            <td>
                                <a href="{{ route('admin.pendaftar.show', $item->id) }}"
                                   class="adm-strong transition hover:text-cyan-600 dark:hover:text-cyan-400">
                                    {{ $item->nama_lengkap }}
                                </a>

                                @if ($item->tipe === 'kelompok')
                                    <div class="mt-1"><x-admin.badge-kelompok :pendaftaran="$item" /></div>
                                @endif

                                <p class="adm-sub mt-1">{{ $item->kategori ?? '-' }} • {{ $item->instansi ?? '-' }}</p>
                            </td>

                            <td>
                                <p class="text-slate-700 dark:text-slate-200">{{ $item->dinas?->nama_dinas ?? $item->dinas_tujuan ?? '-' }}</p>
                                <p class="adm-sub">{{ $item->bidang?->nama_bidang ?? $item->divisi ?? '-' }}</p>
                                <p class="adm-sub mt-1 whitespace-nowrap">{{ $tgl($item->tanggal_mulai) }} – {{ $tgl($item->tanggal_selesai) }}</p>
                            </td>

                            <td>
                                <x-admin.status-select
                                    :status="$item->status"
                                    :action="route('admin.verifikasi.update', $item->id)"
                                    :alasan-penolakan="$item->alasan_penolakan"
                                    :alasan-revisi="$item->alasan_revisi"
                                    :ada-terbit="$item->suratTerbit() || $item->suratSelesaiTerbit() || $item->sertifikatTerbit()"
                                />
                            </td>

                            <td>
                                <div class="flex justify-end">
                                    <a href="{{ route('admin.pendaftar.show', $item->id) }}" class="adm-btn adm-btn-sm adm-btn-netral">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="adm-kosong">
                                {{ request('search')
                                    ? 'Tidak ada hasil untuk pencarian ini.'
                                    : 'Tidak ada berkas yang perlu diverifikasi saat ini.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (isset($pendaftars) && method_exists($pendaftars, 'links') && $pendaftars->hasPages())
            <div class="adm-card-foot">{{ $pendaftars->links() }}</div>
        @endif
    </x-admin.kartu>

@endsection

@push('scripts')
<script>
    // Pencarian otomatis dengan debounce (logika tidak berubah)
    (() => {
        const form = document.getElementById('formCari');
        const input = document.getElementById('inputCari');
        let timer;

        if (!form || !input) return;

        if (sessionStorage.getItem('fokusCari')) {
            sessionStorage.removeItem('fokusCari');
            input.focus();
            input.setSelectionRange(input.value.length, input.value.length);
        }

        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => {
                sessionStorage.setItem('fokusCari', '1');
                form.submit();
            }, 400);
        });
    })();
</script>
@endpush