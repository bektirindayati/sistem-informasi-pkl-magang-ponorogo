<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\RedirectResponse;

trait TanggapiStatusDokumen
{
    /**
     * Pesan setelah tombol Terbitkan / Batalkan / Unggah / Hapus ditekan.
     *
     * Form unggah dan hapus mengirim status yang sedang berlaku, jadi pesan tidak boleh
     * hanya mengikuti $status (kalau tidak, mengganti PDF pada surat yang sudah terbit
     * akan memunculkan "berhasil diterbitkan" lagi).
     *
     * @param  string       $status           status yang dikirim form ('diproses' | 'diterbitkan')
     * @param  string       $nama             nama dokumen, mis. "Surat balasan"
     * @param  bool         $sebelumnyaTerbit status terbit SEBELUM perubahan disimpan
     * @param  string|null  $aksiBerkas       'diunggah' | 'dihapus' bila request ini mengubah PDF
     */
    protected function tanggapan(
        string $status,
        string $nama,
        bool $sebelumnyaTerbit = false,
        ?string $aksiBerkas = null
    ): RedirectResponse {
        $pesan = match (true) {
            $aksiBerkas !== null
                => 'PDF ' . lcfirst($nama) . " berhasil {$aksiBerkas}.",
            $status === 'diterbitkan' && ! $sebelumnyaTerbit
                => "{$nama} berhasil diterbitkan. Pendaftar dapat mengunduhnya melalui dashboard.",
            $status === 'diproses' && $sebelumnyaTerbit
                => "{$nama} ditarik dari pendaftar dan kembali berstatus diproses.",
            default
                => "{$nama} tidak berubah.",
        };

        return back()->with('success', $pesan);
    }
}