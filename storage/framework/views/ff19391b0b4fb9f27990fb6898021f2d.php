<?php $__env->startSection('title', 'Detail Permohonan Cuti'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Detail Permohonan Cuti</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin')); ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('cuti.index')); ?>">Permohonan Cuti</a></li>
                    <li class="breadcrumb-item active">Detail</li>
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

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-minus mr-2"></i>
                            Detail Permohonan Cuti
                        </h3>
                        <div class="card-tools">
                            <a href="<?php echo e(route('cuti.index')); ?>" class="btn btn-sm btn-default">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th style="width: 200px">Status</th>
                                        <td>
                                            <?php if($cuti->status == 'pending'): ?>
                                                <span class="badge badge-warning">Menunggu Persetujuan</span>
                                            <?php elseif($cuti->status == 'disetujui'): ?>
                                                <span class="badge badge-success">Disetujui</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger">Ditolak</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Nama Pegawai</th>
                                        <td><?php echo e($cuti->user->name); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td><?php echo e($cuti->user->email); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Jenis Pengajuan</th>
                                        <td><?php echo e($cuti->jenis_pengajuan); ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th style="width: 200px">Tanggal Pengajuan</th>
                                        <td><?php echo e($cuti->tanggal_pengajuan->format('d/m/Y')); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Periode Cuti</th>
                                        <td>
                                            <?php if($cuti->tanggal_mulai && $cuti->tanggal_selesai): ?>
                                                <?php echo e($cuti->tanggal_mulai->format('d/m/Y')); ?> - <?php echo e($cuti->tanggal_selesai->format('d/m/Y')); ?>

                                            <?php else: ?>
                                                <?php echo e($cuti->tanggal_pengajuan->format('d/m/Y')); ?>

                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Durasi</th>
                                        <td><?php echo e($cuti->jumlah_hari ?? 1); ?> hari</td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat Pada</th>
                                        <td><?php echo e($cuti->created_at->format('d/m/Y H:i')); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h3 class="card-title">Keterangan</h3>
                                    </div>
                                    <div class="card-body">
                                        <p><?php echo e($cuti->keterangan ?? 'Tidak ada keterangan'); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if($cuti->bukti_file): ?>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-info">
                                        <h3 class="card-title">Bukti Pendukung</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span><i class="far fa-file-pdf mr-2"></i> Dokumen Bukti</span>
                                            <a href="<?php echo e(asset('storage/' . $cuti->bukti_file)); ?>" class="btn btn-sm btn-primary" target="_blank">
                                                <i class="fas fa-eye mr-1"></i> Lihat Dokumen
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if($cuti->status == 'ditolak' && $cuti->alasan_penolakan): ?>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-danger">
                                        <h3 class="card-title">Alasan Penolakan</h3>
                                    </div>
                                    <div class="card-body">
                                        <p><?php echo e($cuti->alasan_penolakan); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if($cuti->status == 'pending'): ?>
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h3 class="card-title">Tindakan</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="btn-group">
                                            <form action="<?php echo e(route('cuti.acc', $cuti->id)); ?>" method="POST" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-success mr-2">
                                                    <i class="fas fa-check"></i> Setujui
                                                </button>
                                            </form>
                                            <form action="<?php echo e(route('cuti.tolak', $cuti->id)); ?>" method="POST" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.adminlte', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/cuti/detail.blade.php ENDPATH**/ ?>