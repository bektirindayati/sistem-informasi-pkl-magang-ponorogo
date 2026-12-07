@extends('admin.layout.app')

@section('page-title', 'Barcode SKM')

@section('content')

    @php
        $skm = $dinas ? app(\App\Services\SkmService::class)->untuk($dinas) : null;
    @endphp

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
        <x-admin.tab-pengaturan />

    {{-- Super admin memilih dinas dulu --}}
    @if ($daftarDinas->isNotEmpty())
        <form method="GET" action="{{ route('admin.skm.index') }}" class="adm-card flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center md:px-6">
            <label for="dinas" class="adm-label sm:w-40">Pilih dinas</label>
            <select id="dinas" name="dinas" onchange="this.form.submit()" class="adm-input sm:max-w-md">
                <option value="">— Pilih dinas —</option>
                @foreach ($daftarDinas as $d)
                    <option value="{{ $d->id }}" @selected($dinas?->id === $d->id)>{{ $d->nama_dinas }}</option>
                @endforeach
            </select>
        </form>
    @endif

    @if ($dinas)
        <x-admin.kartu title="Barcode SKM · {{ $dinas->nama_dinas }}"
                       description="Barcode ini muncul sebagai pengingat saat pendaftar mengunduh sertifikat.">

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-[1fr_300px]">

                {{-- FORM --}}
                <form method="POST" action="{{ route('admin.skm.update') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')
                    @if ($daftarDinas->isNotEmpty())
                        <input type="hidden" name="dinas" value="{{ $dinas->id }}">
                    @endif

                    <div>
                        <label for="skm_tautan" class="adm-label">Tautan form SKM</label>
                        <input type="url" id="skm_tautan" name="skm_tautan" value="{{ old('skm_tautan', $dinas->skm_tautan) }}"
                               placeholder="https://forms.gle/..." class="adm-input mt-1">
                        <p class="adm-muted mt-1 text-xs">
                            Disarankan diisi supaya peserta yang membuka lewat HP bisa langsung membuka formnya.
                            Bila gambar barcode tidak diunggah, barcode dibuat otomatis dari tautan ini.
                        </p>
                        @error('skm_tautan')<p class="mt-1 text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="skm_gambar" class="adm-label">Gambar barcode (opsional)</label>
                        <input type="file" id="skm_gambar" name="skm_gambar" accept="image/png,image/jpeg,image/webp"
                               class="mt-1 block w-full text-sm text-slate-600 dark:text-slate-300
                                      file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3.5 file:py-2 file:text-sm file:font-semibold file:text-slate-700
                                      hover:file:bg-slate-200 dark:file:bg-slate-800 dark:file:text-slate-200 dark:hover:file:bg-slate-700">
                        <p class="adm-muted mt-1 text-xs">PNG, JPG, atau WEBP, maksimal 2 MB. Mengunggah gambar baru akan menggantikan yang lama.</p>
                        @error('skm_gambar')<p class="mt-1 text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit"
                            class="inline-flex h-10 items-center justify-center rounded-xl bg-cyan-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-700
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 focus-visible:ring-offset-2
                                   dark:bg-cyan-500 dark:text-slate-950 dark:hover:bg-cyan-400 dark:focus-visible:ring-offset-slate-900">
                        Simpan
                    </button>
                </form>

                {{-- PRATINJAU: persis yang dilihat pendaftar --}}
                <div>
                    <p class="adm-label">Tampilan di pendaftar</p>

                    @if ($skm)
                        <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50/60 p-4 text-center dark:border-slate-700 dark:bg-slate-800/40">
                            <div class="mx-auto w-44 rounded-lg border border-slate-200 bg-white p-2">
                                <img src="{{ $skm['gambar'] }}" alt="Pratinjau barcode SKM" class="h-auto w-full">
                            </div>

                            @if ($skm['contoh'])
                                <p class="mt-3 text-xs font-medium text-amber-700 dark:text-amber-300">Barcode contoh, belum ada yang Anda isi.</p>
                            @elseif ($skm['tautan'])
                                <p class="mt-3 truncate text-xs text-slate-500 dark:text-slate-400" title="{{ $skm['tautan'] }}">{{ $skm['tautan'] }}</p>
                            @endif
                        </div>
                    @else
                        <p class="adm-muted mt-2 text-sm">Belum ada barcode. Popup SKM tidak akan muncul untuk pendaftar.</p>
                    @endif

                    @if ($dinas->skm_gambar)
                        <form method="POST" action="{{ route('admin.skm.hapus-gambar') }}" class="mt-3"
                              onsubmit="return confirm('Hapus gambar barcode yang diunggah?')">
                            @csrf
                            @method('DELETE')
                            @if ($daftarDinas->isNotEmpty())
                                <input type="hidden" name="dinas" value="{{ $dinas->id }}">
                            @endif
                            <button type="submit" class="adm-btn adm-btn-sm adm-btn-netral w-full">Hapus gambar yang diunggah</button>
                        </form>
                    @endif
                </div>
            </div>
        </x-admin.kartu>
    @elseif ($daftarDinas->isEmpty())
        <x-admin.kartu title="Barcode SKM">
            <p class="adm-muted">Akun Anda belum terhubung ke dinas, jadi barcode SKM belum bisa diatur.</p>
        </x-admin.kartu>
    @endif

@endsection