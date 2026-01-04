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
        // Check if this is for unit kerja (OPD) or individual employee
        $isOPD = isset($this->reportData['filter']['type']) && $this->reportData['filter']['type'] === 'per_opd';
        
        if ($isOPD) {
            return [
                'NIK',
                'NAMA',
                'UNIT KERJA',
                'TANGGAL',
                'STATUS',
                'LOKASI'
            ];
        } else {
            return [
                'NIK',
                'NAMA',
                'TANGGAL',
                'STATUS',
                'LOKASI'
            ];
        }
    }

    public function map($absensi): array
    {
        static $counter = 0;
        $counter++;

        // Check if this is for unit kerja (OPD) or individual employee
        $isOPD = isset($this->reportData['filter']['type']) && $this->reportData['filter']['type'] === 'per_opd';
        
        if ($isOPD) {
            return [
                $absensi->user->pegawai->nik ?? '-',
                $absensi->user->name ?? '-',
                $absensi->user->pegawai->unitKerja->nama_unit ?? '-',
                $absensi->tanggal->format('d/m/Y'),
                ucfirst($absensi->status),
                $absensi->lokasi_masuk ?? '-'
            ];
        } else {
            return [
                $absensi->user->pegawai->nik ?? '-',
                $absensi->user->name ?? '-',
                $absensi->tanggal->format('d/m/Y'),
                ucfirst($absensi->status),
                $absensi->lokasi_masuk ?? '-'
            ];
        }
    }

    public function styles(Worksheet $sheet)
    {
        // Check if this is for unit kerja (OPD) or individual employee
        $isOPD = isset($this->reportData['filter']['type']) && $this->reportData['filter']['type'] === 'per_opd';
        $headerRange = $isOPD ? 'A1:F1' : 'A1:E1';
        $dataRange = $isOPD ? 'A2:F' : 'A2:E';
        
        // Style untuk header
        $sheet->getStyle($headerRange)->applyFromArray([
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
        $sheet->getStyle($dataRange . ($this->reportData['data']->count() + 1))->applyFromArray([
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
        $sheet->getStyle('E:E')->getAlignment()->setWrapText(true);

        return [];
    }

    public function columnWidths(): array
    {
        // Check if this is for unit kerja (OPD) or individual employee
        $isOPD = isset($this->reportData['filter']['type']) && $this->reportData['filter']['type'] === 'per_opd';
        
        if ($isOPD) {
            return [
                'A' => 15,  // NIK
                'B' => 25,  // NAMA
                'C' => 20,  // UNIT KERJA
                'D' => 12,  // TANGGAL
                'E' => 12,  // STATUS
                'F' => 30   // LOKASI
            ];
        } else {
            return [
                'A' => 15,  // NIK
                'B' => 25,  // NAMA
                'C' => 12,  // TANGGAL
                'D' => 12,  // STATUS
                'E' => 30   // LOKASI
            ];
        }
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
