<?php

namespace App\Services\RekapPendaftar;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Rekap pendaftar sebagai file Excel: sheet "Rekap Pendaftar" dan sheet "Ringkasan". */
class RekapPendaftarXlsx
{
    private const BARIS_DATA = 5;   // baris 1 judul, 2 keterangan, 3 grup kolom, 4 judul kolom

    private const WARNA_GRUP   = '164E63';
    private const WARNA_KEPALA = '0E7490';
    private const WARNA_BAND   = 'F1F5F9';
    private const WARNA_GARIS  = 'E2E8F0';

    public function __construct(private RekapPendaftarData $data)
    {
    }

    public function unduh(Builder $query, string $judul, string $namaFile, ?string $pembuat): StreamedResponse
    {
        $buku = new Spreadsheet();
        $buku->getProperties()->setCreator('SIMANTARA')->setTitle($judul);

        $ringkas = $this->isiRekap($buku->getActiveSheet(), $query, $judul);
        $this->isiRingkasan($buku->createSheet(), $ringkas, $judul, $pembuat);
        $buku->setActiveSheetIndex(0);

        return response()->streamDownload(
            fn () => (new Xlsx($buku))->save('php://output'),
            $namaFile,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    /** Mengisi sheet utama dan mengembalikan angka untuk sheet ringkasan. */
    private function isiRekap(Worksheet $s, Builder $query, string $judul): array
    {
        $s->setTitle('Rekap Pendaftar');
        $s->setShowGridlines(false);

        $kolom = RekapPendaftarData::KOLOM;
        $kunci = array_keys($kolom);
        $akhir = Coordinate::stringFromColumnIndex(count($kunci));
        $zona  = config('surat.zona_waktu', config('app.timezone'));

        // Judul dan keterangan
        $s->setCellValue('A1', $judul);
        $s->getStyle('A1')->getFont()->setBold(true)->setSize(15)->getColor()->setRGB('0F172A');
        $s->setCellValue('A2', 'Dibuat ' . now()->timezone($zona)->translatedFormat('d F Y, H:i') . ' · baris per orang (kelompok = ketua + anggota)');
        $s->getStyle('A2')->getFont()->setSize(10)->getColor()->setRGB('64748B');
        $s->getRowDimension(1)->setRowHeight(26);

        // Baris grup kolom (digabung per kelompok kolom)
        $grup = [];
        foreach ($kunci as $i => $k) {
            $nama = $kolom[$k][0];
            if ($grup && end($grup)['nama'] === $nama) {
                $grup[array_key_last($grup)]['akhir'] = $i + 1;
            } else {
                $grup[] = ['nama' => $nama, 'awal' => $i + 1, 'akhir' => $i + 1];
            }
        }
        foreach ($grup as $g) {
            $a = Coordinate::stringFromColumnIndex($g['awal']) . '3';
            $b = Coordinate::stringFromColumnIndex($g['akhir']) . '3';
            $s->setCellValue($a, $g['nama']);
            if ($g['awal'] !== $g['akhir']) {
                $s->mergeCells("{$a}:{$b}");
            }
        }
        $s->getStyle("A3:{$akhir}3")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::WARNA_GRUP]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ]);
        $s->getRowDimension(3)->setRowHeight(22);

