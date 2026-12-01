@extends('admin.layout.app')

@section('page-title', 'Kelola Admin')

@section('content')

    @php
        $badgeRole = [
            'super_admin' => 'adm-badge-violet',
            'admin'       => 'adm-badge-blue',
        ];

        $kelompok = [
            ['label' => 'Super Admin', 'items' => $superAdmins],
            ['label' => 'Admin Dinas', 'items' => $adminDinas],
        ];

        $total = $superAdmins->count() + $adminDinas->count();
    @endphp

    @if (session('success'))
        <x-alert type="success"> {{ session('success') }}</x-alert>
    @endif
    @if ($errors->any())
        <x-alert type="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-alert>
    @endif

    <x-admin.kartu flush class="overflow-hidden">

        {{-- HEADER: judul + pencarian --}}
        <div class="adm-card-head lg:items-center">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="adm-title">Admin &amp; Super Admin</h2>
                    <span class="adm-badge adm-badge-slate">{{ $total }} akun</span>
                </div>
                <p class="adm-desc">
                    Kelola akun pengelola sistem. Super Admin memiliki akses penuh, Admin Dinas terkunci pada satu dinas.
                </p>
            </div>

            <x-admin.kolom-cari :action="route('admin.pengguna.index')"
                                placeholder="Cari nama atau email admin..."
                                :nilai="request('search')" />
        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">
            <table class="adm-table min-w-[900px]">
                <thead>
                    <tr>
                        <th class="w-[28%]">Pengguna</th>
                        <th class="w-[12%]">Peran</th>
                        <th class="w-[22%]">Dinas</th>
                        <th>Ubah Peran &amp; Dinas</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($kelompok as $grup)
                        @continue($grup['items']->isEmpty())

                        {{-- Penanda kelompok --}}
                        <tr class="adm-grup">
                            <td colspan="4">{{ $grup['label'] }} ({{ $grup['items']->count() }})</td>
                        </tr>

                        @foreach ($grup['items'] as $u)
                            <tr>
                                {{-- Pengguna --}}
                                <td>
                                    <p class="adm-strong">
                                        {{ $u->name }}
                                        @if (auth()->id() === $u->id)
                                            <span class="adm-badge adm-badge-emerald ml-1.5 align-middle">Anda</span>
                                        @endif
                                    </p>
                                    <p class="adm-sub break-all">{{ $u->email }}</p>
                                </td>

                                {{-- Peran --}}
                                <td>
                                    <span class="adm-badge {{ $badgeRole[$u->role] ?? 'adm-badge-slate' }}">
                                        {{ $u->role === 'super_admin' ? 'Super Admin' : 'Admin Dinas' }}
                                    </span>
                                </td>

                                {{-- Dinas --}}
                                <td>
                                    @if ($u->role === 'super_admin')
                                        <span class="text-slate-500 dark:text-slate-400">Semua dinas</span>
                                    @else
                                        {{ $u->dinas->nama_dinas ?? '—' }}
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td>
                                    @if ($u->role === 'super_admin')
                                        {{-- Super Admin: permanen, tanpa dropdown & tombol simpan --}}
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                            <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V7.5a4.5 4.5 0 0 0-9 0v3m-.75 0h10.5A1.25 1.25 0 0 1 18.5 11.75v7A1.25 1.25 0 0 1 17.25 20H6.75a1.25 1.25 0 0 1-1.25-1.25v-7A1.25 1.25 0 0 1 6.75 10.5Z"/>
                                            </svg>
                                            Permanen, tidak dapat diubah
                                        </span>
                                    @else
                                        <form action="{{ route('admin.pengguna.update', $u->id) }}"
                                              method="POST"
                                              onsubmit="return konfirmasiRole(this)"
                                              class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            @method('PUT')

                                            <select name="role" onchange="toggleDinasSelect(this)" class="adm-select w-36">
                                                <option value="admin" selected>Admin Dinas</option>
                                                <option value="super_admin">Super Admin</option>
                                            </select>

                                            <select name="dinas_id" class="dinas-select adm-select w-60 max-w-full truncate" required>
                                                <option value="">Pilih dinas</option>
                                                @foreach ($dinasList as $dinas)
                                                    <option value="{{ $dinas->id }}" {{ $u->dinas_id == $dinas->id ? 'selected' : '' }}>
                                                        {{ $dinas->nama_dinas }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button type="submit" class="adm-btn adm-btn-utama">Simpan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endforeach

                    @if ($total === 0)
                        <tr>
                            <td colspan="4" class="adm-kosong">
                                {{ request('search') ? 'Tidak ada admin yang cocok dengan pencarian.' : 'Belum ada admin.' }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </x-admin.kartu>

@endsection

@push('scripts')
<script>
    // Pilihan dinas hanya tampil & wajib diisi bila peran = Admin Dinas
    function toggleDinasSelect(select) {
        const dinas = select.closest('form').querySelector('.dinas-select');
        const perlu = select.value === 'admin';
        dinas.classList.toggle('hidden', !perlu);
        dinas.required = perlu;
    }

    // Menjadikan Super Admin bersifat permanen, jadi minta konfirmasi
    function konfirmasiRole(form) {
        const role = form.querySelector('[name="role"]').value;
        if (role === 'super_admin') {
            return confirm(
                'Jadikan akun ini Super Admin?\n\n' +
                'Peran Super Admin bersifat permanen dan tidak dapat diubah kembali dari halaman ini.'
            );
        }
        return true;
    }
</script>
@endpush