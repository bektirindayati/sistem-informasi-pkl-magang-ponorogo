<?php

namespace App\Services\RekapPendaftar;

use App\Models\PendaftaranMagang;
use Generator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Sumber data tunggal rekap pendaftar: daftar kolom + baris per orang.
 * Penulis CSV dan XLSX hanya mengatur tampilan; menambah atau mengubah kolom cukup di sini.
 */
class RekapPendaftarData
{
    private const PESERTA = 'Data Peserta';
    private const DAFTAR  = 'Pendaftaran';
    private const SURAT   = 'Surat Pengantar & Proposal';
    private const TUJUAN  = 'Tujuan & Periode';
    private const DOKUMEN = 'Dokumen Resmi';

    /**
     * key => [grup, label, lebar kolom Excel, tipe]
     * tipe: teks | angka (teks berisi angka, nol di depan dipertahankan) | int | tanggal | waktu | link
     */
    public const KOLOM = [
        'no'       => [self::PESERTA, 'No', 5, 'int'],
        'nama'     => [self::PESERTA, 'Nama Lengkap', 28, 'teks'],
        'peran'    => [self::PESERTA, 'Peran', 10, 'teks'],
        'nim'      => [self::PESERTA, 'NIM / NISN', 17, 'angka'],
        'instansi' => [self::PESERTA, 'Asal Instansi', 30, 'teks'],
        'jurusan'  => [self::PESERTA, 'Jurusan', 24, 'teks'],
        'hp'       => [self::PESERTA, 'No. WhatsApp / HP', 18, 'angka'],
        'kategori' => [self::PESERTA, 'Kategori', 24, 'teks'],

        'id'       => [self::DAFTAR, 'ID', 7, 'int'],
        'jenis'    => [self::DAFTAR, 'Jenis', 11, 'teks'],
        'jumlah'   => [self::DAFTAR, 'Jumlah Peserta', 10, 'int'],
        'status'   => [self::DAFTAR, 'Status', 12, 'teks'],
        'diajukan' => [self::DAFTAR, 'Tanggal Diajukan', 18, 'waktu'],

        'nomor_surat' => [self::SURAT, 'Nomor Surat Pengantar', 28, 'teks'],
        'tgl_surat'   => [self::SURAT, 'Tanggal Surat', 14, 'tanggal'],
        'penerima'    => [self::SURAT, 'Jabatan Penerima', 28, 'teks'],
        'kota'        => [self::SURAT, 'Kota Tujuan', 16, 'teks'],
        'f_pengantar' => [self::SURAT, 'Berkas Surat Pengantar', 15, 'link'],
        'f_proposal'  => [self::SURAT, 'Berkas Proposal', 15, 'link'],

        'dinas'   => [self::TUJUAN, 'Dinas Tujuan', 30, 'teks'],
        'bidang'  => [self::TUJUAN, 'Bidang', 26, 'teks'],
        'mulai'   => [self::TUJUAN, 'Tanggal Mulai', 14, 'tanggal'],
        'selesai' => [self::TUJUAN, 'Tanggal Selesai', 14, 'tanggal'],
        'durasi'  => [self::TUJUAN, 'Durasi (Hari)', 10, 'int'],

        'st_balasan'        => [self::DOKUMEN, 'Status Surat Balasan', 17, 'teks'],
        'terbit_balasan'    => [self::DOKUMEN, 'Terbit Surat Balasan', 18, 'waktu'],
        'f_balasan'         => [self::DOKUMEN, 'Berkas Surat Balasan', 16, 'link'],
        'st_selesai'        => [self::DOKUMEN, 'Status Surat Selesai', 17, 'teks'],
        'terbit_selesai'    => [self::DOKUMEN, 'Terbit Surat Selesai', 18, 'waktu'],
        'f_selesai'         => [self::DOKUMEN, 'Berkas Surat Selesai', 16, 'link'],
        'st_sertifikat'     => [self::DOKUMEN, 'Status Sertifikat', 17, 'teks'],
        'terbit_sertifikat' => [self::DOKUMEN, 'Terbit Sertifikat', 18, 'waktu'],
        'f_sertifikat'      => [self::DOKUMEN, 'Berkas Sertifikat', 16, 'link'],
    ];

    /**
     * Baris rekap, satu per orang (mandiri = 1, kelompok = ketua + tiap anggota).
     * Nilai kolom bertipe link: array ['url' => ...] bila ada file, selain itu teks biasa.
     */
    public function baris(Builder $query): Generator
    {
        $query->with(['dinas:id,nama_dinas', 'bidang:id,nama_bidang', 'anggotas', 'sertifikatFiles'])
            ->orderBy('tanggal_mulai')
            ->orderBy('id');

        $no = 0;
        foreach ($query->lazy(200) as $pendaftaran) {
            foreach ($this->peserta($pendaftaran) as $baris) {
                yield ['no' => ++$no] + $baris;
            }
        }
    }

