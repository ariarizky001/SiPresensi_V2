<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class RekapAbsensiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $reportData;

    public function __construct($reportData)
    {
        $this->reportData = $reportData;
    }

    public function collection()
    {
        return $this->reportData['data'];
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Pegawai',
            'NIK',
            'Unit Kerja',
            'Tanggal',
            'Jam Masuk',
            'Jam Pulang',
            'Status',
            'Jadwal Masuk',
            'Toleransi',
            'Keterangan',
            'Lokasi Masuk',
            'Lokasi Pulang'
        ];
    }

    public function map($absensi): array
    {
        static $counter = 0;
        $counter++;

        return [
            $counter,
            $absensi->user->name ?? '-',
            $absensi->user->pegawai->nik ?? '-',
            $absensi->user->pegawai->unitKerja->nama_unit ?? '-',
            $absensi->tanggal->format('d/m/Y'),
            $absensi->jam_masuk ? $absensi->jam_masuk->format('H:i:s') : '-',
            $absensi->jam_pulang ? $absensi->jam_pulang->format('H:i:s') : '-',
            ucfirst($absensi->status),
            $absensi->jamkerja ? $absensi->jamkerja->jam_masuk : '-',
            $absensi->jamkerja ? $absensi->jamkerja->toleransi : 0,
            $absensi->keterangan ?? '-',
            $absensi->lokasi_masuk ?? '-',
            $absensi->lokasi_pulang ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Style untuk header
        $sheet->getStyle('A1:M1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Style untuk data
        $sheet->getStyle('A2:M' . ($this->reportData['data']->count() + 1))->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        // Auto wrap text untuk kolom tertentu
        $sheet->getStyle('K:M')->getAlignment()->setWrapText(true);

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 25,  // Nama Pegawai
            'C' => 15,  // NIK
            'D' => 20,  // Unit Kerja
            'E' => 12,  // Tanggal
            'F' => 12,  // Jam Masuk
            'G' => 12,  // Jam Pulang
            'H' => 12,  // Status
            'I' => 12,  // Jadwal Masuk
            'J' => 10,  // Toleransi
            'K' => 30,  // Keterangan
            'L' => 20,  // Lokasi Masuk
            'M' => 20,  // Lokasi Pulang
        ];
    }

    public function title(): string
    {
        return 'Rekap Absensi';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $this->reportData['data']->count() + 1;

                // Tambahkan summary di bawah data
                $summaryRow = $lastRow + 3;

                // Header Summary
                $sheet->setCellValue('A' . $summaryRow, 'RINGKASAN REKAP ABSENSI');
                $sheet->getStyle('A' . $summaryRow)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);
                $sheet->mergeCells('A' . $summaryRow . ':M' . $summaryRow);

                // Periode
                $summaryRow += 2;
                $sheet->setCellValue('A' . $summaryRow, 'Periode:');
                $sheet->setCellValue('B' . $summaryRow, $this->reportData['periode']['mulai'] . ' s/d ' . $this->reportData['periode']['selesai']);
                $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);

                // Filter aktif
                if ($this->reportData['filter']['pegawai']) {
                    $summaryRow += 1;
                    $sheet->setCellValue('A' . $summaryRow, 'Pegawai:');
                    $sheet->setCellValue('B' . $summaryRow, $this->reportData['filter']['pegawai']->nama);
                    $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);
                }

                if ($this->reportData['filter']['unit_kerja']) {
                    $summaryRow += 1;
                    $sheet->setCellValue('A' . $summaryRow, 'Unit Kerja:');
                    $sheet->setCellValue('B' . $summaryRow, $this->reportData['filter']['unit_kerja']->nama_unit);
                    $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);
                }

                if ($this->reportData['filter']['status']) {
                    $summaryRow += 1;
                    $sheet->setCellValue('A' . $summaryRow, 'Status:');
                    $sheet->setCellValue('B' . $summaryRow, ucfirst($this->reportData['filter']['status']));
                    $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);
                }

                // Statistik
                $summaryRow += 2;
                $sheet->setCellValue('A' . $summaryRow, 'STATISTIK');
                $sheet->getStyle('A' . $summaryRow)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);
                $sheet->mergeCells('A' . $summaryRow . ':C' . $summaryRow);

                $summaryRow += 1;
                $sheet->setCellValue('A' . $summaryRow, 'Total Records:');
                $sheet->setCellValue('B' . $summaryRow, $this->reportData['summary']['total_records']);
                $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);

                $summaryRow += 1;
                $sheet->setCellValue('A' . $summaryRow, 'Total Pegawai:');
                $sheet->setCellValue('B' . $summaryRow, $this->reportData['summary']['total_pegawai']);
                $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);

                $summaryRow += 1;
                $sheet->setCellValue('A' . $summaryRow, 'Hadir:');
                $sheet->setCellValue('B' . $summaryRow, $this->reportData['summary']['hadir']);
                $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);

                $summaryRow += 1;
                $sheet->setCellValue('A' . $summaryRow, 'Terlambat:');
                $sheet->setCellValue('B' . $summaryRow, $this->reportData['summary']['terlambat']);
                $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);

                $summaryRow += 1;
                $sheet->setCellValue('A' . $summaryRow, 'Alpha:');
                $sheet->setCellValue('B' . $summaryRow, $this->reportData['summary']['alpha']);
                $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);

                $summaryRow += 1;
                $sheet->setCellValue('A' . $summaryRow, 'Izin:');
                $sheet->setCellValue('B' . $summaryRow, $this->reportData['summary']['izin']);
                $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);

                $summaryRow += 1;
                $sheet->setCellValue('A' . $summaryRow, 'Sakit:');
                $sheet->setCellValue('B' . $summaryRow, $this->reportData['summary']['sakit']);
                $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);

                $summaryRow += 1;
                $sheet->setCellValue('A' . $summaryRow, 'Cuti:');
                $sheet->setCellValue('B' . $summaryRow, $this->reportData['summary']['cuti']);
                $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);

                $summaryRow += 1;
                $sheet->setCellValue('A' . $summaryRow, 'Total Menit Terlambat:');
                $sheet->setCellValue('B' . $summaryRow, $this->reportData['summary']['total_late_minutes']);
                $sheet->getStyle('A' . $summaryRow)->applyFromArray(['font' => ['bold' => true]]);

                // Footer
                $summaryRow += 2;
                $sheet->setCellValue('A' . $summaryRow, 'Dibuat pada: ' . Carbon::now()->format('d F Y H:i:s'));
                $sheet->getStyle('A' . $summaryRow)->applyFromArray([
                    'font' => ['italic' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);
                $sheet->mergeCells('A' . $summaryRow . ':M' . $summaryRow);
            }
        ];
    }
}
