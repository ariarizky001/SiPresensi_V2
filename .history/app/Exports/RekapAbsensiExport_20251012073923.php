<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RekapAbsensiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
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
                'startColor' => ['rgb' => '007BFF']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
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
            ]
        ]);

        // Auto size columns
        foreach (range('A', $isOPD ? 'F' : 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Wrap text for Lokasi column
        $sheet->getStyle('E:E')->getAlignment()->setWrapText(true);
        if ($isOPD) {
            $sheet->getStyle('F:F')->getAlignment()->setWrapText(true);
        }

        return [];
    }

    public function columnWidths(): array
    {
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
}
