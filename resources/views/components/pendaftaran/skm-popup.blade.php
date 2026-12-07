{{-- Pengingat pengisian SKM sebelum sertifikat diunduh. Pasang sekali di halaman:
     <x-pendaftaran.skm-popup :dinas="$pendaftaran->dinas" />
     Lalu beri atribut data-skm-unduh pada tautan/tombol "Unduh" sertifikat. --}}
@props(['dinas' => null])

@php
    $skm = app(\App\Services\SkmService::class)->untuk($dinas);
@endphp

@if ($skm)
    <dialog id="skmPopup" aria-labelledby="skmJudul"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl bg-transparent p-0 text-left backdrop:bg-slate-900/60 backdrop:backdrop-blur-sm">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-[#111b32]">

            <div class="px-6 pb-5 pt-6 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-700 dark:bg-cyan-500/15 dark:text-cyan-300">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </span>

                <h2 id="skmJudul" class="mt-3 text-lg font-bold text-slate-900 dark:text-white">Sebelum mengunduh sertifikat</h2>
                <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">
                    Mohon luangkan satu menit untuk mengisi Survei Kepuasan Masyarakat (SKM) agar pelayanan kami semakin baik.
                    Pindai barcode di bawah ini dengan kamera HP.
                </p>

                {{-- Latar putih dipertahankan di mode gelap supaya barcode tetap terbaca --}}
                <div class="mx-auto mt-4 w-56 rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
                    <img src="{{ $skm['gambar'] }}" alt="Barcode Survei Kepuasan Masyarakat" class="h-auto w-full">
                </div>

                @if ($skm['tautan'])
                    <a href="{{ $skm['tautan'] }}" target="_blank" rel="noopener"
                       class="mt-4 inline-flex h-9 items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3.5 text-xs font-bold text-blue-700 transition hover:bg-blue-100
                              dark:border-cyan-500/30 dark:bg-cyan-500/10 dark:text-cyan-300 dark:hover:bg-cyan-500/20">
                        Buka form SKM
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                    <p class="mt-1.5 text-[11px] text-slate-400 dark:text-slate-400">Membuka lewat HP? Gunakan tombol ini.</p>
                @endif

                @if ($skm['contoh'])
                    <p class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs font-medium text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">
                        Barcode contoh: admin dinas belum memasukkan barcode SKM.
                    </p>
                @endif
            </div>

            <div class="border-t border-slate-200 bg-slate-50/70 px-6 py-4 dark:border-slate-700 dark:bg-slate-900/40">
                <p class="mb-3 text-center text-xs text-slate-500 dark:text-slate-400">
                    Pengisian SKM tidak menghalangi unduhan, tetapi sangat kami harapkan.
                </p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" data-skm-tutup
                            class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-100
                                   dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                        Batal
                    </button>
                    <button type="button" id="skmLanjut"
                            class="inline-flex h-10 items-center justify-center rounded-lg border border-emerald-700 bg-emerald-600 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                        Lanjut Unduh
                    </button>
                </div>
            </div>
        </div>
    </dialog>

    @push('scripts')
        <script>
            (() => {
                const SEKALI_PER_SESI = false;   // true = popup hanya muncul sekali per sesi browser
                const KUNCI = 'skm-diingatkan';

                const dialog = document.getElementById('skmPopup');
                let pemicu = null;

                document.addEventListener('click', e => {
                    const el = e.target.closest('[data-skm-unduh]');
                    if (!el) return;

                    pemicu = el;
                    if (SEKALI_PER_SESI && sessionStorage.getItem(KUNCI)) return;   // unduhan berjalan normal

                    e.preventDefault();
                    dialog.showModal();
                });

                document.getElementById('skmLanjut').addEventListener('click', () => {
                    if (SEKALI_PER_SESI) sessionStorage.setItem(KUNCI, '1');
                    dialog.close();

                    if (pemicu?.tagName === 'A') window.location.href = pemicu.href;
                    else if (pemicu?.form) pemicu.form.submit();
                });

                dialog.querySelectorAll('[data-skm-tutup]').forEach(b => b.addEventListener('click', () => dialog.close()));
                dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });   // klik latar = tutup
            })();
        </script>
    @endpush
@endif