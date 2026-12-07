<?php

namespace App\Services;

use App\Models\Dinas;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Storage;

/** Barcode SKM yang ditampilkan ke pendaftar sebelum mengunduh sertifikat (hanya pengingat). */
class SkmService
{
    /**
     * Prioritas: gambar yang diunggah admin, lalu QR otomatis dari tautan, lalu barcode contoh.
     *
     * @return array{gambar: string, tautan: ?string, contoh: bool}|null  null = tidak ada popup
     */
    public function untuk(?Dinas $dinas): ?array
    {
        $tautan = filled($dinas?->skm_tautan) ? $dinas->skm_tautan : null;
        $gambar = filled($dinas?->skm_gambar) && Storage::disk('public')->exists($dinas->skm_gambar)
            ? asset('storage/' . $dinas->skm_gambar)
            : null;

        if ($gambar || $tautan) {
            return ['gambar' => $gambar ?? $this->qr($tautan), 'tautan' => $tautan, 'contoh' => false];
        }

        if (config('skm.contoh')) {
            $contoh = config('skm.tautan_contoh');

            return ['gambar' => $this->qr($contoh), 'tautan' => $contoh, 'contoh' => true];
        }

        return null;
    }

    /** QR dalam bentuk SVG (data URI), tidak perlu ekstensi gambar tambahan. */
    public function qr(string $isi): string
    {
        $svg = (new Writer(new ImageRenderer(new RendererStyle(320, 2), new SvgImageBackEnd())))->writeString($isi);

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}