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
            <?php if($filter['type'] === 'per_pegawai'): ?>
                Pegawai: <?php echo e($filter['pegawai']); ?>

            <?php else: ?>
                Unit Kerja: <?php echo e($filter['unit_kerja']); ?>

            <?php endif; ?>
        </h2>
    </div>

    <div class="info">
        <table class="info-table">
            <tr>
                <td>Periode:</td>
                <td><?php echo e(\Carbon\Carbon::parse($filter['tanggal_mulai'])->format('d/m/Y')); ?> - <?php echo e(\Carbon\Carbon::parse($filter['tanggal_selesai'])->format('d/m/Y')); ?></td>
            </tr>
            <?php if($filter['status']): ?>
            <tr>
                <td>Status:</td>
                <td><?php echo e(ucfirst($filter['status'])); ?></td>
            </tr>
            <?php endif; ?>
            <tr>
                <td>Tanggal Cetak:</td>
                <td><?php echo e(\Carbon\Carbon::now()->format('d/m/Y H:i:s')); ?></td>
            </tr>
            <tr>
                <td>Total Data:</td>
                <td><?php echo e($data->count()); ?> record</td>
            </tr>
        </table>
    </div>

    <?php if($data->count() > 0): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <?php if($filter['type'] === 'per_opd'): ?>
                        <th style="width: 15%;">NIK</th>
                        <th style="width: 20%;">NAMA</th>
                        <th style="width: 20%;">UNIT KERJA</th>
                        <th style="width: 12%;">TANGGAL</th>
                        <th style="width: 12%;">STATUS</th>
                        <th style="width: 21%;">LOKASI</th>
                    <?php else: ?>
                        <th style="width: 20%;">NIK</th>
                        <th style="width: 25%;">NAMA</th>
                        <th style="width: 15%;">TANGGAL</th>
                        <th style="width: 15%;">STATUS</th>
                        <th style="width: 25%;">LOKASI</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="text-center"><?php echo e($item->user->pegawai->nik ?? '-'); ?></td>
                    <td><?php echo e($item->user->name ?? '-'); ?></td>
                    <?php if($filter['type'] === 'per_opd'): ?>
                        <td class="text-center"><?php echo e($item->user->pegawai->unitKerja->nama_unit ?? '-'); ?></td>
                    <?php endif; ?>
                    <td class="text-center"><?php echo e($item->tanggal->format('d/m/Y')); ?></td>
                    <td class="text-center">
                        <span class="status-badge status-<?php echo e($item->status); ?>">
                            <?php echo e(ucfirst($item->status)); ?>

                        </span>
                    </td>
                    <td class="text-center"><?php echo e($item->lokasi_masuk ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

        <div class="summary">
            <h3>RINGKASAN</h3>
            <table class="summary-table">
                <tr>
                    <td>Total Hadir</td>
                    <td><?php echo e($summary['hadir']); ?></td>
                </tr>
                <tr>
                    <td>Total Terlambat</td>
                    <td><?php echo e($summary['terlambat']); ?></td>
                </tr>
                <tr>
                    <td>Total Alpha</td>
                    <td><?php echo e($summary['alpha']); ?></td>
                </tr>
                <tr>
                    <td>Total Izin</td>
                    <td><?php echo e($summary['izin']); ?></td>
                </tr>
                <tr>
                    <td>Total Sakit</td>
                    <td><?php echo e($summary['sakit']); ?></td>
                </tr>
                <tr>
                    <td>Total Cuti</td>
                    <td><?php echo e($summary['cuti']); ?></td>
                </tr>
                <tr>
                    <td><strong>Total Keseluruhan</strong></td>
                    <td><strong><?php echo e($summary['total']); ?></strong></td>
                </tr>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 50px; color: #666;">
            <p>Tidak ada data absensi untuk periode yang dipilih.</p>
        </div>
    <?php endif; ?>

    <div class="footer">
        <p>Dicetak pada <?php echo e(\Carbon\Carbon::now()->format('d/m/Y H:i:s')); ?> | Sistem Absensi</p>
    </div>
</body>
</html>
<?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/rekap-absensi/pdf.blade.php ENDPATH**/ ?>