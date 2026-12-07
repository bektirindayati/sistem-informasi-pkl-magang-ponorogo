<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Pendaftar\AdminPendaftaranRequest;
use App\Models\PendaftaranMagang;
use App\Models\User;
use App\Services\RekapPendaftar\RekapPendaftarCsv;
use App\Services\RekapPendaftar\RekapPendaftarXlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Data pendaftar: daftar per kelompok (+ pencarian nama, filter tahun),
 * rekap CSV, dan halaman detail.
 */
class PendaftarAdminController extends Controller
{
    public function index(Request $request)
    {
        $admin = $request->user();
        $tahun = $this->tahun($request);

        $dasar = fn () => PendaftaranMagang::with('anggotas:id,pendaftaran_magang_id,nama_lengkap,nim_nisn')
            ->latest()
            ->untukAdmin($admin);

        // Daftar kerja dari kartu dashboard. Angka kartu dan isi daftar memakai scope yang sama,
        // sehingga filter tahun sengaja tidak dipakai di sini.
        $filter = [
            'menunggu'   => ['Menunggu Review', 'Pengajuan baru dan revisi yang menunggu keputusan.', 'menungguReview'],
            'surat'      => ['Surat Balasan Belum Terbit', 'Pendaftar yang sudah diterima, tetapi surat balasannya belum diterbitkan.', 'suratBelumTerbit'],
            'sertifikat' => ['Selesai Magang, Sertifikat Belum Terbit', 'Magang sudah berakhir atau ditandai selesai, tetapi sertifikatnya belum diterbitkan.', 'sertifikatBelumTerbit'],
        ][$request->string('tampil')->toString()] ?? null;

        if ($filter) {
            return view('admin.pendaftar.index', [
                'filter'       => ['judul' => $filter[0], 'keterangan' => $filter[1]],
                'daftarFilter' => $dasar()->{$filter[2]}()->get(),
                'tahun'        => null,
                'daftarTahun'  => collect(),
            ]);
        }

        return view('admin.pendaftar.index', [
            'filter'          => null,
            'tahun'           => $tahun,
            'daftarTahun'     => $this->daftarTahun($admin, $tahun),
            'pemagangAktif'   => $dasar()->tahunMulai($tahun)->aktif()->get(),
            'pemagangSelesai' => $dasar()->tahunMulai($tahun)->selesai()->get(),
            'pemagangDitolak' => $dasar()->tahunMulai($tahun)->ditolak()->get(),
        ]);
    }

        /** Unduh rekap untuk tahun yang dipilih (tanpa tahun = semua tahun), format xlsx (default) atau csv. */
    public function rekap(Request $request, RekapPendaftarCsv $csv, RekapPendaftarXlsx $xlsx)
    {
        $tahun  = $this->tahun($request);
        $format = $request->string('format')->toString() === 'csv' ? 'csv' : 'xlsx';

        $query = PendaftaranMagang::query()
            ->untukAdmin($request->user())
            ->sudahDikirim()
            ->tahunMulai($tahun);

        $namaFile = 'rekap-pendaftar-' . ($tahun ?? 'semua-tahun') . '.' . $format;
        $judul    = 'Rekap Pendaftar Magang · ' . ($tahun ? "Tahun {$tahun}" : 'Semua Tahun');

        return $format === 'csv'
            ? $csv->unduh($query, $namaFile)
            : $xlsx->unduh($query, $judul, $namaFile, $request->user()->name);
    }

    public function show(AdminPendaftaranRequest $request)
    {
        return view('admin.pendaftar.show', [
            'pendaftaran' => $request->pendaftaran()->load([
                'dinas',
                'bidang',
                'anggotas',
            ]),
        ]);
    }

    /** Tahun dari query string; nilai kosong atau tidak masuk akal dianggap "semua tahun". */
    private function tahun(Request $request): ?int
    {
        $tahun = $request->integer('tahun');

        return $tahun >= 2000 && $tahun <= 2100 ? $tahun : null;
    }

    /** Tahun-tahun yang benar-benar punya data (terbaru dulu), untuk isi dropdown. */
    private function daftarTahun(User $admin, ?int $dipilih): Collection
    {
        $daftar = PendaftaranMagang::query()
            ->untukAdmin($admin)
            ->sudahDikirim()
            ->whereNotNull('tanggal_mulai')
            ->pluck('tanggal_mulai')
            ->map(fn ($tanggal) => Carbon::parse($tanggal)->year)
            ->unique();

        // Tahun dari URL yang belum punya data tetap muncul di dropdown agar pilihannya tidak "hilang".
        if ($dipilih) {
            $daftar->push($dipilih);
        }

        return $daftar->unique()->sortDesc()->values();
    }
}