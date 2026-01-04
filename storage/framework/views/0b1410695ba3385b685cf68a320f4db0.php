<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Detail Absensi</h3>
                        <a href="<?php echo e(route('admin.absensi')); ?>" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th style="width: 200px">Nama Pegawai</th>
                                    <td>: <?php echo e(optional($absensi->user)->name); ?></td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>: <?php echo e($absensi->tanggal->format('d F Y')); ?></td>
                                </tr>
                                <tr>
                                    <th>Jam Masuk</th>
                                    <td>: <?php echo e($absensi->jam_masuk ? $absensi->jam_masuk->format('H:i:s') : '-'); ?></td>
                                </tr>
                                <tr>
                                    <th>Jam Pulang</th>
                                    <td>: <?php echo e($absensi->jam_pulang ? $absensi->jam_pulang->format('H:i:s') : '-'); ?></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>: <span class="badge badge-<?php echo e($absensi->status == 'hadir' ? 'success' : ($absensi->status == 'terlambat' ? 'warning' : ($absensi->status == 'izin' ? 'info' : 'danger'))); ?>">
                                        <?php echo e(ucfirst($absensi->status)); ?>

                                    </span></td>
                                </tr>
                                <?php if($absensi->keterangan): ?>
                                <tr>
                                    <th>Keterangan</th>
                                    <td>: <?php echo e($absensi->keterangan); ?></td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>

                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Foto Absen Masuk</h5>
                                </div>
                                <div class="card-body text-center">
                                    <?php if($absensi->foto_masuk): ?>
                                        <img src="<?php echo e(asset('storage/' . $absensi->foto_masuk)); ?>"
                                             alt="Foto Absen Masuk"
                                             class="img-fluid"
                                             style="max-height: 300px;">
                                    <?php else: ?>
                                        <p class="text-muted">Tidak ada foto absen masuk</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Foto Absen Pulang</h5>
                                </div>
                                <div class="card-body text-center">
                                    <?php if($absensi->foto_pulang): ?>
                                        <img src="<?php echo e(asset('storage/' . $absensi->foto_pulang)); ?>"
                                             alt="Foto Absen Pulang"
                                             class="img-fluid"
                                             style="max-height: 300px;">
                                    <?php else: ?>
                                        <p class="text-muted">Tidak ada foto absen pulang</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> 
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/absensi/detail_absensi.blade.php ENDPATH**/ ?>