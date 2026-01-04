<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo e(session('error')); ?>

                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Data Absensi</h3>
                        <div class="d-flex align-items-center">
                            <button class="btn btn-outline-primary btn-sm mr-2" type="button" data-toggle="collapse" data-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <?php if(request()->hasAny(['employee_id', 'unit_kerja_id', 'tanggal_mulai', 'tanggal_selesai', 'status'])): ?>
                                <a href="<?php echo e(route('admin.absensi')); ?>" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-times"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Filter Form -->
                <div class="collapse <?php echo e(request()->hasAny(['employee_id', 'unit_kerja_id', 'tanggal_mulai', 'tanggal_selesai', 'status']) ? 'show' : ''); ?>" id="filterCollapse">
                    <div class="card-body border-top">
                        <form action="<?php echo e(route('admin.absensi')); ?>" method="GET" id="filterForm">
                            <div class="row">
                                <!-- Filter Pegawai -->
                                <div class="col-md-3 mb-3">
                                    <label for="employee_id" class="form-label">Pilih Pegawai</label>
                                    <select class="form-control select2" name="employee_id" id="employee_id">
                                        <option value="">Semua Pegawai</option>
                                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($employee->id); ?>" <?php echo e(request('employee_id') == $employee->id ? 'selected' : ''); ?>>
                                                <?php echo e($employee->nama); ?> - <?php echo e($employee->nik); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <!-- Filter Unit Kerja -->
                                <div class="col-md-3 mb-3">
                                    <label for="unit_kerja_id" class="form-label">Unit Kerja</label>
                                    <select class="form-control select2" name="unit_kerja_id" id="unit_kerja_id">
                                        <option value="">Semua Unit Kerja</option>
                                        <?php $__currentLoopData = $unitKerjas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unitKerja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($unitKerja->id); ?>" <?php echo e(request('unit_kerja_id') == $unitKerja->id ? 'selected' : ''); ?>>
                                                <?php echo e($unitKerja->nama_unit); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <!-- Filter Status -->
                                <div class="col-md-2 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" name="status" id="status">
                                        <option value="">Semua Status</option>
                                        <?php $__currentLoopData = $statusOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($key); ?>" <?php echo e(request('status') == $key ? 'selected' : ''); ?>>
                                                <?php echo e($label); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <!-- Filter Tanggal Mulai -->
                                <div class="col-md-2 mb-3">
                                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                    <input type="date" class="form-control" name="tanggal_mulai" id="tanggal_mulai" value="<?php echo e(request('tanggal_mulai')); ?>">
                                </div>

                                <!-- Filter Tanggal Selesai -->
                                <div class="col-md-2 mb-3">
                                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                    <input type="date" class="form-control" name="tanggal_selesai" id="tanggal_selesai" value="<?php echo e(request('tanggal_selesai')); ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Cari
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="resetFilter()">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Summary -->
                    <?php if(request()->hasAny(['employee_id', 'unit_kerja_id', 'tanggal_mulai', 'tanggal_selesai', 'status'])): ?>
                        <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
                            <strong>Filter Aktif:</strong>
                            <?php if(request('employee_id')): ?>
                                Pegawai: <strong><?php echo e($employees->find(request('employee_id'))->nama ?? 'Tidak ditemukan'); ?></strong>
                            <?php endif; ?>
                            <?php if(request('unit_kerja_id')): ?>
                                Unit Kerja: <strong><?php echo e($unitKerjas->find(request('unit_kerja_id'))->nama_unit ?? 'Tidak ditemukan'); ?></strong>
                            <?php endif; ?>
                            <?php if(request('status')): ?>
                                Status: <strong><?php echo e($statusOptions[request('status')] ?? request('status')); ?></strong>
                            <?php endif; ?>
                            <?php if(request('tanggal_mulai') || request('tanggal_selesai')): ?>
                                Periode: <strong><?php echo e(request('tanggal_mulai') ?? 'Awal'); ?> s/d <?php echo e(request('tanggal_selesai') ?? 'Sekarang'); ?></strong>
                            <?php endif; ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="absensiTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Unit Kerja</th>
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Pulang</th>
                                    <th>Status</th>
                                    <th>Jadwal Masuk</th>
                                    <th width="200px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($absensi->isEmpty()): ?>
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                                <h5>Data Tidak Ditemukan</h5>
                                                <?php if(request('employee_id') && $employees->find(request('employee_id'))): ?>
                                                    <p class="text-muted">Tidak ada data absensi untuk pegawai <?php echo e($employees->find(request('employee_id'))->nama); ?></p>
                                                <?php else: ?>
                                                    <p class="text-muted">Tidak ada data absensi yang tersedia</p>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $__currentLoopData = $absensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($index + 1); ?></td>
                                        <td><?php echo e(optional($item->user)->name); ?></td>
                                        <td>
                                            <?php if($item->user && $item->user->pegawai && $item->user->pegawai->unitKerja): ?>
                                                <?php echo e($item->user->pegawai->unitKerja->nama_unit); ?>

                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($item->tanggal->format('Y-m-d')); ?></td>
                                        <td><?php echo e($item->jam_masuk ? $item->jam_masuk->format('H:i:s') : '-'); ?></td>
                                        <td><?php echo e($item->jam_pulang ? $item->jam_pulang->format('H:i:s') : '-'); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo e($item->status == 'hadir' ? 'success' : ($item->status == 'terlambat' ? 'warning' : ($item->status == 'izin' ? 'info' : 'danger'))); ?>">
                                                <?php echo e(ucfirst($item->status)); ?>

                                            </span>
                                            <?php if($item->keterangan): ?>
                                                <i class="fas fa-info-circle ml-1" data-toggle="tooltip" title="<?php echo e($item->keterangan); ?>"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($item->jamkerja): ?>
                                                <?php echo e($item->jamkerja->jam_masuk); ?>

                                                <?php if($item->jamkerja->toleransi): ?>
                                                    <span class="text-muted">(+<?php echo e($item->jamkerja->toleransi); ?> menit)</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted">Tidak ada jadwal</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                        <a href="<?php echo e(route('admin.absensi.detail', $item->id)); ?>" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                        </a>
                                                <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editStatusModal<?php echo e($item->id); ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="<?php echo e(route('admin.absensi.destroy', $item->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if($absensi->isNotEmpty()): ?>
                        <div class="mt-3">
                            <?php echo e($absensi->appends(request()->except('page'))->links()); ?>

                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css" rel="stylesheet" />
