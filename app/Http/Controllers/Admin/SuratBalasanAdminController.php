<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TanggapiStatusDokumen;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SuratBalasan\AksesSuratBalasanRequest;
use App\Http\Requests\Admin\SuratBalasan\UnggahSuratBalasanRequest;
use App\Services\Surat\SuratBalasanService;
use Illuminate\Http\RedirectResponse;

/** Admin: draf Word, lihat PDF, dan status surat balasan. */
class SuratBalasanAdminController extends Controller
{
    use TanggapiStatusDokumen;

    public function __construct(private SuratBalasanService $surat)
    {
    }

    public function draf(AksesSuratBalasanRequest $request)
    {
        return $this->surat->draf($request->pendaftaran());
    }

    public function show(AksesSuratBalasanRequest $request)
    {
        return $this->surat->berkasFinal(
            $request->pendaftaran(),
            $request->boolean('unduh'),
            untukAdmin: true
        );
    }

    public function status(UnggahSuratBalasanRequest $request): RedirectResponse
    {
        $pendaftaran = $request->pendaftaran();
        $status      = $request->validated('status_surat');
        $berkas      = $request->file('surat_balasan');
        $sebelumnya  = $pendaftaran->suratTerbit();   // dibaca SEBELUM disimpan

        $this->surat->simpanStatus($pendaftaran, $status, $berkas);

        return $this->tanggapan($status, 'Surat balasan', $sebelumnya, $berkas ? 'diunggah' : null);
    }
}