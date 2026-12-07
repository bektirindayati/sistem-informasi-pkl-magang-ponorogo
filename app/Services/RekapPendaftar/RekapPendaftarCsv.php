<?php

namespace App\Services\RekapPendaftar;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Rekap pendaftar sebagai CSV (UTF-8 dengan BOM, pemisah titik koma untuk Excel Indonesia). */
class RekapPendaftarCsv
{
    private const PEMISAH = ';';

    public function __construct(private RekapPendaftarData $data)
    {
    }

    public function unduh(Builder $query, string $namaFile): StreamedResponse
    {
        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");   // BOM supaya Excel membaca UTF-8 dengan benar

            fputcsv($out, array_column(RekapPendaftarData::KOLOM, 1), self::PEMISAH, '"', '');

            foreach ($this->data->baris($query) as $baris) {
                $sel = [];
                foreach (RekapPendaftarData::KOLOM as $kunci => [, , , $tipe]) {
                    $sel[] = $this->sel($baris[$kunci] ?? null, $tipe);
                }
                fputcsv($out, $sel, self::PEMISAH, '"', '');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function sel(mixed $nilai, string $tipe): string|int
    {
        if ($nilai === null || $nilai === '') {
            return '';
        }

        return match ($tipe) {
            'int'     => (int) $nilai,
            'tanggal' => Carbon::parse($nilai)->format('Y-m-d'),
            'waktu'   => Carbon::parse($nilai)->format('Y-m-d H:i'),
            'angka'   => $this->angka((string) $nilai),
            // HYPERLINK satu argumen: tidak bergantung pada pemisah rumus di pengaturan bahasa Excel.
            'link'    => is_array($nilai)
                ? '=HYPERLINK("' . str_replace('"', '%22', $nilai['url']) . '")'
                : $this->aman((string) $nilai),
            default   => $this->aman((string) $nilai),
        };
    }

    /** Nomor telepon/NIM ditulis sebagai teks supaya angka 0 di depan tidak hilang di Excel. */
    private function angka(string $nilai): string
    {
        return preg_match('/^\+?[\d\s().-]+$/', $nilai) ? '="' . $nilai . '"' : $this->aman($nilai);
    }

    /** Cegah CSV injection: isi dari input pengguna tidak boleh terbaca sebagai rumus. */
    private function aman(string $nilai): string
    {
        return preg_match('/^[=+\-@\t\r]/', $nilai) ? "'" . $nilai : $nilai;
    }
}