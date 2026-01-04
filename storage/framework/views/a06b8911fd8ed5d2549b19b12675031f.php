<?php $__env->startSection('title', 'Permohonan Cuti'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Permohonan Cuti</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin')); ?>">Home</a></li>
                    <li class="breadcrumb-item active">Permohonan Cuti</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo e(session('success')); ?>

                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php elseif(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo e(session('error')); ?>

                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <!-- Status Summary Cards -->
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?php echo e($countPending); ?></h3>
                        <p>Menunggu Persetujuan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <a href="<?php echo e(route('cuti.index', ['status' => 'pending'])); ?>" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?php echo e($countDisetujui); ?></h3>
                        <p>Disetujui</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <a href="<?php echo e(route('cuti.index', ['status' => 'disetujui'])); ?>" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?php echo e($countDitolak); ?></h3>
                        <p>Ditolak</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <a href="<?php echo e(route('cuti.index', ['status' => 'ditolak'])); ?>" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Filter Options -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Filter</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('cuti.index')); ?>" method="GET">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Menunggu Persetujuan</option>
                                    <option value="disetujui" <?php echo e(request('status') == 'disetujui' ? 'selected' : ''); ?>>Disetujui</option>
                                    <option value="ditolak" <?php echo e(request('status') == 'ditolak' ? 'selected' : ''); ?>>Ditolak</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="<?php echo e(route('cuti.index')); ?>" class="btn btn-default">
                                <i class="fas fa-sync"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title">Daftar Permohonan Cuti</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="cuti-table">
                        <thead class="bg-primary">
                            <tr>
                                <th class="text-center" style="width: 50px">NO</th>
                                <th class="text-center">NAMA PEGAWAI</th>
                                <th class="text-center">JENIS</th>
                                <th class="text-center">TANGGAL PENGAJUAN</th>
                                <th class="text-center">PERIODE TANGGAL</th>
                                <th class="text-center">KETERANGAN</th>
                                <th class="text-center" style="width: 80px">BUKTI</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $cuti; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($i + 1); ?></td>
                                <td><?php echo e($item->user->name); ?></td>
                                <td><?php echo e($item->jenis_pengajuan); ?></td>
                                <td class="text-center"><?php echo e($item->tanggal_pengajuan->format('d/m/Y')); ?></td>
                                <td class="text-center">
                                    <?php if($item->tanggal_mulai && $item->tanggal_selesai): ?>
                                        <?php echo e($item->tanggal_mulai->format('d/m/Y')); ?> - <?php echo e($item->tanggal_selesai->format('d/m/Y')); ?>

                                    <?php else: ?>
                                        <?php echo e($item->tanggal_pengajuan->format('d/m/Y')); ?>

                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($item->keterangan ?? '-'); ?></td>
                                <td class="text-center">
                                    <?php if(isset($item->bukti_file) && $item->bukti_file): ?>
                                        <a href="<?php echo e(asset('storage/' . $item->bukti_file)); ?>" target="_blank" class="btn btn-sm btn-info">
                                            <i class="far fa-file-pdf"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Tidak Ada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($item->status == 'pending'): ?>
                                        <span class="badge badge-warning">Menunggu</span>
                                    <?php elseif($item->status == 'disetujui'): ?>
                                        <span class="badge badge-success">Disetujui</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="<?php echo e(route('cuti.detail', $item->id)); ?>" class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if($item->status == 'pending'): ?>
                                            <button type="button" class="btn btn-sm btn-success" onclick="approveCuti(<?php echo e($item->id); ?>)" title="Setujui">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="rejectCuti(<?php echo e($item->id); ?>)" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data permohonan cuti</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')); ?>">
<style>
    .table thead th {
        color: white;
        vertical-align: middle;
    }
    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }
    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
    }
    .table {
        table-layout: fixed;
        width: 100%;
    }
    .table th, .table td {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('plugins/datatables/jquery.dataTables.min.js')); ?>"></script>
<script src="<?php echo e(asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')); ?>"></script>
<script>
    $(function() {
        $('#cuti-table').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "columnDefs": [
                { "width": "50px", "targets": 0 },
                { "width": "80px", "targets": 6 }
            ]
        });
    });

    function approveCuti(id) {
        if (confirm('Apakah Anda yakin ingin menyetujui permohonan cuti ini?')) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?php echo e(route("cuti.acc", ["id" => "_id_"])); ?>'.replace('_id_', id);
            form.style.display = 'none';

            var csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '<?php echo e(csrf_token()); ?>';
            form.appendChild(csrf);

            document.body.appendChild(form);
            form.submit();
        }
    }

    function rejectCuti(id) {
        if (confirm('Apakah Anda yakin ingin menolak permohonan cuti ini?')) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?php echo e(route("cuti.tolak", ["id" => "_id_"])); ?>'.replace('_id_', id);
            form.style.display = 'none';

            var csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '<?php echo e(csrf_token()); ?>';
            form.appendChild(csrf);

            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.adminlte', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/cuti/index.blade.php ENDPATH**/ ?>