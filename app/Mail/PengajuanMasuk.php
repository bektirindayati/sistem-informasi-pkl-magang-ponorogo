<?php

namespace App\Mail;

use App\Models\PendaftaranMagang;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

/** Pemberitahuan ke admin dinas: ada pengajuan magang/PKL yang masuk dan perlu diperiksa. */
class PengajuanMasuk extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public PendaftaranMagang $p,
        public string $namaAdmin,
        public bool $ulang = false,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->ulang
                ? "Pengajuan diperbarui: {$this->p->nama_lengkap}"
                : "Pendaftar baru: {$this->p->nama_lengkap} ({$this->p->instansi})",
        );
    }

    public function content(): Content
    {
        $tgl   = fn ($d) => $d ? Carbon::parse($d)->translatedFormat('d M Y') : null;
        $mulai = $tgl($this->p->tanggal_mulai);
        $akhir = $tgl($this->p->tanggal_selesai);

        return new Content(
            markdown: 'emails.pengajuan-masuk',
            with: [
                'periode' => ($mulai || $akhir) ? ($mulai ?? '-') . ' – ' . ($akhir ?? '-') : '-',
                // from=verifikasi membuat sidebar admin menyorot "Verifikasi Berkas".
                'url'     => route('admin.pendaftar.show', ['id' => $this->p->id, 'from' => 'verifikasi']),
            ],
        );
    }
}