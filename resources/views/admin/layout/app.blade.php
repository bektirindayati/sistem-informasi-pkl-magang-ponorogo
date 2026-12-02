<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('page-title', 'Dashboard Admin') - SIMANTARA</title>

    {{-- Tema (harus sebelum Tailwind): cegah layar berkedip + fungsi toggleTheme() --}}
    @include('partials.theme-script')

    {{-- Tailwind CSS + konfigurasi dark mode (config WAJIB tepat setelah script CDN) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>

    {{-- Google Font --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /*
        |--------------------------------------------------------------------------
        | Admin Topbar
        |--------------------------------------------------------------------------
        | Tinggi topbar dibuat tetap (80px) agar konsisten di seluruh halaman admin.
        | Header sidebar memakai tinggi yang sama (h-20) supaya garisnya sejajar.
        */
        .admin-topbar {
            height: 80px !important;
            min-height: 80px !important;
            max-height: 80px !important;
            flex-shrink: 0 !important;
        }
    </style>

    {{--
        TOKEN DESAIN ADMIN: semua ukuran, tebal huruf, warna terang/gelap kartu, tabel, tombol, isian, dan lencana
        didefinisikan SATU KALI di sini. Halaman admin cukup memakai kelas adm-*; jangan menulis ulang gayanya.
        (Tailwind CDN: tipe text/tailwindcss mendukung @apply.)
    --}}
    <style type="text/tailwindcss">
        @layer components {

            /* ---------- Teks ---------- */
            .adm-eyebrow { @apply text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-cyan-400; }
            .adm-label { @apply text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500; }
            .adm-heading { @apply text-xl font-bold text-slate-900 dark:text-white; }
            .adm-title   { @apply text-lg font-bold text-slate-900 dark:text-white; }
            .adm-desc    { @apply mt-1 text-sm text-slate-500 dark:text-slate-400; }
            .adm-muted   { @apply text-sm text-slate-500 dark:text-slate-400; }
            .adm-strong  { @apply font-semibold text-slate-900 dark:text-white; }
            .adm-sub     { @apply mt-0.5 text-xs text-slate-500 dark:text-slate-400; }
            .adm-kosong  { @apply px-6 py-12 text-center text-sm font-medium text-slate-500 dark:text-slate-400; }
            .adm-value { @apply mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100 break-words; }
            .adm-field-label { @apply mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200; }
            .adm-help    { @apply mt-1 text-xs text-slate-500 dark:text-slate-400; }
            .adm-error   { @apply mt-1 text-xs font-semibold text-rose-700 dark:text-rose-300; }

            /* ---------- Kartu ---------- */
            .adm-card      { @apply rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:shadow-none; }
            .adm-card-head { @apply flex flex-col gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between md:px-6 md:py-5; }
            .adm-card-body { @apply p-5 md:p-6; }
            .adm-card-foot { @apply border-t border-slate-200 px-5 py-4 dark:border-slate-800 md:px-6; }

            /* ---------- Tabel ---------- */
            .adm-table { @apply w-full border-collapse text-left text-sm text-slate-600 dark:text-slate-300; }
            .adm-table thead tr { @apply border-y border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-950/50; }
            .adm-table th { @apply px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 md:px-6; }
            .adm-table tbody tr { @apply border-t border-slate-100 transition hover:bg-slate-50/60 dark:border-slate-800 dark:hover:bg-slate-800/40; }
            .adm-table tbody tr:first-child { @apply border-t-0; }
            .adm-table tbody tr[data-anggota] { @apply border-t-0; }
            .adm-table td { @apply px-5 py-4 md:px-6; }
            .adm-table tbody tr.adm-grup { @apply border-t-0 bg-slate-50/70 hover:bg-slate-50/70 dark:bg-slate-950/40 dark:hover:bg-slate-950/40; }
            .adm-table tr.adm-grup td { @apply py-2 text-xs font-bold text-slate-500 dark:text-slate-400; }

            /* ---------- Tombol (tinggi 36px; .adm-btn-sm 32px untuk baris tabel) ---------- */
            .adm-btn { @apply inline-flex h-9 items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border px-3.5 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400/50 disabled:pointer-events-none disabled:opacity-60; }
            .adm-btn-sm { @apply h-8 px-3 text-xs; }
            .adm-btn-utama  { @apply border-transparent bg-slate-800 text-white hover:bg-slate-900 dark:bg-blue-600 dark:hover:bg-blue-500; }
            .adm-btn-aman   { @apply border-transparent bg-emerald-600 text-white hover:bg-emerald-700; }
            .adm-btn-netral { @apply border-slate-300 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700; }
            .adm-btn-biru   { @apply border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-blue-300 dark:hover:bg-blue-500/20; }
            .adm-btn-ungu   { @apply border-violet-300 bg-violet-50 text-violet-700 hover:bg-violet-100 dark:border-violet-500/40 dark:bg-violet-500/10 dark:text-violet-300 dark:hover:bg-violet-500/20; }
            .adm-btn-bahaya { @apply border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20; }

            /* ---------- Isian (tinggi 36px) ---------- */
            .adm-input    { @apply h-9 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-100 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:ring-cyan-500/20; }
            .adm-textarea { @apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-100 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:ring-cyan-500/20; }
            .adm-select   {
                @apply h-9 w-full appearance-none rounded-lg border border-slate-300 bg-white bg-no-repeat pl-3 pr-8 text-sm font-medium text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-100 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100 dark:focus:ring-cyan-500/20;
                background-position: right .6rem center;
                background-size: 1rem;
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            }

            /* ---------- Lencana (satu ukuran untuk semua status) ---------- */
            .adm-badge { @apply inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold; }
            .adm-badge-amber   { @apply bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300; }
            .adm-badge-emerald { @apply bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300; }
            .adm-badge-blue    { @apply bg-blue-100 text-blue-800 dark:bg-blue-500/15 dark:text-blue-300; }
            .adm-badge-orange  { @apply bg-orange-100 text-orange-800 dark:bg-orange-500/15 dark:text-orange-300; }
            .adm-badge-rose    { @apply bg-rose-100 text-rose-800 dark:bg-rose-500/15 dark:text-rose-300; }
            .adm-badge-violet  { @apply bg-violet-100 text-violet-800 dark:bg-violet-500/15 dark:text-violet-300; }
            .adm-badge-indigo  { @apply bg-indigo-100 text-indigo-800 dark:bg-indigo-500/15 dark:text-indigo-300; }
            .adm-badge-cyan    { @apply bg-cyan-100 text-cyan-800 dark:bg-cyan-500/15 dark:text-cyan-300; }
            .adm-badge-slate   { @apply bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300; }
        }
    </style>

    @stack('styles')

    <script>
        if (sessionStorage.getItem('simantara_scroll_' + window.location.pathname) !== null) {
            document.documentElement.classList.add('simantara-restoring-scroll');
        }
    </script>
    <style>
        html.simantara-restoring-scroll #adminContentInner {
            opacity: 0;
        }
    </style>
</head>

<body class="bg-slate-100 dark:bg-slate-950 text-slate-800 dark:text-slate-200 antialiased flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <x-admin.sidebar />


    {{--
        AREA UTAMA
        Topbar dan konten berada dalam SATU area scroll (#adminScrollArea).
    --}}
    <div id="adminScrollArea" class="flex-1 min-w-0 min-h-0 overflow-y-auto">

        {{-- TOPBAR --}}
        <x-admin.topbar />

        {{-- MAIN CONTENT: lebar penuh, padding sama dengan topbar (px-4 / md:px-8) --}}
        <main class="min-w-0">
            <div id="adminContentInner" class="w-full px-4 py-6 sm:px-6 lg:px-8 lg:py-7 space-y-6 md:space-y-7">
                @yield('content')
            </div>
        </main>

    </div>

    {{-- Pulihkan scroll setelah Tailwind CDN selesai menyuntikkan CSS, lalu tampilkan konten --}}
    <script>
        (function () {
            const area = document.getElementById('adminScrollArea');
            const key = 'simantara_scroll_' + window.location.pathname;
            const saved = sessionStorage.getItem(key);

            if (!area || saved === null) {
                document.documentElement.classList.remove('simantara-restoring-scroll');
                return;
            }

            const targetScroll = parseInt(saved, 10) || 0;
            const terapkanScroll = () => {
                area.scrollTop = targetScroll;
                document.documentElement.classList.remove('simantara-restoring-scroll');
            };

            // Tunggu Tailwind CDN menyuntikkan <style> agar tinggi kontainer sudah valid
            const observer = new MutationObserver(() => {
                if (area.scrollHeight > area.clientHeight) {
                    area.scrollTop = targetScroll;
                    if (Math.abs(area.scrollTop - targetScroll) <= 2) {
                        observer.disconnect();
                        document.documentElement.classList.remove('simantara-restoring-scroll');
                    }
                }
            });

            observer.observe(document.head, { childList: true });

            // Pengaman: pastikan konten selalu tampil maksimal dalam 120ms meski posisi scroll di paling atas (0)
            setTimeout(() => {
                observer.disconnect();
                terapkanScroll();
            }, 120);
        })();
    </script>


    {{-- FLOATING TOAST NOTIFICATION --}}
    @if (session('success') || session('error'))
        @php
            $isSuccess  = session()->has('success');
            $pesanToast = session('success') ?? session('error');
        @endphp

        <div id="simantaraToast"
             role="status"
             class="fixed right-4 top-24 z-[80] flex max-w-sm items-start gap-3 rounded-2xl border px-4 py-3.5 shadow-lg transition-all duration-300
                    {{ $isSuccess
                        ? 'border-emerald-200 bg-emerald-50 text-emerald-900 dark:border-emerald-500/30 dark:bg-slate-900 dark:text-emerald-200'
                        : 'border-rose-200 bg-rose-50 text-rose-900 dark:border-rose-500/30 dark:bg-slate-900 dark:text-rose-200' }}">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full
                         {{ $isSuccess ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}">
                @if ($isSuccess)
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                @endif
            </span>

            <div class="min-w-0 flex-1 text-sm font-semibold leading-snug">
                {{ $pesanToast }}
            </div>

            <button type="button" onclick="tutupSimantaraToast()" aria-label="Tutup notifikasi"
                    class="rounded-lg p-1 opacity-60 transition hover:opacity-100">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif


    {{-- 2. MOBILE SIDEBAR, SCROLL PERSISTENCE (TERMASUK REFRESH F5) & TOAST SCRIPT --}}
    <script>
        const openBtn = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');
        const sidebar = document.getElementById('mobileSidebar');
        const backdrop = document.getElementById('mobileSidebarBackdrop');

        function toggleSidebar() {
            if (sidebar) {
                sidebar.classList.toggle('-translate-x-full');
            }
            if (backdrop) {
                backdrop.classList.toggle('hidden');
            }
        }

        if (openBtn) openBtn.addEventListener('click', toggleSidebar);
        if (closeBtn) closeBtn.addEventListener('click', toggleSidebar);
        if (backdrop) backdrop.addEventListener('click', toggleSidebar);

        // Tutup toast melayang
        function tutupSimantaraToast() {
            const toast = document.getElementById('simantaraToast');
            if (!toast) return;
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }

        // Simpan posisi scroll #adminScrollArea saat digeser, submit form, maupun Refresh (F5)
        (function () {
            const scrollArea = document.getElementById('adminScrollArea');
            if (!scrollArea) return;

            const storageKey = 'simantara_scroll_' + window.location.pathname;
            const simpanScroll = () => {
                sessionStorage.setItem(storageKey, String(scrollArea.scrollTop));
            };

            scrollArea.addEventListener('scroll', simpanScroll, { passive: true });
            window.addEventListener('pagehide', simpanScroll);

            // Jika floating toast aktif, sembunyikan alert inline pertama di konten agar tidak tampil ganda
            const toast = document.getElementById('simantaraToast');
            if (toast) {
                const contentInner = document.getElementById('adminContentInner');
                const inlineAlert = contentInner?.querySelector('[role="alert"]');
                if (inlineAlert) {
                    inlineAlert.classList.add('hidden');
                }
                setTimeout(tutupSimantaraToast, 4000);
            }
        })();
    </script>


    @stack('scripts')

</body>

</html>