<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        
        .info-section {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        
        .info-section h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #495057;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 5px;
        }
        
        .info-label {
            font-weight: bold;
            width: 150px;
        }
        
        .info-value {
            flex: 1;
        }
        
        .summary-section {
            margin-bottom: 20px;
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 5px;
        }
        
        .summary-section h3 {
            margin: 0 0 15px 0;
            font-size: 14px;
            color: #495057;
            text-align: center;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        
        .summary-item {
            text-align: center;
            padding: 10px;
            background-color: white;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        
        .summary-number {
            font-size: 16px;
            font-weight: bold;
            color: #007bff;
        }
        
        .summary-label {
            font-size: 9px;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .table-section {
            margin-bottom: 20px;
        }
        
        .table-section h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #495057;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #dee2e6;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }
        
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            font-size: 9px;
            text-align: center;
        }
        
        td {
            font-size: 8px;
        }
        
        .status-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-align: center;
        }
        
        .status-hadir {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-terlambat {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-alpha {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .status-izin {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-sakit {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .status-cuti {
            background-color: #e2e3e5;
            color: #383d41;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .font-bold {
            font-weight: bold;
        }
        
        .no-data {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-style: italic;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>REKAP ABSENSI PEGAWAI</h1>
        <p>Periode: {{ $periode['mulai'] }} s/d {{ $periode['selesai'] }}</p>
        <p>Dibuat pada: {{ date('d F Y H:i:s') }}</p>
    </div>

    <!-- Informasi Filter -->
    <div class="info-section">
        <h3>Informasi Filter</h3>
        <div class="info-row">
            <div class="info-label">Periode:</div>
            <div class="info-value">{{ $periode['mulai'] }} s/d {{ $periode['selesai'] }}</div>
        </div>
        @if($filter['pegawai'])
        <div class="info-row">
            <div class="info-label">Pegawai:</div>
            <div class="info-value">{{ $filter['pegawai']->nama }} ({{ $filter['pegawai']->nik }})</div>
        </div>
        @endif
        @if($filter['unit_kerja'])
        <div class="info-row">
            <div class="info-label">Unit Kerja:</div>
            <div class="info-value">{{ $filter['unit_kerja']->nama_unit }}</div>
        </div>
        @endif
        @if($filter['status'])
        <div class="info-row">
            <div class="info-label">Status:</div>
            <div class="info-value">{{ ucfirst($filter['status']) }}</div>
        </div>
        @endif
    </div>

    <!-- Ringkasan -->
    <div class="summary-section">
        <h3>Ringkasan Data</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-number">{{ $summary['total_records'] }}</div>
                <div class="summary-label">Total Records</div>
            </div>
            <div class="summary-item">
                <div class="summary-number">{{ $summary['total_pegawai'] }}</div>
                <div class="summary-label">Total Pegawai</div>
            </div>
            <div class="summary-item">
                <div class="summary-number">{{ $summary['hadir'] }}</div>
                <div class="summary-label">Hadir</div>
            </div>
            <div class="summary-item">
                <div class="summary-number">{{ $summary['terlambat'] }}</div>
                <div class="summary-label">Terlambat</div>
            </div>
            <div class="summary-item">
                <div class="summary-number">{{ $summary['alpha'] }}</div>
                <div class="summary-label">Alpha</div>
            </div>
            <div class="summary-item">
                <div class="summary-number">{{ $summary['izin'] }}</div>
                <div class="summary-label">Izin</div>
            </div>
            <div class="summary-item">
                <div class="summary-number">{{ $summary['sakit'] }}</div>
                <div class="summary-label">Sakit</div>
            </div>
            <div class="summary-item">
                <div class="summary-number">{{ $summary['cuti'] }}</div>
                <div class="summary-label">Cuti</div>
            </div>
        </div>
        @if($summary['total_late_minutes'] > 0)
        <div style="text-align: center; margin-top: 15px;">
            <strong>Total Menit Terlambat: {{ $summary['total_late_minutes'] }} menit</strong>
        </div>
        @endif
    </div>

    <!-- Tabel Data -->
    <div class="table-section">
        <h3>Detail Data Absensi</h3>
        @if($data->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 20%;">Nama Pegawai</th>
                    <th style="width: 12%;">NIK</th>
                    <th style="width: 15%;">Unit Kerja</th>
                    <th style="width: 10%;">Tanggal</th>
                    <th style="width: 8%;">Jam Masuk</th>
                    <th style="width: 8%;">Jam Pulang</th>
                    <th style="width: 8%;">Status</th>
                    <th style="width: 8%;">Jadwal Masuk</th>
                    <th style="width: 6%;">Toleransi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->user->pegawai->nik ?? '-' }}</td>
                    <td>{{ $item->user->pegawai->unitKerja->nama_unit ?? '-' }}</td>
                    <td class="text-center">{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $item->jam_masuk ? $item->jam_masuk->format('H:i') : '-' }}</td>
                    <td class="text-center">{{ $item->jam_pulang ? $item->jam_pulang->format('H:i') : '-' }}</td>
                    <td class="text-center">
                        <span class="status-badge status-{{ $item->status }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="text-center">{{ $item->jamkerja->jam_masuk ?? '-' }}</td>
                    <td class="text-center">{{ $item->jamkerja->toleransi ?? 0 }}m</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">
            <p>Tidak ada data absensi untuk periode yang dipilih.</p>
        </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh sistem absensi</p>
        <p>Halaman 1 dari 1 | {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
