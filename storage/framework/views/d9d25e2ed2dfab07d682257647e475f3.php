 

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-dark">
            <i class="fas fa-clock text-primary mr-2"></i> Data Jam Kerja
        </h3>
        <div>
            <a href="<?php echo e(route('jamkerja.create')); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus-circle"></i> Tambah Jam Kerja
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover">
        <thead>
                    <tr class="bg-light">
                <th>Hari</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
                <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $jamkerja; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                        <td class="font-weight-bold"><?php echo e($jam->hari); ?></td>
                        <td><i class="far fa-clock text-info mr-1"></i> <?php echo e($jam->jam_masuk); ?></td>
                        <td><i class="far fa-clock text-danger mr-1"></i> <?php echo e($jam->jam_pulang); ?></td>
                        <td>
                            <span class="badge badge-<?php echo e($jam->status == 'Aktif' ? 'success' : 'secondary'); ?> px-3">
                                <?php echo e($jam->status); ?>

                            </span>
                        </td>
                        <td><?php echo e($jam->keterangan ?: '-'); ?></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo e(route('jamkerja.edit', $jam->id)); ?>" class="btn btn-info" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                    <form action="<?php echo e(route('jamkerja.destroy', $jam->id)); ?>" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data jam kerja ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger" data-toggle="tooltip" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                    </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                                <h5>Belum ada data jam kerja</h5>
                                <p class="text-muted">Tambahkan jam kerja dengan mengklik tombol tambah di atas</p>
                            </div>
                </td>
            </tr>
                    <?php endif; ?>
        </tbody>
    </table>
</div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/jamkerja/index.blade.php ENDPATH**/ ?>