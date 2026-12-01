{{-- resources/views/components/admin/status-verifikasi.blade.php --}}
@props(['pendaftaran'])

@php
    $p = $pendaftaran;

    $pilihan = [
        'pending'  => 'Menunggu Verifikasi',
        'revisi'   => 'Perlu Revisi',
        'diterima' => 'Diterima',
        'ditolak'  => 'Ditolak',
    ];

    if (in_array($p->status, ['diterima', 'selesai'], true)) {
        $pilihan['selesai'] = 'Magang Selesai';
    }

    $bisaUbah  = array_key_exists($p->status, $pilihan);
    $adaTerbit = $p->suratTerbit() || $p->suratSelesaiTerbit() || $p->sertifikatTerbit();

    $aksen = [
        'pending' => 'border-l-amber-500', 'revisi' => 'border-l-orange-500', 'diterima' => 'border-l-emerald-500',
        'ditolak' => 'border-l-rose-500', 'selesai' => 'border-l-cyan-500',
    ][$p->status] ?? 'border-l-slate-300';
@endphp

<div class="border-l-4 {{ $aksen }} pl-4 py-4">
    @if ($bisaUbah)
        <form action="{{ route('admin.verifikasi.update', $p->id) }}" method="POST"
              class="flex flex-wrap items-center gap-x-4 gap-y-3"
              @if ($adaTerbit)
                  onsubmit="return this.status.value === '{{ $p->status }}' || confirm('Mengubah status dapat menarik surat atau sertifikat yang sudah diterbitkan dari pendaftar. Lanjutkan?')"
              @endif>
            @csrf
            @method('PUT')

            <div class="min-w-0 flex-1 basis-56">
                <p class="text-base font-semibold text-slate-800 dark:text-slate-100">Status Verifikasi</p>
                <p class="adm-muted">Keputusan atas pendaftaran ini</p>
            </div>

            <div class="flex items-center justify-end gap-2">
                <select name="status" id="statusVerifikasi" class="adm-select w-48">
                    @foreach ($pilihan as $nilai => $teks)
                        <option value="{{ $nilai }}" @selected(old('status', $p->status) === $nilai)>{{ $teks }}</option>
                    @endforeach
                </select>

                <button type="submit" class="adm-btn adm-btn-utama">Simpan</button>
            </div>

            @foreach (['revisi'  => ['alasanRevisi', 'alasan_revisi', 'Tulis alasan revisi (wajib)'],
                       'ditolak' => ['alasanTolak', 'alasan_penolakan', 'Tulis alasan penolakan (wajib)']] as $nilai => [$id, $nama, $contoh])
                <div class="hidden basis-full" id="{{ $id }}">
                    <textarea name="{{ $nama }}" rows="3" class="adm-textarea" placeholder="{{ $contoh }}">{{ old($nama, $p->{$nama}) }}</textarea>
                    @error($nama)<p class="adm-error">{{ $message }}</p>@enderror
                </div>
            @endforeach

            @error('status')<p class="adm-error basis-full">{{ $message }}</p>@enderror
        </form>

        <script>
            (() => {
                const pilih  = document.getElementById('statusVerifikasi');
                const alasan = { revisi: document.getElementById('alasanRevisi'), ditolak: document.getElementById('alasanTolak') };
                const tampil = () => Object.entries(alasan)
                    .forEach(([nilai, el]) => el.classList.toggle('hidden', pilih.value !== nilai));

                pilih.addEventListener('change', tampil);
                tampil();
            })();
        </script>
    @else
        <p class="adm-muted">Status pendaftaran ini tidak dapat diubah dari halaman ini.</p>
    @endif
</div>