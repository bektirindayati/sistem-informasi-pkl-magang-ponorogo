{{-- resources/views/components/navbar.blade.php  (Komponen: <x-navbar /> — navbar utama/publik) --}}

<div class="fixed top-0 left-0 right-0 z-50 px-4 sm:px-6 lg:px-8 pt-3 sm:pt-4">

    <nav class="mx-auto w-full max-w-6xl rounded-2xl border border-slate-200/80 dark:border-slate-700/80
                bg-white/90 dark:bg-slate-900/90 shadow-sm backdrop-blur-md">

        <div class="flex h-16 items-center justify-between gap-3 px-3 sm:px-5">

            <x-brand-logo subtitle="Sistem Informasi Magang Terintegrasi" />

            <div class="flex shrink-0 items-center justify-end gap-2">

                <x-theme-toggle />

                <x-ai-chatbot-launcher />

                @auth
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                       class="hidden sm:inline-flex h-9 items-center rounded-xl px-4 text-sm font-bold transition
                              text-blue-700 hover:bg-blue-50
                              dark:text-blue-400 dark:hover:bg-blue-500/10">
                        Dashboard
                    </a>

                    <x-nav-akun :logout="true" />
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex h-9 items-center rounded-xl bg-blue-600 px-5 text-sm font-bold text-white
                              shadow-sm transition hover:bg-blue-700">
                        Masuk
                    </a>
                @endauth

            </div>
        </div>
    </nav>
</div>