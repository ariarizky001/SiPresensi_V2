<?php $__env->startSection('content'); ?>
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Akses Akun Pegawai</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Akses Akun Pegawai</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Filter Form -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter"></i> Filter Pencarian
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="<?php echo e(route('admin.akses-akun-pegawai.index')); ?>">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="search">Cari Nama/NIK</label>
                                    <input type="text" class="form-control" id="search" name="search"
                                           value="<?php echo e(request('search')); ?>" placeholder="Masukkan nama atau NIK">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="unit_kerja_id">Unit Kerja</label>
                                    <select class="form-control select2" id="unit_kerja_id" name="unit_kerja_id">
                                        <option value="">Semua Unit Kerja</option>
                                        <?php $__currentLoopData = $unitKerjas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unitKerja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($unitKerja->id); ?>"
                                                    <?php echo e(request('unit_kerja_id') == $unitKerja->id ? 'selected' : ''); ?>>
                                                <?php echo e($unitKerja->nama_unit); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div class="d-flex">
                                        <button type="submit" class="btn btn-primary mr-2">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                        <a href="<?php echo e(route('admin.akses-akun-pegawai.index')); ?>" class="btn btn-secondary">
                                            <i class="fas fa-refresh"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Data Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users"></i> Data Pegawai
                    </h3>
                </div>
                <div class="card-body">
                    <?php if($pegawais->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                        <th>Unit Kerja</th>
                                        <th>Status Akun</th>
                                        <th>Terakhir Login</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $pegawais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pegawai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $user = \App\Models\User::where('username', $pegawai->nik)->first();
                                        ?>
                                        <tr>
                                            <td><?php echo e($pegawais->firstItem() + $index); ?></td>
                                            <td><?php echo e($pegawai->nik); ?></td>
                                            <td><?php echo e($pegawai->nama); ?></td>
                                            <td><?php echo e($pegawai->unitKerja->nama_unit ?? '-'); ?></td>
                                            <td>
                                                <?php if($user): ?>
                                                    <?php if($user->is_locked): ?>
                                                        <span class="badge badge-success">
                                                            <i class="fas fa-lock"></i> Terikat
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge badge-warning">
                                                            <i class="fas fa-unlock"></i> Belum Terikat
                                                        </span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">
                                                        <i class="fas fa-times"></i> Tidak Ada Akun
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($user && $user->last_login): ?>
                                                    <?php echo e(\Carbon\Carbon::parse($user->last_login)->format('d/m/Y H:i')); ?>

                                                <?php else: ?>
                                                    <span class="text-muted">Belum pernah login</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?php echo e(route('admin.akses-akun-pegawai.detail', $pegawai->id)); ?>"
                                                       class="btn btn-info btn-sm" title="Detail Akses Akun">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if($user && $user->is_locked): ?>
                                                        <form method="POST" action="<?php echo e(route('admin.akses-akun-pegawai.reset-device', $pegawai->id)); ?>"
                                                              style="display: inline;"
                                                              onsubmit="return confirm('Yakin ingin mereset device binding untuk pegawai ini?')">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('POST'); ?>
                                                            <button type="submit" class="btn btn-warning btn-sm" title="Reset Device">
                                                                <i class="fas fa-mobile-alt"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            <?php echo e($pegawais->links()); ?>

                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada data pegawai</h5>
                            <p class="text-muted">Belum ada pegawai yang terdaftar dalam sistem.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('lte/plugins/select2/css/select2.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('lte/plugins/select2/js/select2.full.min.js')); ?>"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4',
        placeholder: 'Pilih Unit Kerja'
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.adminlte', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/pegawai/index.blade.php ENDPATH**/ ?>