        // Baris judul kolom + lebar kolom
        foreach ($kunci as $i => $k) {
            $huruf = Coordinate::stringFromColumnIndex($i + 1);
            $s->setCellValue("{$huruf}4", $kolom[$k][1]);
            $s->getColumnDimension($huruf)->setWidth($kolom[$k][2]);
        }
        $s->getStyle("A4:{$akhir}4")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::WARNA_KEPALA]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ]);
        $s->getRowDimension(4)->setRowHeight(32);

        // Data
        $ring = ['pengajuan' => 0, 'peserta' => 0, 'jenis' => [], 'status' => [], 'balasan' => 0, 'selesai' => 0, 'sertifikat' => 0, 'pdf_sertifikat' => 0];
        $r = self::BARIS_DATA;
        $band = false;
        $idSebelumnya = null;

        foreach ($this->data->baris($query) as $baris) {
            if ($baris['id'] !== $idSebelumnya) {   // ganti warna latar tiap pendaftaran baru
                $band = ! $band;
                $idSebelumnya = $baris['id'];
            }

            foreach ($kunci as $i => $k) {
                $this->tulisSel($s, Coordinate::stringFromColumnIndex($i + 1) . $r, $baris[$k] ?? null, $kolom[$k][3]);
            }

            $s->getStyle("A{$r}:{$akhir}{$r}")->applyFromArray([
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::WARNA_GARIS]]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ] + ($band ? ['fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::WARNA_BAND]]] : []));

            // Hitungan untuk sheet ringkasan (satu pengajuan = satu baris ketua/mandiri)
            $ring['peserta']++;
            if (is_array($baris['f_sertifikat'])) {
                $ring['pdf_sertifikat']++;
            }
            if ($baris['peran'] !== 'Anggota') {
                $ring['pengajuan']++;
                $ring['jenis'][$baris['jenis']]   = ($ring['jenis'][$baris['jenis']] ?? 0) + 1;
                $ring['status'][$baris['status']] = ($ring['status'][$baris['status']] ?? 0) + 1;
                $ring['balasan']    += $baris['st_balasan'] === 'Diterbitkan' ? 1 : 0;
                $ring['selesai']    += $baris['st_selesai'] === 'Diterbitkan' ? 1 : 0;
                $ring['sertifikat'] += $baris['st_sertifikat'] === 'Diterbitkan' ? 1 : 0;
            }

            $r++;
        }

        $terakhir = max($r - 1, self::BARIS_DATA - 1);

        if ($ring['peserta'] === 0) {
            $s->setCellValue('A' . self::BARIS_DATA, 'Tidak ada data untuk periode ini.');
            $s->getStyle('A' . self::BARIS_DATA)->getFont()->setItalic(true)->getColor()->setRGB('64748B');
        } else {
            // Kolom pendek dan tautan rata tengah
            foreach ($kunci as $i => $k) {
                if (in_array($kolom[$k][3], ['int', 'tanggal', 'waktu', 'link'], true) || in_array($k, ['peran', 'jenis', 'status'], true)) {
                    $h = Coordinate::stringFromColumnIndex($i + 1);
                    $s->getStyle("{$h}" . self::BARIS_DATA . ":{$h}{$terakhir}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            }
        }

        $s->setAutoFilter("A4:{$akhir}{$terakhir}");
        $s->freezePane('C' . self::BARIS_DATA);   // judul + kolom No & Nama tetap terlihat saat menggulir

        $s->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setFitToPage(true)
            ->setFitToWidth(1)
            ->setFitToHeight(0)
            ->setRowsToRepeatAtTopByStartAndEnd(3, 4);

        return $ring;
    }

    private function tulisSel(Worksheet $s, string $alamat, mixed $nilai, string $tipe): void
    {
        if ($nilai === null || $nilai === '') {
            return;
        }

        if ($tipe === 'int') {
            $s->setCellValueExplicit($alamat, (int) $nilai, DataType::TYPE_NUMERIC);
        } elseif ($tipe === 'tanggal' || $tipe === 'waktu') {
            $s->setCellValue($alamat, Date::PHPToExcel($tipe === 'tanggal' ? Carbon::parse($nilai)->startOfDay() : Carbon::parse($nilai)));
            $s->getStyle($alamat)->getNumberFormat()->setFormatCode($tipe === 'tanggal' ? 'dd/mm/yyyy' : 'dd/mm/yyyy hh:mm');
        } elseif ($tipe === 'link' && is_array($nilai)) {
            $s->setCellValueExplicit($alamat, 'Lihat', DataType::TYPE_STRING);
            $s->getCell($alamat)->getHyperlink()->setUrl($nilai['url']);
            $s->getStyle($alamat)->getFont()->setUnderline(Font::UNDERLINE_SINGLE)->getColor()->setRGB('0563C1');
        } else {
            // Selalu sebagai teks: isi dari input pengguna tidak boleh terbaca sebagai rumus.
            $s->setCellValueExplicit($alamat, (string) $nilai, DataType::TYPE_STRING);
        }
    }

    private function isiRingkasan(Worksheet $s, array $r, string $judul, ?string $pembuat): void
    {
        $s->setTitle('Ringkasan');
        $s->setShowGridlines(false);
        $s->getColumnDimension('A')->setWidth(44);
        $s->getColumnDimension('B')->setWidth(20);

        $s->setCellValue('A1', $judul);
        $s->getStyle('A1')->getFont()->setBold(true)->setSize(15)->getColor()->setRGB('0F172A');
        $s->getRowDimension(1)->setRowHeight(26);

        $zona = config('surat.zona_waktu', config('app.timezone'));

        $isi = [
            ['#', 'Informasi'],
            ['Dibuat pada', now()->timezone($zona)->translatedFormat('d F Y, H:i')],
            ['Dibuat oleh', $pembuat ?: '-'],
            ['#', 'Jumlah'],
            ['Total pengajuan', $r['pengajuan']],
            ['Total peserta (ketua + anggota)', $r['peserta']],
            ['#', 'Jenis pendaftaran (pengajuan)'],
            ['Mandiri', $r['jenis']['Mandiri'] ?? 0],
            ['Kelompok', $r['jenis']['Kelompok'] ?? 0],
            ['#', 'Status pendaftaran (pengajuan)'],
            ...array_map(fn ($st) => [$st, $r['status'][$st] ?? 0], ['Pending', 'Revisi', 'Diterima', 'Selesai', 'Ditolak']),
            ['#', 'Dokumen resmi'],
            ['Surat balasan diterbitkan (pengajuan)', $r['balasan']],
            ['Surat selesai magang diterbitkan (pengajuan)', $r['selesai']],
            ['Sertifikat diterbitkan (pengajuan)', $r['sertifikat']],
            ['PDF sertifikat sudah diunggah (orang)', $r['pdf_sertifikat']],
        ];

        $baris = 3;
        foreach ($isi as [$label, $nilai]) {
            if ($label === '#') {
                $s->setCellValue("A{$baris}", $nilai);
                $s->getStyle("A{$baris}:B{$baris}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::WARNA_KEPALA]],
                ]);
            } else {
                $s->setCellValueExplicit("A{$baris}", (string) $label, DataType::TYPE_STRING);
                is_int($nilai)
                    ? $s->setCellValueExplicit("B{$baris}", $nilai, DataType::TYPE_NUMERIC)
                    : $s->setCellValueExplicit("B{$baris}", (string) $nilai, DataType::TYPE_STRING);
                $s->getStyle("A{$baris}:B{$baris}")->getBorders()->getBottom()
                    ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB(self::WARNA_GARIS);
                $s->getStyle("B{$baris}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            }
            $baris++;
        }
    }
}