<?php

namespace App\Services;

use App\Mail\NotifikasiPendaftaran;
use App\Mail\PengajuanMasuk;
use App\Models\PendaftaranMagang;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Menjadwalkan email lewat antrean. Nilai true/jumlah berarti email berhasil dijadwalkan,
 * bukan sudah terkirim.
 *
 * Email ke pendaftar hanya pemberitahuan "diterima". Dokumen (surat balasan, surat selesai,
 * sertifikat) diterbitkan lewat sistem tanpa email. Email ke admin dinas dikirim saat ada
 * pengajuan masuk.
 */
class PendaftaranNotifier
{
    public function diterima(PendaftaranMagang $p): bool
    {
        return $this->jadwalkan($p, new NotifikasiPendaftaran($p));
    }

    /**
     * Memberi tahu admin dinas tujuan bahwa ada pengajuan yang perlu diperiksa.
     * Mengembalikan jumlah email yang berhasil dijadwalkan.
     */
    public function pengajuanMasuk(PendaftaranMagang $p, bool $ulang = false): int
    {
        if (blank($p->dinas_id)) {
            return 0;
        }

        $penerima = User::query()
            ->where('dinas_id', $p->dinas_id)
            // Admin dikenali dari kolom role atau peran Spatie (super admin tidak ikut).
            ->where(fn ($q) => $q->where('role', 'admin')
                ->orWhereHas('roles', fn ($r) => $r->where('name', 'admin')))
            ->where(fn ($q) => $q->whereNull('status_akun')->orWhere('status_akun', User::STATUS_AKTIF))
            ->whereNotNull('email')
            ->get(['id', 'name', 'email']);

        if ($penerima->isEmpty()) {
            Log::warning('Tidak ada admin dinas beremail aktif untuk menerima notifikasi pengajuan.', [
                'pendaftaran_id' => $p->id,
                'dinas_id'       => $p->dinas_id,
            ]);

            return 0;
        }

        $p->loadMissing(['dinas', 'bidang', 'anggotas']);

        $terjadwal = 0;

        foreach ($penerima as $admin) {
            try {
                Mail::to($admin->email)->send(new PengajuanMasuk($p, $admin->name ?: 'Admin', $ulang));
                $terjadwal++;
            } catch (\Throwable $e) {
                report($e);   // gagal kirim ke satu admin tidak boleh mengganggu pendaftar
            }
        }

        return $terjadwal;
    }

    private function jadwalkan(PendaftaranMagang $p, Mailable $surel): bool
    {
        $email = $p->user?->email;

        if (blank($email)) {
            return false;
        }

        try {
            Mail::to($email)->send($surel);   // Mailable ShouldQueue otomatis masuk antrean

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}