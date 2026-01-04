<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 16px;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 5px;
            border: none;
        }
        .info-table td:first-child {
            font-weight: bold;
            width: 150px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .data-table th,
        .data-table td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        .data-table th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }
        .data-table td {
            text-align: center;
        }
        .data-table td:nth-child(2) {
            text-align: left;
        }
        .data-table td:nth-child(6) {
            text-align: left;
        }
        .status-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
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
            background-color: #e2e3e5;
            color: #383d41;
        }
        .status-cuti {
            background-color: #cce5ff;
            color: #004085;
        }
        .summary {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }
        .summary h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 5px;
            border: 1px solid #dee2e6;
        }
        .summary-table td:first-child {
            font-weight: bold;
            background-color: #e9ecef;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>REKAP ABSENSI</h1>
        <h2>
            @if($filter['type'] === 'per_pegawai')
                Pegawai: {{ $filter['pegawai'] }}
            @else
                Unit Kerja: {{ $filter['unit_kerja'] }}
            @endif
        </h2>
    </div>

    <div class="info">
        <table class="info-table">
            <tr>
                <td>Periode:</td>
                <td>{{ \Carbon\Carbon::parse($filter['tanggal_mulai'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($filter['tanggal_selesai'])->format('d/m/Y') }}</td>
            </tr>
            @if($filter['status'])
            <tr>
                <td>Status:</td>
                <td>{{ ucfirst($filter['status']) }}</td>
            </tr>
            @endif
            <tr>
                <td>Tanggal Cetak:</td>
                <td>{{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</td>
            </tr>
            <tr>
                <td>Total Data:</td>
                <td>{{ $data->count() }} record</td>
            </tr>
        </table>
    </div>

    @if($data->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    @if($filter['type'] === 'per_opd')
                        <th style="width: 15%;">NIK</th>
                        <th style="width: 20%;">NAMA</th>
                        <th style="width: 20%;">UNIT KERJA</th>
                        <th style="width: 12%;">TANGGAL</th>
                        <th style="width: 12%;">STATUS</th>
                        <th style="width: 21%;">LOKASI</th>
                    @else
                        <th style="width: 20%;">NIK</th>
                        <th style="width: 25%;">NAMA</th>
                        <th style="width: 15%;">TANGGAL</th>
                        <th style="width: 15%;">STATUS</th>
                        <th style="width: 25%;">LOKASI</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $item)
                <tr>
                    <td class="text-center">{{ $item->user->pegawai->nik ?? '-' }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    @if($filter['type'] === 'per_opd')
                        <td class="text-center">{{ $item->user->pegawai->unitKerja->nama_unit ?? '-' }}</td>
                    @endif
                    <td class="text-center">{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <span class="status-badge status-{{ $item->status }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="text-center">{{ $item->lokasi_masuk ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <h3>RINGKASAN</h3>
            <table class="summary-table">
                <tr>
                    <td>Total Hadir</td>
                    <td>{{ $summary['hadir'] }}</td>
                </tr>
                <tr>
                    <td>Total Terlambat</td>
                    <td>{{ $summary['terlambat'] }}</td>
                </tr>
                <tr>
                    <td>Total Alpha</td>
                    <td>{{ $summary['alpha'] }}</td>
                </tr>
                <tr>
                    <td>Total Izin</td>
                    <td>{{ $summary['izin'] }}</td>
                </tr>
                <tr>
                    <td>Total Sakit</td>
                    <td>{{ $summary['sakit'] }}</td>
                </tr>
                <tr>
                    <td>Total Cuti</td>
                    <td>{{ $summary['cuti'] }}</td>
                </tr>
                <tr>
                    <td><strong>Total Keseluruhan</strong></td>
                    <td><strong>{{ $summary['total'] }}</strong></td>
                </tr>
            </table>
        </div>
    @else
        <div style="text-align: center; padding: 50px; color: #666;">
            <p>Tidak ada data absensi untuk periode yang dipilih.</p>
        </div>
    @endif

    <div class="footer">
        <p>Dicetak pada {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }} | Sistem Absensi</p>
    </div>
</body>
</html>
