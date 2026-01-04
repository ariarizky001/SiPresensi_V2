<?php $__env->startSection('title', 'Daftar Lokasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="fas fa-map-marker-alt text-danger mr-2"></i> Daftar Lokasi
                </h3>
                <div>
                    <a href="<?php echo e(route('lokasi.create')); ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle"></i> Tambah Lokasi
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-white border-right-0">
                        <i class="fas fa-search text-primary"></i>
                    </span>
                </div>
                <input type="text" id="searchInput" class="form-control border-left-0" placeholder="Cari lokasi...">
            </div>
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

    <!-- Table View -->
    <div id="tableView" class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover" id="locationTable">
                <thead>
                    <tr class="bg-light">
                        <th class="text-center" width="5%">No</th>
                        <th width="20%">Kota</th>
                        <th width="40%">Alamat</th>
                        <th width="20%">Koordinat</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $lokasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="location-row" data-kota="<?php echo e($item->kota); ?>">
                        <td class="text-center"><?php echo e($index + 1); ?></td>
                        <td>
                            <span class="font-weight-bold"><?php echo e($item->kota); ?></span>
                        </td>
                        <td>
                            <div class="text-truncate" style="max-width: 300px;" data-toggle="tooltip" title="<?php echo e($item->alamat); ?>">
                                <?php echo e($item->alamat); ?>

                            </div>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-info show-coordinates"
                                   data-lat="<?php echo e($item->latitude); ?>"
                                   data-lng="<?php echo e($item->longitude); ?>"
                                   data-kota="<?php echo e($item->kota); ?>"
                                   data-toggle="tooltip"
                                   title="Lihat di peta">
                                <i class="fas fa-map-pin"></i>
                                <?php if(strlen($item->latitude) > 8): ?>
                                    <?php echo e(substr($item->latitude, 0, 8)); ?>...
                                <?php else: ?>
                                    <?php echo e($item->latitude); ?>

                                <?php endif; ?>,
                                <?php if(strlen($item->longitude) > 8): ?>
                                    <?php echo e(substr($item->longitude, 0, 8)); ?>...
                                <?php else: ?>
                                    <?php echo e($item->longitude); ?>

                                <?php endif; ?>
                            </button>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo e(route('lokasi.edit', $item->id)); ?>" class="btn btn-info" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger delete-btn"
                                        data-id="<?php echo e($item->id); ?>"
                                        data-kota="<?php echo e($item->kota); ?>"
                                        data-toggle="tooltip"
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                                <h5>Belum ada data lokasi</h5>
                                <p class="text-muted">Tambahkan lokasi dengan mengklik tombol tambah lokasi di atas</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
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
                <p>Apakah Anda yakin ingin menghapus lokasi <span id="locationName" class="font-weight-bold"></span>?</p>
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

<!-- Modal for Coordinates -->
<div class="modal fade" id="coordinatesModal" tabindex="-1" role="dialog" aria-labelledby="coordinatesModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="coordinatesModalLabel">Detail Koordinat</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Latitude</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-map-marker"></i></span>
                                </div>
                                <input type="text" id="modalLat" class="form-control" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Longitude</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-map-marker"></i></span>
                                </div>
                                <input type="text" id="modalLng" class="form-control" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <a id="googleMapsLink" href="#" target="_blank" class="btn btn-primary">
                    <i class="fas fa-external-link-alt mr-1"></i> Buka di Google Maps
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .location-row {
        animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .empty-state {
        padding: 20px;
        text-align: center;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Search functionality
    $('#searchInput').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('.location-row').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // Delete confirmation
    $('.delete-btn').click(function() {
        var id = $(this).data('id');
        var kota = $(this).data('kota');
        $('#locationName').text(kota);
        $('#deleteForm').attr('action', '/admin/lokasi/' + id);
        $('#deleteModal').modal('show');
    });

    // Show coordinates modal
    $('.show-coordinates').click(function() {
        var lat = $(this).data('lat');
        var lng = $(this).data('lng');
        var kota = $(this).data('kota');

        $('#modalLat').val(lat);
        $('#modalLng').val(lng);
        $('#coordinatesModalLabel').text('Koordinat ' + kota);
        $('#googleMapsLink').attr('href', `https://www.google.com/maps?q=${lat},${lng}`);

        $('#coordinatesModal').modal('show');
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/lokasi/index.blade.php ENDPATH**/ ?>