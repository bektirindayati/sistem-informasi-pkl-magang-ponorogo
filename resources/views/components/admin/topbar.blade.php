{{--
    Komponen: <x-topbar />  (resources/views/components/admin/topbar.blade.php)
    Topbar admin (admin dinas & super admin) + tombol mode gelap/terang.

    Bentuknya sama dengan navbar user/utama: kartu rounded-2xl setinggi 64px dengan tepian
    kiri/kanan (px-4 sm:px-6 lg:px-8) yang SAMA dengan konten di bawahnya. Strip luarnya
    setinggi 80px (sama dengan header sidebar), kartu berada di tengah sehingga sejajar
    dengan logo di sidebar.
--}}

<header
    class="admin-topbar
           sticky top-0 z-30
           flex items-center
           bg-slate-100 dark:bg-slate-950
           px-4 sm:px-6 lg:px-8"
>
    <div
        class="flex h-16 w-full items-center justify-between gap-2
               rounded-2xl border border-slate-200/80 dark:border-slate-700/80
               bg-white/90 dark:bg-slate-900/90 backdrop-blur-md shadow-sm
               px-3 sm:px-5"
    >

        {{-- KIRI: tombol menu mobile + judul halaman --}}
        <div class="flex min-w-0 flex-1 items-center gap-3">

            <button
                id="openSidebarBtn"
                type="button"
                aria-label="Buka menu"
                class="md:hidden flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition
                       bg-slate-100 hover:bg-slate-200 text-slate-700
                       dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            <h1 class="min-w-0 truncate text-base md:text-xl font-extrabold text-slate-900 dark:text-white">
                @yield('page-title', 'Dashboard Admin')
            </h1>

        </div>

        {{-- KANAN: tombol tema + akun --}}
        <div class="flex shrink-0 items-center gap-2">

            <x-theme-toggle />

            <x-nav-akun
                :role="Auth::user()->isSuperAdmin()
                    ? 'Super Admin'
                    : (Auth::user()->dinas->nama_dinas ?? 'Belum ditugaskan ke dinas')"
            />

        </div>
    </div>
</header>