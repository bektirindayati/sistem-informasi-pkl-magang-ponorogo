<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TanggapiStatusDokumen;
use App\Http\Controllers\Controller;
use App\Models\PendaftaranMagang;
use App\Services\Surat\SuratSelesaiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Admin: draf Word, lihat PDF, dan status surat selesai magang. */
class SuratSelesaiAdminController extends Controller
{
    use TanggapiStatusDokumen;

    public function __construct(private SuratSelesaiService $surat)
    {
    }

    private function cari(Request $request, int $id): PendaftaranMagang
    {
        return PendaftaranMagang::untukAdmin($request->user())
            ->sudahDikirim()
            ->findOrFail($id);
    }

    public function draf(Request $request, int $id)
    {
        try {
            return $this->surat->draf($this->cari($request, $id));
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(Request $request, int $id)
    {
        return $this->surat->berkasFinal(
            $this->cari($request, $id),
            $request->boolean('unduh'),
            untukAdmin: true
        );
    }

    public function status(Request $request, int $id): RedirectResponse
    {
        $pendaftaran = $this->cari($request, $id);

        abort_unless(
            in_array($pendaftaran->status, ['diterima', 'selesai'], true),
            403,
            'Dokumen hanya untuk pendaftaran yang sudah diterima.'
        );

        $data = $request->validate([
            'status_surat_selesai' => ['required', Rule::in(['diproses', 'diterbitkan'])],
            'surat_selesai'        => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'surat_selesai.mimes' => 'Berkas harus berformat PDF.',
            'surat_selesai.max'   => 'Ukuran PDF maksimal 5 MB.',
        ]);

        $berkas     = $request->file('surat_selesai');
        $sebelumnya = $pendaftaran->suratSelesaiTerbit();   // dibaca SEBELUM disimpan

        $this->surat->simpanStatus($pendaftaran, $data['status_surat_selesai'], $berkas);

        return $this->tanggapan(
            $data['status_surat_selesai'],
            'Surat selesai magang',
            $sebelumnya,
            $berkas ? 'diunggah' : null
        );
    }
}