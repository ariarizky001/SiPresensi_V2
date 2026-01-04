<?php $__env->startSection('content'); ?>
<div class="container">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i> <?php echo e(session('error')); ?>

            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Jam Kerja</h4>
                </div>
                <div class="card-body">
                    <!-- Data Lama -->
                    <div class="alert alert-info">
                        <h5>Data Saat Ini:</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Hari:</strong> <?php echo e($jamkerja->hari); ?></p>
                                <p><strong>Jam Masuk:</strong> <?php echo e(\Carbon\Carbon::parse($jamkerja->jam_masuk)->format('H:i')); ?></p>
                                <p><strong>Jam Pulang:</strong> <?php echo e(\Carbon\Carbon::parse($jamkerja->jam_pulang)->format('H:i')); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> <?php echo e($jamkerja->status); ?></p>
                                <p><strong>Keterangan:</strong> <?php echo e($jamkerja->keterangan ?: '-'); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Edit -->
                    <form action="<?php echo e(route('jamkerja.update', $jamkerja->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="form-group mb-3">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-control" required>
                                <?php $__currentLoopData = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($hari); ?>" <?php echo e(old('hari', $jamkerja->hari) == $hari ? 'selected' : ''); ?>><?php echo e($hari); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Jam Masuk</label>
                            <input type="time" name="jam_masuk" class="form-control"
                                value="<?php echo e(old('jam_masuk', \Carbon\Carbon::parse($jamkerja->jam_masuk)->format('H:i'))); ?>"
                                required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Jam Pulang</label>
                            <input type="time" name="jam_pulang" class="form-control"
                                value="<?php echo e(old('jam_pulang', \Carbon\Carbon::parse($jamkerja->jam_pulang)->format('H:i'))); ?>"
                                required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="Aktif" <?php echo e(old('status', $jamkerja->status) == 'Aktif' ? 'selected' : ''); ?>>Aktif</option>
                                <option value="Nonaktif" <?php echo e(old('status', $jamkerja->status) == 'Nonaktif' ? 'selected' : ''); ?>>Nonaktif</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control"
                                value="<?php echo e(old('keterangan', $jamkerja->keterangan)); ?>"
                                placeholder="Masukkan keterangan (opsional)">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="<?php echo e(route('jamkerja.index')); ?>" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set nilai default untuk jam masuk dan jam pulang
    const jamMasukInput = document.querySelector('input[name="jam_masuk"]');
    const jamPulangInput = document.querySelector('input[name="jam_pulang"]');

    if (jamMasukInput && !jamMasukInput.value) {
        jamMasukInput.value = '<?php echo e(\Carbon\Carbon::parse($jamkerja->jam_masuk)->format("H:i")); ?>';
    }

    if (jamPulangInput && !jamPulangInput.value) {
        jamPulangInput.value = '<?php echo e(\Carbon\Carbon::parse($jamkerja->jam_pulang)->format("H:i")); ?>';
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/jamkerja/edit.blade.php ENDPATH**/ ?>