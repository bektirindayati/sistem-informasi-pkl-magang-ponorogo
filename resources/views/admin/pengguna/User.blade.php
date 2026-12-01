@extends('admin.layout.app')

@section('page-title', 'Kelola Pengguna')

@section('content')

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
                    <h2 class="adm-title">Pengguna</h2>
                    <span class="adm-badge adm-badge-slate">{{ $pengguna->total() }} akun</span>
                </div>
                <p class="adm-desc">Akun pengguna yang mendaftar magang atau PKL.</p>
            </div>

            <x-admin.kolom-cari :action="route('admin.pengguna.user')"
                                placeholder="Cari nama atau email pengguna..."
                                :nilai="request('search')" />
        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">
            <table class="adm-table min-w-[1000px]">
                <thead>
                    <tr>
                        <th class="w-[26%]">Pengguna</th>
                        <th class="w-[12%]">Status</th>
                        <th class="w-[27%]">Ubah Status Akun</th>
                        <th>Ubah Peran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengguna as $u)
                        @php $statusAkun = $u->status_akun ?? 'aktif'; @endphp

                        <tr class="align-top">
                            {{-- Pengguna --}}
                            <td>
                                <p class="adm-strong">{{ $u->name }}</p>
                                <p class="adm-sub break-all">{{ $u->email }}</p>
                            </td>

                            {{-- Status saat ini --}}
                            <td>
                                @if ($statusAkun === 'diblokir')
                                    <span class="adm-badge adm-badge-rose">Diblokir</span>
                                @else
                                    <span class="adm-badge adm-badge-emerald">Aktif</span>
                                @endif
                            </td>

                            {{-- Ubah status akun --}}
                            <td>
                                <form action="{{ route('admin.pengguna.status-akun', $u->id) }}"
                                      method="POST"
                                      onsubmit="return konfirmasiStatusAkun(this)"
                                      class="flex max-w-[260px] flex-col gap-2">
                                    @csrf
                                    @method('PATCH')

                                    <div class="flex items-center gap-2">
                                        <select name="status_akun" onchange="toggleAlasanBlokir(this)" class="adm-select flex-1">
                                            <option value="aktif" {{ $statusAkun === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="diblokir" {{ $statusAkun === 'diblokir' ? 'selected' : '' }}>Diblokir</option>
                                        </select>
                                        <button type="submit" class="adm-btn adm-btn-utama">Simpan</button>
                                    </div>

                                    {{-- Alasan hanya tampil saat memilih Diblokir --}}
                                    <div class="alasan-blokir {{ $statusAkun === 'diblokir' ? '' : 'hidden' }}">
                                        <textarea name="alasan_blokir" rows="2" maxlength="1000"
                                                  placeholder="Tuliskan alasan pemblokiran..."
                                                  class="adm-textarea"
                                                  {{ $statusAkun === 'diblokir' ? 'required' : '' }}>{{ $statusAkun === 'diblokir' ? $u->alasan_blokir : '' }}</textarea>
                                    </div>
                                </form>
                            </td>

                            {{-- Ubah peran: hanya Pengguna / Admin Dinas --}}
                            <td>
                                <form action="{{ route('admin.pengguna.update', $u->id) }}"
                                      method="POST"
                                      class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PUT')

                                    <select name="role" onchange="toggleDinasSelect(this)" class="adm-select w-36">
                                        <option value="user" selected>Pengguna</option>
                                        <option value="admin">Admin Dinas</option>
                                    </select>

                                    <select name="dinas_id" class="dinas-select adm-select hidden w-60 max-w-full truncate">
                                        <option value="">Pilih dinas</option>
                                        @foreach ($dinasList as $dinas)
                                            <option value="{{ $dinas->id }}">{{ $dinas->nama_dinas }}</option>
                                        @endforeach
                                    </select>

                                    <button type="submit" class="adm-btn adm-btn-utama">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="adm-kosong">
                                {{ request('search') ? 'Tidak ada pengguna yang cocok dengan pencarian.' : 'Belum ada pengguna.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINASI --}}
        @if ($pengguna->hasPages())
            <div class="adm-card-foot">{{ $pengguna->links() }}</div>
        @endif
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

    // Kolom alasan hanya muncul & wajib saat status Diblokir
    function toggleAlasanBlokir(select) {
        const alasan = select.closest('form').querySelector('.alasan-blokir');
        const textarea = alasan.querySelector('textarea');
        const blokir = select.value === 'diblokir';

        alasan.classList.toggle('hidden', !blokir);
        textarea.required = blokir;
    }

    function konfirmasiStatusAkun(form) {
        const status = form.querySelector('[name="status_akun"]').value;
        const alasan = form.querySelector('[name="alasan_blokir"]');

        if (status === 'diblokir' && !alasan.value.trim()) {
            alert('Alasan pemblokiran wajib diisi.');
            alasan.focus();
            return false;
        }

        if (status === 'diblokir') {
            return confirm(
                'Apakah Anda yakin ingin memblokir akun ini?\n\n' +
                'Pengguna tetap dapat login dan melihat riwayat, ' +
                'tetapi tidak dapat membuat atau mengubah pengajuan.'
            );
        }

        return confirm('Apakah Anda yakin ingin membuka blokir akun ini?');
    }
</script>
@endpush