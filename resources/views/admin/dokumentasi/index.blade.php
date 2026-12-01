@extends('admin.layout.app')

@section('page-title', ($editItem ?? null) ? 'Ubah Dokumentasi' : 'Kelola Dokumentasi')

@section('content')

    @php
        $isEdit = isset($editItem) && $editItem;
    @endphp

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    @if ($errors->any())
        <x-alert type="error">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    {{-- FORM TAMBAH / UBAH DOKUMENTASI --}}
    <x-admin.kartu :title="$isEdit ? 'Ubah Dokumentasi' : 'Unggah Dokumentasi Baru'"
                   :description="$isEdit
                        ? 'Ubah data kegiatan ini. Pilih foto yang ingin dihapus dan/atau tambahkan foto baru.'
                        : 'Satu kegiatan bisa memiliki beberapa foto. Dokumentasi yang diunggah akan tampil di halaman utama website.'"
                   :class="$isEdit ? 'border-blue-300 ring-2 ring-blue-100 dark:border-cyan-500/40 dark:ring-cyan-500/15' : ''">

        @if ($isEdit)
            <x-slot:actions>
                <a href="{{ route('admin.dokumentasi.index') }}" class="adm-btn adm-btn-sm adm-btn-netral">
                    &larr; Batal, Tambah Baru
                </a>
            </x-slot:actions>
        @endif

        <form action="{{ $isEdit ? route('admin.dokumentasi.update', $editItem->id) : route('admin.dokumentasi.store') }}"
              method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            {{-- INFORMASI KEGIATAN --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <x-admin.field label="Judul Kegiatan" class="md:col-span-2">
                    <input type="text" name="judul_kegiatan" required
                           placeholder="Contoh: Workshop Pengembangan Keahlian Digital"
                           value="{{ old('judul_kegiatan', $editItem->judul_kegiatan ?? '') }}"
                           class="adm-input">
                </x-admin.field>

                @if (auth()->user()->isSuperAdmin())
                    <x-admin.field label="Dinas Pemilik Dokumentasi" class="md:col-span-2">
                        @php $dinasTerpilih = old('dinas_id', $editItem->dinas_id ?? null); @endphp
                        <select name="dinas_id" required class="adm-select">
                            <option value="" disabled {{ $dinasTerpilih ? '' : 'selected' }}>Pilih dinas</option>
                            @foreach ($dinasList as $dinas)
                                <option value="{{ $dinas->id }}" {{ $dinasTerpilih == $dinas->id ? 'selected' : '' }}>
                                    {{ $dinas->nama_dinas }}
                                </option>
                            @endforeach
                        </select>
                    </x-admin.field>
                @else
                    <div class="flex items-center gap-2.5 rounded-xl border border-blue-200 bg-sky-100 px-4 py-3 text-sm text-slate-700 dark:border-slate-700 dark:bg-[#0b1a33] dark:text-slate-300 md:col-span-2">
                        <span class="h-2 w-2 shrink-0 rounded-full bg-blue-600 dark:bg-cyan-400"></span>
                        <span>
                            Dokumentasi ini otomatis tercatat untuk dinas Anda:
                            <strong class="font-bold text-slate-900 dark:text-white">{{ auth()->user()->dinas->nama_dinas ?? '-' }}</strong>
                        </span>
                    </div>
                @endif

                <x-admin.field label="Kategori">
                    <input type="text" name="kategori_badge" required
                           placeholder="Contoh: Pelatihan"
                           value="{{ old('kategori_badge', $editItem->kategori_badge ?? '') }}"
                           class="adm-input">
                </x-admin.field>

                <x-admin.field label="Tanggal Pelaksanaan">
                    <input type="date" name="tanggal_pelaksanaan" required
                           value="{{ old('tanggal_pelaksanaan', isset($editItem->tanggal_pelaksanaan) ? $editItem->tanggal_pelaksanaan->format('Y-m-d') : '') }}"
                           class="adm-input">
                </x-admin.field>

                <x-admin.field label="Tempat Pelaksanaan" class="md:col-span-2">
                    <input type="text" name="tempat_pelaksanaan" required
                           placeholder="Contoh: Dinas Kominfo Kabupaten Ponorogo"
                           value="{{ old('tempat_pelaksanaan', $editItem->tempat_pelaksanaan ?? '') }}"
                           class="adm-input">
                </x-admin.field>

            </div>

            {{-- PEMISAH SEKSI FOTO --}}
            <div class="border-t border-slate-200 pt-6 dark:border-slate-800">
                <div class="mb-4 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <p class="adm-field-label !mb-0">Foto Kegiatan</p>
                        <p class="adm-help">Setiap foto memiliki uraian masing-masing. Maksimal 10 foto, ukuran maksimal 2 MB per foto.</p>
                    </div>
                    <span id="jumlahFotoBaru"
                          class="inline-flex w-fit items-center rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700 dark:border-slate-700 dark:bg-slate-800 dark:text-cyan-300">
                        0 foto baru
                    </span>
                </div>

                <div class="space-y-5">
                    {{-- FOTO LAMA SAAT UBAH --}}
                    @if ($isEdit && $editItem->fotos->isNotEmpty())
                        <div class="space-y-3">
                            <p class="adm-label">Foto yang Sudah Tersimpan</p>

                            @foreach ($editItem->fotos as $foto)
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition dark:border-slate-800 dark:bg-slate-900/60"
                                     data-existing-photo
                                     data-photo-id="{{ $foto->id }}">
                                    <div class="grid grid-cols-1 items-start gap-4 md:grid-cols-[176px_1fr_auto]">

                                        {{-- Pratinjau foto lama --}}
                                        <div class="relative overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                                            <img src="{{ $foto->url }}" alt="Foto dokumentasi"
                                                 class="h-32 w-full object-cover md:w-44">
                                            <span class="adm-badge absolute left-2 top-2 bg-slate-900 text-white">Tersimpan</span>
                                        </div>

                                        {{-- Uraian foto lama --}}
                                        <div>
                                            <label class="adm-field-label">Uraian Foto</label>
                                            <textarea name="uraian_lama[{{ $foto->id }}]" rows="3"
                                                      placeholder="Jelaskan kegiatan yang terlihat pada foto ini..."
                                                      class="adm-textarea">{{ old("uraian_lama.{$foto->id}", $foto->uraian ?? '') }}</textarea>
                                        </div>

                                        {{-- Hapus foto: dicentang, lalu berlaku saat disimpan --}}
                                        <label class="cursor-pointer self-start md:mt-6">
                                            <input type="checkbox" name="hapus_foto[]" value="{{ $foto->id }}" class="peer sr-only">
                                            <span class="adm-btn adm-btn-sm adm-btn-netral peer-checked:hidden">Hapus</span>
                                            <span class="adm-btn adm-btn-sm adm-btn-bahaya hidden peer-checked:inline-flex">Batal Hapus</span>
                                        </label>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- FOTO BARU --}}
                    <div class="space-y-3">
                        @if ($isEdit && $editItem->fotos->isNotEmpty())
                            <p class="adm-label">Tambah Foto Baru</p>
                        @endif

                        <div id="fotoBaruContainer" class="space-y-3">
                            {{-- Item foto baru dibuat melalui JavaScript --}}
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <button type="button" id="tambahFotoBtn" class="adm-btn adm-btn-biru border-dashed">
                                + Tambah Foto
                            </button>
                            <p class="adm-help !mt-0">Maksimal 10 foto secara keseluruhan.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-slate-200 pt-5 dark:border-slate-800">
                @if ($isEdit)
                    <a href="{{ route('admin.dokumentasi.index') }}" class="adm-btn adm-btn-netral">Batal</a>
                @endif
                <button type="submit" class="adm-btn adm-btn-utama">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan dan Terbitkan' }}
                </button>
            </div>
        </form>
    </x-admin.kartu>

    {{-- DAFTAR DOKUMENTASI --}}
    <x-admin.kartu title="Daftar Dokumentasi"
                   :description="auth()->user()->isSuperAdmin()
                        ? 'Menampilkan dokumentasi dari seluruh dinas.'
                        : 'Menampilkan dokumentasi milik ' . (auth()->user()->dinas->nama_dinas ?? 'dinas Anda') . '.'">

        <div class="space-y-3">
            @forelse ($dokumentasis as $item)
                <div class="flex flex-col items-start justify-between gap-4 rounded-2xl border bg-white p-4 transition hover:border-blue-200 dark:bg-slate-900/60 dark:hover:border-slate-700 md:flex-row md:items-center
                            {{ $isEdit && $editItem->id === $item->id
                                ? 'border-blue-300 bg-blue-50 ring-2 ring-blue-100 dark:border-cyan-500/40 dark:bg-slate-900 dark:ring-cyan-500/15'
                                : 'border-slate-200 dark:border-slate-800' }}">

                    <div class="flex min-w-0 items-center gap-4">
                        @if ($item->sampul_url)
                            <div class="relative shrink-0">
                                <img src="{{ $item->sampul_url }}" alt=""
                                     class="h-20 w-20 rounded-xl border border-slate-200 object-cover dark:border-slate-800">
                                @if ($item->fotos->count() > 1)
                                    <span class="adm-badge absolute -bottom-1.5 -right-1.5 bg-slate-800 !px-2 !py-0.5 text-white dark:border dark:border-slate-700 dark:bg-slate-950">
                                        {{ $item->fotos->count() }} foto
                                    </span>
                                @endif
                            </div>
                        @else
                            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-100 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-slate-800 dark:text-slate-400">
                                Tanpa foto
                            </div>
                        @endif

                        <div class="min-w-0 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="adm-badge adm-badge-blue max-w-full truncate">{{ $item->kategori_badge }}</span>

                                @if (auth()->user()->isSuperAdmin())
                                    @if ($item->dinas)
                                        <span class="adm-badge adm-badge-slate max-w-full truncate">{{ $item->dinas->nama_dinas }}</span>
                                    @else
                                        <span class="adm-badge adm-badge-rose">Belum ada dinas</span>
                                    @endif
                                @endif
                            </div>

                            <p class="adm-strong truncate">{{ $item->judul_kegiatan }}</p>

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                                <span>Tempat: {{ $item->tempat_pelaksanaan ?: 'belum diisi' }}</span>
                                <span>
                                    Tanggal:
                                    {{ $item->tanggal_pelaksanaan
                                        ? $item->tanggal_pelaksanaan->translatedFormat('d F Y')
                                        : 'belum diisi' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2 self-end border-t border-slate-100 pt-3 dark:border-slate-800 md:self-center md:border-t-0 md:pt-0">
                        <a href="{{ route('dokumentasi.show', $item->id) }}" target="_blank" rel="noopener"
                           class="adm-btn adm-btn-sm adm-btn-netral">Lihat</a>
                        <a href="{{ route('admin.dokumentasi.edit', $item->id) }}"
                           class="adm-btn adm-btn-sm adm-btn-biru">Ubah</a>
                        <x-admin.delete-button
                            :action="route('admin.dokumentasi.destroy', $item->id)"
                            confirm="Apakah Anda yakin ingin menghapus dokumentasi kegiatan ini beserta seluruh fotonya?" />
                    </div>
                </div>
            @empty
                <p class="adm-kosong">Belum ada data dokumentasi kegiatan yang diunggah.</p>
            @endforelse
        </div>

        @if (method_exists($dokumentasis, 'hasPages') && $dokumentasis->hasPages())
            <div class="pt-4">{{ $dokumentasis->links() }}</div>
        @endif
    </x-admin.kartu>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('fotoBaruContainer');
    const tambahBtn = document.getElementById('tambahFotoBtn');
    const jumlahLabel = document.getElementById('jumlahFotoBaru');

    if (!container || !tambahBtn) {
        return;
    }

    const MAX_FOTO = 10;

    function jumlahFotoLamaTersisa() {
        return document.querySelectorAll(
            '[data-existing-photo]:not(:has(input[name="hapus_foto[]"]:checked))'
        ).length;
    }

    function updateJumlah() {
        const jumlahBaru = container.querySelectorAll('[data-new-photo]').length;
        const jumlahLama = jumlahFotoLamaTersisa();
        const total = jumlahLama + jumlahBaru;

        jumlahLabel.textContent = `${jumlahBaru} foto baru (${total}/${MAX_FOTO})`;

        tambahBtn.disabled = total >= MAX_FOTO;
    }

    function buatFotoBaru() {
        const item = document.createElement('div');

        item.setAttribute('data-new-photo', '');

        item.className = 'rounded-2xl border border-blue-200 bg-sky-100 p-4 dark:border-slate-700 dark:bg-[#0b1a33]';

        item.innerHTML = `
            <div class="grid grid-cols-1 items-start gap-4 md:grid-cols-[176px_1fr_auto]">

                <div>
                    <div class="preview-wrapper relative hidden overflow-hidden rounded-xl border border-blue-200 bg-white dark:border-slate-700 dark:bg-slate-900">
                        <img src="" alt="Pratinjau foto"
                             class="h-32 w-full object-cover md:w-44">

                        <span class="adm-badge absolute left-2 top-2 bg-blue-600 text-white">Foto baru</span>
                    </div>

                    <div class="empty-preview flex h-32 w-full flex-col items-center justify-center gap-1 rounded-xl border border-dashed
                                border-blue-200 bg-white px-3 text-center text-xs text-slate-500
                                dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400 md:w-44">
                        <span class="font-semibold text-slate-600 dark:text-slate-300">Pratinjau Foto</span>
                        <span class="text-[11px]">Belum ada file dipilih</span>
                    </div>
                </div>

                <div class="space-y-3.5">

                    <div>
                        <label class="adm-field-label">Pilih Foto</label>

                        <input type="file" name="foto[]"
                               accept="image/jpeg,image/png,image/webp" required
                               class="foto-input adm-input cursor-pointer bg-white p-1 text-slate-600 dark:bg-slate-900 dark:text-slate-300
                                      file:mr-3 file:h-full file:rounded-md file:border-0 file:bg-blue-100 file:px-3
                                      file:text-xs file:font-semibold file:text-blue-700
                                      dark:file:bg-slate-800 dark:file:text-cyan-300">

                        <p class="adm-help">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    </div>

                    <div>
                        <label class="adm-field-label">Uraian Foto</label>

                        <textarea name="uraian[]" rows="3" required
                                  placeholder="Jelaskan kegiatan yang terlihat pada foto ini..."
                                  class="adm-textarea bg-white dark:bg-slate-900"></textarea>
                    </div>

                </div>

                <button type="button" class="hapus-foto-baru adm-btn adm-btn-sm adm-btn-bahaya self-start md:mt-6" title="Hapus foto ini">
                    Hapus
                </button>

            </div>
        `;

        const fileInput = item.querySelector('.foto-input');
        const previewWrapper = item.querySelector('.preview-wrapper');
        const previewImage = item.querySelector('.preview-wrapper img');
        const emptyPreview = item.querySelector('.empty-preview');
        const hapusBtn = item.querySelector('.hapus-foto-baru');

        fileInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                previewWrapper.classList.add('hidden');
                emptyPreview.classList.remove('hidden');
                previewImage.src = '';
                return;
            }

            if (!file.type.startsWith('image/')) {
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                previewImage.src = event.target.result;
                previewWrapper.classList.remove('hidden');
                emptyPreview.classList.add('hidden');
            };

            reader.readAsDataURL(file);
        });

        hapusBtn.addEventListener('click', function () {
            item.remove();
            updateJumlah();
        });

        container.appendChild(item);

        updateJumlah();
    }

    tambahBtn.addEventListener('click', function () {
        const jumlahLama = jumlahFotoLamaTersisa();
        const jumlahBaru = container.querySelectorAll('[data-new-photo]').length;

        if (jumlahLama + jumlahBaru >= MAX_FOTO) {
            return;
        }

        buatFotoBaru();
    });

    document.addEventListener('change', function (event) {
        if (event.target.matches('input[name="hapus_foto[]"]')) {
            updateJumlah();
        }
    });

    @if (!$isEdit)
        buatFotoBaru();
    @endif

    updateJumlah();
});
</script>
@endpush