    private function peserta(PendaftaranMagang $p): iterable
    {
        $zona     = config('surat.zona_waktu', config('app.timezone'));
        $kelompok = $p->tipe === 'kelompok';
        $aktif    = in_array($p->status, ['diterima', 'selesai'], true);
        $berkas   = $p->sertifikatFiles->keyBy(fn ($f) => $f->anggota_pendaftaran_id ?? 'ketua');

        $balasanTerbit = $p->suratTerbit();
        $selesaiTerbit = $p->suratSelesaiTerbit();
        $sertTerbit    = $p->status_sertifikat === 'diterbitkan' && $berkas->isNotEmpty();

        $waktu = fn ($w) => $w?->clone()->timezone($zona);

        $durasi = ($p->tanggal_mulai && $p->tanggal_selesai)
            ? (int) abs(Carbon::parse($p->tanggal_mulai)->diffInDays(Carbon::parse($p->tanggal_selesai))) + 1
            : null;

        // Bagian yang sama untuk semua orang dalam satu pendaftaran.
        $umum = [
            'id'       => $p->id,
            'jenis'    => ucfirst($p->tipe),
            'jumlah'   => 1 + ($kelompok ? $p->anggotas->count() : 0),
            'status'   => ucfirst($p->status),
            'diajukan' => $p->created_at,
            'kategori' => $p->kategori,

            'tgl_surat' => $p->tanggal_surat_pengantar,
            'penerima'  => $p->jabatan_penerima,
            'kota'      => $p->kota_tujuan,

            'dinas'   => $p->dinas?->nama_dinas ?? $p->dinas_tujuan,
            'bidang'  => $p->bidang?->nama_bidang ?? $p->divisi,
            'mulai'   => $p->tanggal_mulai,
            'selesai' => $p->tanggal_selesai,
            'durasi'  => $durasi,

            // Surat balasan & surat selesai: satu surat per pendaftaran (kelompok memakai satu surat bersama).
            'st_balasan'     => $this->status($balasanTerbit, $aktif),
            'terbit_balasan' => $balasanTerbit ? $waktu($p->surat_balasan_terbit_at) : null,
            'f_balasan'      => $this->resmi(filled($p->file_surat_balasan), route('admin.surat.show', $p->id), $aktif),

            'st_selesai'     => $this->status($selesaiTerbit, $aktif),
            'terbit_selesai' => $selesaiTerbit ? $waktu($p->surat_selesai_terbit_at) : null,
            'f_selesai'      => $this->resmi(filled($p->file_surat_selesai), route('admin.surat-selesai.show', $p->id), $aktif),

            'st_sertifikat'     => $this->status($sertTerbit, $aktif),
            'terbit_sertifikat' => $sertTerbit ? $waktu($p->sertifikat_terbit_at) : null,
        ];

        // Ketua/mandiri dan anggota memakai nama kolom yang sama, jadi diperlakukan seragam.
        $orang = collect([['ketua', $kelompok ? 'Ketua' : 'Mandiri', $p]]);
        if ($kelompok) {
            $orang = $orang->concat($p->anggotas->map(fn ($a) => [$a->id, 'Anggota', $a]));
        }

        foreach ($orang as [$kunci, $peran, $d]) {
            $file = $berkas->get($kunci);

            yield $umum + [
                'nama'        => $d->nama_lengkap,
                'peran'       => $peran,
                'nim'         => $d->nim_nisn,
                'instansi'    => $d->instansi,
                'jurusan'     => $d->jurusan,
                'hp'          => $d->no_hp,
                'nomor_surat' => $d->nomor_surat_pengantar,
                'f_pengantar' => $this->publik($d->surat_pengantar),
                'f_proposal'  => $kunci === 'ketua' ? $this->publik($p->proposal) : '-',
                'f_sertifikat' => $this->resmi(
                    (bool) $file,
                    $file ? route('admin.sertifikat.show', ['id' => $p->id, 'berkas' => $file->id]) : '',
                    $aktif
                ),
            ];
        }
    }

    private function status(bool $terbit, bool $aktif): string
    {
        return $terbit ? 'Diterbitkan' : ($aktif ? 'Diproses' : 'Belum tersedia');
    }

    /** Berkas peserta (disk publik, alamat langsung). */
    private function publik(?string $path): array|string
    {
        return filled($path) ? ['url' => asset('storage/' . $path)] : '-';
    }

    /** Dokumen resmi (disk privat, dibuka lewat controller admin yang sama dengan tombol "Lihat"). */
    private function resmi(bool $ada, string $url, bool $aktif): array|string
    {
        return $ada ? ['url' => $url] : ($aktif ? 'Belum diunggah' : '-');
    }
}