<style>
    .table-responsive {
        overflow-x: auto;
    }
    .modal-body img {
        cursor: pointer;
    }
    .modal-body img:hover {
        opacity: 0.9;
    }
    .btn-group {
        display: flex;
        gap: 5px;
    }
    .badge {
        padding: 8px 12px;
        font-size: 0.9em;
    }
    .tooltip {
        font-size: 0.9em;
    }
    .select2-container .select2-selection--single {
        height: 38px !important;
        border-color: #ced4da;
    }
    .select2-container--bootstrap4 .select2-selection--single {
        padding-top: 5px;
        padding-bottom: 5px;
    }
    .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
        line-height: 26px;
        padding-left: 12px;
        color: #495057;
    }
    .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
        height: 36px;
        width: 30px;
    }
    .select2-container--bootstrap4 .select2-selection {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    .input-group > .select2-container {
        width: auto !important;
        flex: 1 1 auto;
    }
    .input-group > .select2-container .select2-selection--single {
        height: 38px !important;
        line-height: 38px !important;
    }
    .input-group-append .btn {
        border-radius: 0;
    }
    .input-group-append .btn:last-child {
        border-top-right-radius: 0.25rem;
        border-bottom-right-radius: 0.25rem;
    }
    .empty-state {
        text-align: center;
        padding: 2rem;
    }
    .empty-state i {
        display: block;
        margin-bottom: 1rem;
        color: #6c757d;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Initialize Select2 for all select elements
    $('.select2').select2({
        theme: 'bootstrap4',
        allowClear: true,
        width: '100%'
    });

    // Set specific placeholders
    $('#employee_id').select2({
        theme: 'bootstrap4',
        placeholder: 'Pilih Pegawai',
        allowClear: true,
        width: '100%'
    });

    $('#unit_kerja_id').select2({
        theme: 'bootstrap4',
        placeholder: 'Pilih Unit Kerja',
        allowClear: true,
        width: '100%'
    });

    // Set default date values if not set
    if (!$('#tanggal_mulai').val()) {
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        $('#tanggal_mulai').val(firstDay.toISOString().split('T')[0]);
    }

    if (!$('#tanggal_selesai').val()) {
        const today = new Date();
        $('#tanggal_selesai').val(today.toISOString().split('T')[0]);
    }

    // Validate date range
    $('#tanggal_mulai, #tanggal_selesai').change(function() {
        const tanggalMulai = $('#tanggal_mulai').val();
        const tanggalSelesai = $('#tanggal_selesai').val();

        if (tanggalMulai && tanggalSelesai && tanggalMulai > tanggalSelesai) {
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai');
            $('#tanggal_mulai').val('');
            $('#tanggal_selesai').val('');
        }
    });
});

// Function to reset filter
function resetFilter() {
    $('#filterForm')[0].reset();
    $('.select2').val(null).trigger('change');

    // Set default dates
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    $('#tanggal_mulai').val(firstDay.toISOString().split('T')[0]);
    $('#tanggal_selesai').val(today.toISOString().split('T')[0]);

    // Submit form to reload page
    $('#filterForm').submit();
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/absensi/index.blade.php ENDPATH**/ ?>