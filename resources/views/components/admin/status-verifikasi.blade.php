{{-- resources/views/components/admin/status-verifikasi.blade.php --}}
@props(['pendaftaran'])

@php
    $p = $pendaftaran;

    $pilihan = [
        'pending'  => 'Menunggu Verifikasi',
        'revisi'   => 'Perlu Revisi',
        'diterima' => 'Diterima',
        'ditolak'  => 'Ditolak',
    ];

    if (in_array($p->status, ['diterima', 'selesai'], true)) {
        $pilihan['selesai'] = 'Magang Selesai';
    }

    $bisaUbah  = array_key_exists($p->status, $pilihan);
    $adaTerbit = $p->suratTerbit() || $p->suratSelesaiTerbit() || $p->sertifikatTerbit();

    $gaya = [
        'pending'  => ['bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100 hover:border-amber-400 focus:ring-amber-400/40 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/40 dark:hover:bg-amber-500/25', 'bg-amber-500', 'border-l-amber-500'],
        'revisi'   => ['bg-orange-50 text-orange-800 border-orange-300 hover:bg-orange-100 hover:border-orange-400 focus:ring-orange-400/40 dark:bg-orange-500/15 dark:text-orange-300 dark:border-orange-500/40 dark:hover:bg-orange-500/25', 'bg-orange-500', 'border-l-orange-500'],
        'diterima' => ['bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100 hover:border-emerald-400 focus:ring-emerald-400/40 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/40 dark:hover:bg-emerald-500/25', 'bg-emerald-500', 'border-l-emerald-500'],
        'ditolak'  => ['bg-rose-50 text-rose-800 border-rose-300 hover:bg-rose-100 hover:border-rose-400 focus:ring-rose-400/40 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/40 dark:hover:bg-rose-500/25', 'bg-rose-500', 'border-l-rose-500'],
        'selesai'  => ['bg-cyan-50 text-cyan-800 border-cyan-300 hover:bg-cyan-100 hover:border-cyan-400 focus:ring-cyan-400/40 dark:bg-cyan-500/15 dark:text-cyan-300 dark:border-cyan-500/40 dark:hover:bg-cyan-500/25', 'bg-cyan-500', 'border-l-cyan-500'],
    ][$p->status] ?? ['bg-slate-50 text-slate-700 border-slate-300 hover:bg-slate-100 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-600', 'bg-slate-400', 'border-l-slate-300'];

    [$kelasSelect, $kelasTitik, $aksen] = $gaya;
@endphp

<div class="border-l-4 {{ $aksen }} pl-3.5 sm:pl-4 py-4">
    @if ($bisaUbah)
        <form action="{{ route('admin.verifikasi.update', $p->id) }}" method="POST"
              class="js-status-form flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4"
              data-current-status="{{ $p->status }}"
              data-ada-terbit="{{ $adaTerbit ? '1' : '0' }}">
            @csrf
            @method('PUT')

            <div class="min-w-0 flex-1">
                <p class="text-base font-semibold text-slate-800 dark:text-slate-100">Status Verifikasi</p>
                <p class="adm-muted">Keputusan atas pendaftaran ini (otomatis tersimpan setelah dikonfirmasi)</p>
            </div>

            {{-- Ringkas: Satu dropdown berwarna tanpa tombol Simpan terpisah --}}
            <div class="relative w-full sm:w-52 shrink-0">
                <span class="pointer-events-none absolute left-3 top-1/2 h-2 w-2 -translate-y-1/2 rounded-full {{ $kelasTitik }}" aria-hidden="true"></span>

                <select name="status" onchange="handleStatusSelectChange(this)"
                        title="Klik untuk mengubah status verifikasi"
                        class="js-status-dropdown h-9 w-full cursor-pointer appearance-none rounded-lg border pl-7 pr-9 text-xs sm:text-sm font-bold
                               shadow-sm transition-all duration-150 active:scale-[0.99] focus:outline-none focus:ring-2 {{ $kelasSelect }}">
                    @foreach ($pilihan as $nilai => $teks)
                        <option value="{{ $nilai }}" class="bg-white text-slate-800 dark:bg-slate-900 dark:text-slate-100" @selected($p->status === $nilai)>
                            {{ $teks }}
                        </option>
                    @endforeach
                </select>

                <span class="pointer-events-none absolute inset-y-1.5 right-0 flex items-center border-l border-current/15 px-2 opacity-75">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 8 4 4 4-4"/>
                    </svg>
                </span>
            </div>

            <input type="hidden" name="alasan_penolakan" class="js-alasan-penolakan-input" value="{{ old('alasan_penolakan', $p->alasan_penolakan) }}">
            <input type="hidden" name="alasan_revisi" class="js-alasan-revisi-input" value="{{ old('alasan_revisi', $p->alasan_revisi) }}">
        </form>

        @error('alasan_revisi')<p class="adm-error mt-2">{{ $message }}</p>@enderror
        @error('alasan_penolakan')<p class="adm-error mt-2">{{ $message }}</p>@enderror
        @error('status')<p class="adm-error mt-2">{{ $message }}</p>@enderror

        @include('components.admin.partials.modal-konfirmasi-status')
    @else
        <p class="adm-muted">Status pendaftaran ini tidak dapat diubah dari halaman ini.</p>
    @endif
</div>