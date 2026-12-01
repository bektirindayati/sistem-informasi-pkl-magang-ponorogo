@extends('admin.layout.app')

@section('page-title', 'Kelola Dinas')

@section('content')

    @php
        $jumlah = (isset($dinasList) && method_exists($dinasList, 'total')) ? $dinasList->total() : count($dinasList ?? []);
    @endphp

    @if (session('success'))
        <x-alert type="success"> {{ session('success') }}</x-alert>
    @endif
    @if (session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    {{-- TAMBAH DINAS --}}
    <x-admin.kartu title="Tambah Dinas Baru"
                   description="Data kop surat (alamat, telepon, website, email) dipakai untuk mengisi draf surat balasan magang.">
        <form action="{{ route('admin.dinas.store') }}" method="POST">
            @csrf
            @include('admin.dinas._form')
        </form>
    </x-admin.kartu>

    {{-- DAFTAR DINAS --}}
    <x-admin.kartu title="Daftar Dinas" description="Dinas yang sudah terdaftar beserta kelengkapan kop suratnya." flush>
        <x-slot:actions>
            <span class="adm-badge adm-badge-slate">{{ $jumlah }} dinas</span>
        </x-slot:actions>

        <div class="overflow-x-auto">
            <table class="adm-table min-w-[800px]">
                <thead>
                    <tr>
                        <th class="w-14">No</th>
                        <th>Nama Dinas</th>
                        <th>Alamat</th>
                        <th>Kop Surat</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($dinasList ?? [] as $index => $dinas)
                        <tr class="align-top">
                            <td>{{ method_exists($dinasList, 'firstItem') ? $dinasList->firstItem() + $index : $index + 1 }}</td>

                            <td><p class="adm-strong">{{ $dinas->nama_dinas }}</p></td>

                            <td class="max-w-xs">{{ $dinas->alamat ?: '-' }}</td>

                            <td>
                                @if ($kurang = $dinas->kopKurang())
                                    <span class="adm-badge adm-badge-amber">Belum Lengkap</span>
                                    <p class="adm-sub mt-1">{{ implode(', ', $kurang) }}</p>
                                @else
                                    <span class="adm-badge adm-badge-emerald">Lengkap</span>
                                @endif
                            </td>

                            <td>
                                @if ($dinas->status)
                                    <span class="adm-badge adm-badge-emerald">Aktif</span>
                                @else
                                    <span class="adm-badge adm-badge-slate">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.dinas.edit', $dinas->id) }}" class="adm-btn adm-btn-sm adm-btn-biru">Ubah</a>
                                    <x-admin.delete-button :action="route('admin.dinas.destroy', $dinas->id)"
                                        confirm="Yakin ingin menghapus dinas ini? Bidang/pendaftaran yang terhubung mungkin ikut terdampak." />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="adm-kosong">Belum ada dinas terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (isset($dinasList) && method_exists($dinasList, 'hasPages') && $dinasList->hasPages())
            <div class="adm-card-foot">{{ $dinasList->links() }}</div>
        @endif
    </x-admin.kartu>

@endsection