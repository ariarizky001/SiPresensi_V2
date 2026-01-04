

<?php $__env->startSection('title', 'Detail Unit Kerja'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-dark">
            <i class="fas fa-eye text-primary mr-2"></i> Detail Unit Kerja
        </h3>
        <div>
            <a href="<?php echo e(route('unitkerja.edit', $unitKerja->id)); ?>" class="btn btn-warning btn-sm mr-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="<?php echo e(route('unitkerja.index')); ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-building mr-2"></i> Informasi Unit Kerja
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted">Kode Unit Kerja</label>
                                <div class="form-control-plaintext">
                                    <span class="font-weight-bold text-primary"><?php echo e($unitKerja->kode_unit); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted">Status</label>
                                <div class="form-control-plaintext">
                                    <?php if($unitKerja->status == 'aktif'): ?>
                                        <span class="badge badge-success badge-lg">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary badge-lg">Nonaktif</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label text-muted">Nama Unit Kerja</label>
                        <div class="form-control-plaintext">
                            <h5 class="mb-0"><?php echo e($unitKerja->nama_unit); ?></h5>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label text-muted">Deskripsi</label>
                        <div class="form-control-plaintext">
                            <?php if($unitKerja->deskripsi): ?>
                                <p class="mb-0"><?php echo e($unitKerja->deskripsi); ?></p>
                            <?php else: ?>
                                <p class="text-muted mb-0">Tidak ada deskripsi</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted">Dibuat Pada</label>
                                <div class="form-control-plaintext">
                                    <i class="fas fa-calendar-plus text-muted mr-2"></i>
                                    <?php echo e($unitKerja->created_at->format('d M Y H:i')); ?>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted">Terakhir Diupdate</label>
                                <div class="form-control-plaintext">
                                    <i class="fas fa-calendar-edit text-muted mr-2"></i>
                                    <?php echo e($unitKerja->updated_at->format('d M Y H:i')); ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users mr-2"></i> Statistik Pegawai
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <h2 class="text-primary mb-0"><?php echo e($unitKerja->pegawai->count()); ?></h2>
                        <p class="text-muted mb-0">Total Pegawai</p>
                    </div>

                    <?php if($unitKerja->pegawai->count() > 0): ?>
                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle mr-2"></i>
                                Unit kerja ini memiliki <?php echo e($unitKerja->pegawai->count()); ?> pegawai yang terdaftar.
                            </small>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <small>
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Belum ada pegawai yang terdaftar di unit kerja ini.
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-header bg-warning text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tools mr-2"></i> Aksi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?php echo e(route('unitkerja.edit', $unitKerja->id)); ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-2"></i> Edit Unit Kerja
                        </a>

                        <?php if($unitKerja->pegawai->count() == 0): ?>
                            <button type="button" class="btn btn-danger btn-sm delete-btn"
                                    data-id="<?php echo e($unitKerja->id); ?>"
                                    data-name="<?php echo e($unitKerja->nama_unit); ?>">
                                <i class="fas fa-trash mr-2"></i> Hapus Unit Kerja
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-danger btn-sm" disabled>
                                <i class="fas fa-trash mr-2"></i> Tidak Dapat Dihapus
                            </button>
                            <small class="text-muted">
                                Unit kerja tidak dapat dihapus karena masih memiliki pegawai.
                            </small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if($unitKerja->pegawai->count() > 0): ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users mr-2"></i> Daftar Pegawai
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr class="bg-light">
                                    <th>#</th>
                                    <th>Nama Pegawai</th>
                                    <th>NIK</th>
                                    <th>Jabatan</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $unitKerja->pegawai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pegawai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if($pegawai->foto): ?>
                                                <img src="<?php echo e(asset('uploads/pegawai/' . $pegawai->foto)); ?>"
                                                     alt="Foto <?php echo e($pegawai->nama); ?>"
                                                     class="rounded-circle mr-2"
                                                     width="40"
                                                     height="40"
                                                     onerror="this.src='<?php echo e(asset('images/default-avatar.png')); ?>'">
                                            <?php else: ?>
                                                <div class="avatar-placeholder mr-2">
                                                    <?php echo e(substr($pegawai->nama, 0, 1)); ?>

                                                </div>
                                            <?php endif; ?>
                                            <span class="font-weight-bold"><?php echo e($pegawai->nama); ?></span>
                                        </div>
                                    </td>
                                    <td><code><?php echo e($pegawai->nik); ?></code></td>
                                    <td>
                                        <span class="badge badge-info"><?php echo e($pegawai->jabatan); ?></span>
                                    </td>
                                    <td><?php echo e($pegawai->email); ?></td>
                                    <td><?php echo e($pegawai->telepon); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Delete Confirmation -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus unit kerja <span id="unitKerjaName" class="font-weight-bold"></span>?</p>
                <p class="text-danger"><i class="fas fa-exclamation-triangle mr-2"></i> Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form id="deleteForm" action="" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.avatar-placeholder {
    width: 40px;
    height: 40px;
    background-color: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    font-weight: bold;
    border-radius: 50%;
}

.badge-lg {
    font-size: 1rem;
    padding: 0.5rem 1rem;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function() {
    // Delete confirmation
    $('.delete-btn').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');

        $('#unitKerjaName').text(name);
        $('#deleteForm').attr('action', `/admin/unitkerja/${id}`);
        $('#deleteModal').modal('show');
    });
});
</script>
<?php $__env->stopPush(); ?>









<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/unitkerja/show.blade.php ENDPATH**/ ?>