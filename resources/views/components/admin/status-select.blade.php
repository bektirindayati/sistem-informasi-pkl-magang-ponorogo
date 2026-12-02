{{--
    Komponen: <x-admin.status-select :status="$item->status" :action="route('admin.verifikasi.update', $item->id)"
                  :alasan-penolakan="$item->alasan_penolakan" :alasan-revisi="$item->alasan_revisi" :ada-terbit="..." />
--}}
@props(['status', 'action', 'alasanPenolakan' => null, 'alasanRevisi' => null, 'adaTerbit' => false])

@php
    $warna = [ 'pending'  => 'bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100 hover:border-amber-400 focus:ring-amber-400/40 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/40 dark:hover:bg-amber-500/25', 'diterima' => 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100 hover:border-emerald-400 focus:ring-emerald-400/40 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/40 dark:hover:bg-emerald-500/25', 'revisi'   => 'bg-orange-50 text-orange-800 border-orange-300 hover:bg-orange-100 hover:border-orange-400 focus:ring-orange-400/40 dark:bg-orange-500/15 dark:text-orange-300 dark:border-orange-500/40 dark:hover:bg-orange-500/25', 'ditolak'  => 'bg-rose-50 text-rose-800 border-rose-300 hover:bg-rose-100 hover:border-rose-400 focus:ring-rose-400/40 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/40 dark:hover:bg-rose-500/25', 'selesai'  => 'bg-cyan-50 text-cyan-800 border-cyan-300 hover:bg-cyan-100 hover:border-cyan-400 focus:ring-cyan-400/40 dark:bg-cyan-500/15 dark:text-cyan-300 dark:border-cyan-500/40 dark:hover:bg-cyan-500/25', ][$status] ?? 'bg-slate-50 text-slate-700 border-slate-300 hover:bg-slate-100 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-600';

    $titik = [ 'pending'  => 'bg-amber-500', 'diterima' => 'bg-emerald-500', 'revisi'   => 'bg-orange-500', 'ditolak'  => 'bg-rose-500', 'selesai'  => 'bg-cyan-500', ][$status] ?? 'bg-slate-400';
@endphp

<form action="{{ $action }}" method="POST" class="js-status-form"
      data-current-status="{{ $status }}"
      data-ada-terbit="{{ $adaTerbit ? '1' : '0' }}">
    @csrf
    @method('PUT')

    <div class="relative w-full">
        <span class="pointer-events-none absolute left-3 top-1/2 h-2 w-2 -translate-y-1/2 rounded-full {{ $titik }}" aria-hidden="true"></span>

        <select name="status" onchange="handleStatusSelectChange(this)"
                title="Klik untuk mengubah status verifikasi"
                class="js-status-dropdown h-9 w-full cursor-pointer appearance-none rounded-lg border pl-7 pr-9 text-xs sm:text-sm font-bold
                       shadow-sm transition-all duration-150 active:scale-[0.99] focus:outline-none focus:ring-2 {{ $warna }}">
            <option value="pending"  class="bg-white text-slate-800 dark:bg-slate-900 dark:text-slate-100" @selected($status === 'pending')>Menunggu Verifikasi</option>
            <option value="diterima" class="bg-white text-slate-800 dark:bg-slate-900 dark:text-slate-100" @selected($status === 'diterima')>Diterima</option>
            <option value="revisi"   class="bg-white text-slate-800 dark:bg-slate-900 dark:text-slate-100" @selected($status === 'revisi')>Perlu Revisi</option>
            <option value="ditolak"  class="bg-white text-slate-800 dark:bg-slate-900 dark:text-slate-100" @selected($status === 'ditolak')>Ditolak</option>
            @if (in_array($status, ['diterima', 'selesai'], true))
                <option value="selesai" class="bg-white text-slate-800 dark:bg-slate-900 dark:text-slate-100" @selected($status === 'selesai')>Magang Selesai</option>
            @endif
        </select>

        <span class="pointer-events-none absolute inset-y-1.5 right-0 flex items-center border-l border-current/15 px-2 opacity-75">
            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 8 4 4 4-4"/>
            </svg>
        </span>
    </div>

    <input type="hidden" name="alasan_penolakan" class="js-alasan-penolakan-input" value="{{ $alasanPenolakan }}">
    <input type="hidden" name="alasan_revisi" class="js-alasan-revisi-input" value="{{ $alasanRevisi }}">
</form>

@include('components.admin.partials.modal-konfirmasi-status')