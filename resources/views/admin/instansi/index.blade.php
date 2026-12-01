@extends('admin.layout.app')

@section('page-title', 'Kelola Instansi/Bidang')

@section('content')

    @php
        $super  = Auth::user()->isSuperAdmin();
        $jumlah = (isset($bidangs) && method_exists($bidangs, 'total')) ? $bidangs->total() : count($bidangs ?? []);
    @endphp

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    {{-- TAMBAH BIDANG --}}
    <x-admin.kartu title="Tambah Bidang Baru" description="Bidang menjadi pilihan tujuan magang pada pendaftaran.">
        <form action="{{ route('admin.instansi.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                {{-- Dropdown dinas hanya untuk super admin; admin dinas otomatis dikunci ke dinasnya sendiri oleh server --}}
                @if ($super)
                    <div>
                        <label for="dinas_id" class="adm-field-label">Dinas Pemilik Bidang</label>
                        <select id="dinas_id" name="dinas_id" required
                                class="adm-select {{ $errors->has('dinas_id') ? '!border-rose-500' : '' }}">
                            <option value="" disabled {{ old('dinas_id') ? '' : 'selected' }}>Pilih dinas</option>
                            @foreach ($dinasList as $dinas)
                                <option value="{{ $dinas->id }}" {{ old('dinas_id') == $dinas->id ? 'selected' : '' }}>
                                    {{ $dinas->nama_dinas }}
                                </option>
                            @endforeach
                        </select>
                        @error('dinas_id') <p class="adm-error">{{ $message }}</p> @enderror
                    </div>
                @else
                    <div class="flex items-center gap-2.5 rounded-xl border border-blue-200 bg-sky-100 px-4 py-3 text-sm text-slate-700 dark:border-slate-700 dark:bg-[#0b1a33] dark:text-slate-300 md:col-span-2">
                        <span class="h-2 w-2 shrink-0 rounded-full bg-blue-600 dark:bg-cyan-400"></span>
                        <span>
                            Bidang ini otomatis ditambahkan untuk dinas Anda:
                            <strong class="font-bold text-slate-900 dark:text-white">{{ Auth::user()->dinas->nama_dinas ?? '-' }}</strong>
                        </span>
                    </div>
                @endif

                <div class="{{ $super ? '' : 'md:col-span-2' }}">
                    <label for="nama_bidang" class="adm-field-label">Nama Bidang</label>
                    <input id="nama_bidang" type="text" name="nama_bidang" value="{{ old('nama_bidang') }}" required
                           placeholder="Contoh: Bidang E-Government"
                           class="adm-input {{ $errors->has('nama_bidang') ? '!border-rose-500' : '' }}">
                    @error('nama_bidang') <p class="adm-error">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="deskripsi" class="adm-field-label">
                        Deskripsi <span class="font-normal text-slate-500 dark:text-slate-400">(opsional)</span>
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="2" placeholder="Deskripsi singkat bidang"
                              class="adm-textarea">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end border-t border-slate-200 pt-5 dark:border-slate-800">
                <button type="submit" class="adm-btn adm-btn-utama">Simpan Bidang</button>
            </div>
        </form>
    </x-admin.kartu>

    {{-- DAFTAR BIDANG --}}
    <x-admin.kartu title="Daftar Bidang" description="Bidang tujuan magang untuk setiap dinas." flush>
        <x-slot:actions>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700 dark:border-slate-700 dark:bg-slate-800 dark:text-cyan-300">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-cyan-400"></span>
                {{ $jumlah }} bidang
            </span>
        </x-slot:actions>

        <div class="overflow-x-auto">
            <table class="adm-table min-w-[700px]">
                <thead>
                    <tr>
                        <th class="w-14 text-center">No</th>
                        <th>Dinas</th>
                        <th>Nama Bidang</th>
                        <th>Deskripsi</th>
                        <th class="w-24 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bidangs ?? [] as $index => $bidang)
                        <tr class="align-top transition-colors hover:bg-slate-50 dark:hover:bg-slate-900/40">
                            <td class="text-center font-medium text-slate-500 dark:text-slate-400">
                                {{ method_exists($bidangs, 'firstItem') ? $bidangs->firstItem() + $index : $index + 1 }}
                            </td>

                            <td>
                                @if ($bidang->dinas)
                                    <span class="adm-badge adm-badge-blue">{{ $bidang->dinas->nama_dinas }}</span>
                                @else
                                    <span class="adm-badge adm-badge-rose">Belum ada dinas</span>
                                @endif
                            </td>

                            <td>
                                <p class="adm-strong">{{ $bidang->nama_bidang }}</p>
                            </td>

                            <td class="max-w-sm leading-relaxed text-slate-600 dark:text-slate-300">
                                {{ $bidang->deskripsi ?: '-' }}
                            </td>

                            <td>
                                <div class="flex justify-end">
                                    <x-admin.delete-button :action="route('admin.instansi.destroy', $bidang->id)" confirm="Yakin ingin menghapus bidang ini?" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="adm-kosong">Belum ada bidang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (isset($bidangs) && method_exists($bidangs, 'hasPages') && $bidangs->hasPages())
            <div class="adm-card-foot">{{ $bidangs->links() }}</div>
        @endif
    </x-admin.kartu>

@endsection