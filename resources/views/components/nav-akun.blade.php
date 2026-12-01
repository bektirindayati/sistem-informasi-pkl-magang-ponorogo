{{--
    Komponen: <x-nav-akun />  (resources/views/components/nav-akun.blade.php)
    Avatar + nama + peran (+ tombol keluar) milik pengguna yang sedang login.
    Satu tampilan yang sama untuk navbar utama, navbar user, dan topbar admin.

      role     : teks peran (default: Administrator / Peserta Magang)
      href     : bila diisi, bagian avatar+nama menjadi tautan (mis. ke profil)
      logout   : false (tanpa tombol) | true (selalu tampil) | 'desktop' (sembunyi di mobile)
      showFrom : nama + peran tampil mulai layar 'sm' (default) atau 'lg'
--}}
@props(['role' => null, 'href' => null, 'logout' => false, 'showFrom' => 'sm'])

@php
    $u = Auth::user();

    $role ??= $u->isAdmin() ? 'Administrator' : 'Peserta Magang';

    $avatarUrl = $u->avatar
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($u->avatar)
        : null;

    $inisial = collect(explode(' ', trim($u->name ?? '')))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => strtoupper(substr($kata, 0, 1)))
        ->implode('') ?: 'U';

    $tag   = $href ? 'a' : 'div';
    $teks  = $showFrom === 'lg' ? 'hidden lg:block' : 'hidden sm:block';
@endphp

<div class="flex items-center gap-1">

    <{{ $tag }} @if ($href) href="{{ $href }}" @endif
        class="flex items-center gap-2.5 rounded-xl p-1 {{ $showFrom === 'lg' ? 'lg:pr-3' : 'sm:pr-3' }}
               {{ $href ? 'transition hover:bg-slate-100 dark:hover:bg-slate-800' : '' }}">

        <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full
                     border border-slate-200 dark:border-slate-700
                     bg-cyan-50 text-xs font-extrabold text-cyan-700
                     dark:bg-cyan-900/40 dark:text-cyan-300">
            @if ($avatarUrl)
                <img src="{{ $avatarUrl }}" alt="Foto profil {{ $u->name }}" class="h-full w-full object-cover"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            @endif
            <span class="{{ $avatarUrl ? 'hidden' : 'flex' }} h-full w-full items-center justify-center">{{ $inisial }}</span>
        </span>

        <span class="{{ $teks }} max-w-[180px] min-w-0 text-left leading-tight">
            <span class="block truncate text-sm font-bold text-slate-900 dark:text-white">{{ $u->name }}</span>
            <span class="block truncate text-[10px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $role }}</span>
        </span>
    </{{ $tag }}>

    @if ($logout)
        <form action="{{ route('logout') }}" method="POST" class="m-0 {{ $logout === 'desktop' ? 'hidden sm:block' : '' }}">
            @csrf
            <button type="submit" title="Keluar" aria-label="Keluar"
                    class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 transition
                           hover:bg-rose-50 hover:text-rose-600
                           dark:hover:bg-rose-500/10 dark:hover:text-rose-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </button>
        </form>
    @endif
</div>