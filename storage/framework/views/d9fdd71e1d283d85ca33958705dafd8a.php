<?php $__env->startSection('content'); ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Rekap Absensi</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin')); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Rekap Absensi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Filter Form -->
            <div class="row">
                <div class="col-12">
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
                            <form id="filterForm">
                                <!-- Baris Pertama: Filter Pegawai dan Unit Kerja -->
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="unit_kerja_id">Unit Kerja</label>
                                            <select class="form-control select2" id="unit_kerja_id" name="unit_kerja_id">
                                                <option value="">Pilih Unit Kerja</option>
                                                <?php $__currentLoopData = $unitKerjas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unitKerja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($unitKerja->id); ?>"><?php echo e($unitKerja->nama_unit); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="pegawai_id">Pegawai</label>
                                            <select class="form-control select2" id="pegawai_id" name="pegawai_id">
                                                <option value="">Pilih Pegawai</option>
                                                <?php $__currentLoopData = $pegawais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pegawai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($pegawai->id); ?>"><?php echo e($pegawai->nama); ?> (<?php echo e($pegawai->nik); ?>)</option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select class="form-control" id="status" name="status">
                                                <option value="">Semua Status</option>
                                                <option value="hadir">Hadir</option>
                                                <option value="terlambat">Terlambat</option>
                                                <option value="alpha">Alpha</option>
                                                <option value="izin">Izin</option>
                                                <option value="sakit">Sakit</option>
                                                <option value="cuti">Cuti</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Baris Kedua: Tanggal dan Tombol -->
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="tanggal_mulai">Tanggal Mulai</label>
                                            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                                        </div>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <div class="form-group w-100 text-center">
                                            <label>&nbsp;</label>
                                            <div class="form-control-plaintext">sampai</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="tanggal_selesai">Tanggal Selesai</label>
                                            <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <div>
                                                <button type="button" class="btn btn-success btn-block" id="btnCari">
                                                    <i class="fas fa-search"></i> Cari
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <div>
                                                <button type="button" class="btn btn-secondary btn-block" id="btnReset">
                                                    <i class="fas fa-undo"></i> Reset
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Download Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="btn-group" id="downloadGroup" style="display: none;">
                                        <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" id="btnDownloadPegawai">
                                            <i class="fas fa-download"></i> Download Per Pegawai
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" id="downloadPegawaiPdf">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </a>
                                            <a class="dropdown-item" href="#" id="downloadPegawaiExcel">
                                                <i class="fas fa-file-excel"></i> Excel
                                            </a>
                                        </div>

                                        <button type="button" class="btn btn-secondary dropdown-toggle ml-2" data-toggle="dropdown" id="btnDownloadOPD">
                                            <i class="fas fa-download"></i> Download Per OPD
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" id="downloadOPDPdf">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </a>
                                            <a class="dropdown-item" href="#" id="downloadOPDExcel">
                                                <i class="fas fa-file-excel"></i> Excel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <div class="form-group d-inline-block mb-0">
                                        <label class="mr-2">Tampilkan</label>
                                        <select class="form-control d-inline-block" style="width: auto;" id="entriesPerPage">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                        <span class="ml-2">entri</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="tabelDataAbsensi">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th style="width: 5%;">NO</th>
                                            <th style="width: 15%;">TANGGAL</th>
                                            <th style="width: 20%;">ABSENSI</th>
                                            <th style="width: 15%;">MASUK</th>
                                            <th style="width: 15%;">PULANG</th>
                                            <th style="width: 15%;">STATUS</th>
                                            <th style="width: 15%;">LOKASI</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyAbsensi">
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="fas fa-calendar-times fa-2x text-muted"></i>
                                                <p class="mt-2 text-muted">Tidak ditemukan data yang sesuai</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div id="loadingAbsensi" class="text-center py-4" style="display: none;">
                                <i class="fas fa-spinner fa-spin fa-2x"></i>
                                <p class="mt-2">Memuat data...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tips Penggunaan -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-lightbulb text-warning"></i> Tips Penggunaan
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <ul class="mb-0">
                                    <li><strong>Filter Unit Kerja:</strong> Ketika memilih unit kerja, dropdown pegawai akan menampilkan hanya pegawai yang berada di unit kerja tersebut</li>
                                    <li><strong>Filter Pegawai:</strong> Jika ingin melihat data spesifik pegawai, pilih pegawai setelah memilih unit kerja</li>
                                    <li><strong>Data Kosong:</strong> Jika tidak ada data yang sesuai dengan filter, tabel akan menampilkan pesan "Tidak ditemukan data yang sesuai"</li>
                                    <li><strong>Download:</strong> Tombol download akan muncul setelah data berhasil dimuat sesuai dengan filter yang dipilih</li>
                                    <li><strong>Validasi:</strong> Pastikan tanggal mulai tidak lebih besar dari tanggal selesai</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih...',
        allowClear: true
    });

    // Filter pegawai berdasarkan unit kerja
    $('#unit_kerja_id').on('change', function() {
        const unitKerjaId = $(this).val();

        if (unitKerjaId) {
            // Clear pegawai selection
            $('#pegawai_id').val('').trigger('change');

            // Load pegawai berdasarkan unit kerja
            loadPegawaiByUnitKerja(unitKerjaId);
        } else {
            // Load semua pegawai
            loadAllPegawai();
        }
    });

    // Reset pegawai dropdown when unit kerja is cleared
    $('#unit_kerja_id').on('select2:clear', function() {
        loadAllPegawai();
    });

    // Set default dates
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

    $('#tanggal_mulai').val(firstDay.toISOString().split('T')[0]);
    $('#tanggal_selesai').val(lastDay.toISOString().split('T')[0]);

    // Function to load all pegawai
    function loadAllPegawai() {
        const pegawaiOptions = `
            <option value="">Pilih Pegawai</option>
            <?php $__currentLoopData = $pegawais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pegawai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($pegawai->id); ?>"><?php echo e($pegawai->nama); ?> (<?php echo e($pegawai->nik); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        `;
        $('#pegawai_id').html(pegawaiOptions);
    }

    // Function to load pegawai by unit kerja
    function loadPegawaiByUnitKerja(unitKerjaId) {
        $.get('<?php echo e(route("admin.rekap-absensi.get-pegawai-by-unit")); ?>', { unit_kerja_id: unitKerjaId })
            .done(function(response) {
                if (response.success && response.data) {
                    let pegawaiOptions = '<option value="">Pilih Pegawai</option>';
                    response.data.forEach(function(pegawai) {
                        pegawaiOptions += `<option value="${pegawai.id}">${pegawai.nama} (${pegawai.nik})</option>`;
                    });
                    $('#pegawai_id').html(pegawaiOptions);
                } else {
                    $('#pegawai_id').html('<option value="">Tidak ada pegawai</option>');
                }
            })
            .fail(function() {
                $('#pegawai_id').html('<option value="">Error loading pegawai</option>');
            });
    }

    // Reset button
    $('#btnReset').click(function() {
        $('#filterForm')[0].reset();
        $('#pegawai_id').val('').trigger('change');
        $('#unit_kerja_id').val('').trigger('change');
        $('#downloadGroup').hide();

        // Set default dates again
        $('#tanggal_mulai').val(firstDay.toISOString().split('T')[0]);
        $('#tanggal_selesai').val(lastDay.toISOString().split('T')[0]);

        // Reload all pegawai
        loadAllPegawai();

        // Reset table
        $('#tbodyAbsensi').html(`
            <tr>
                <td colspan="7" class="text-center py-4">
                    <i class="fas fa-calendar-times fa-2x text-muted"></i>
                    <p class="mt-2 text-muted">Tidak ditemukan data yang sesuai</p>
                </td>
            </tr>
        `);
    });

    // Tombol Cari
    $('#btnCari').click(function() {
        if (!validateFilter()) return;

        const pegawaiId = $('#pegawai_id').val();
        const unitKerjaId = $('#unit_kerja_id').val();

        if (!pegawaiId && !unitKerjaId) {
            alert('Pilih pegawai atau unit kerja terlebih dahulu');
            return;
        }

        // Jika pegawai dipilih, load data per pegawai
        if (pegawaiId) {
            loadAbsensiData();
        }
        // Jika unit kerja dipilih (tanpa pegawai spesifik), load data per unit kerja
        else if (unitKerjaId) {
            loadAbsensiDataOPD();
        }
    });

    // Download functions
    $('#downloadPegawaiPdf').click(function(e) {
        e.preventDefault();
        downloadRekap('pegawai', 'pdf');
    });

    $('#downloadPegawaiExcel').click(function(e) {
        e.preventDefault();
        downloadRekap('pegawai', 'excel');
    });

    $('#downloadOPDPdf').click(function(e) {
        e.preventDefault();
        downloadRekap('opd', 'pdf');
    });

    $('#downloadOPDExcel').click(function(e) {
        e.preventDefault();
        downloadRekap('opd', 'excel');
    });

    function validateFilter() {
        const tanggalMulai = $('#tanggal_mulai').val();
        const tanggalSelesai = $('#tanggal_selesai').val();

        if (!tanggalMulai || !tanggalSelesai) {
            alert('Tanggal mulai dan tanggal selesai harus diisi');
            return false;
        }

        if (new Date(tanggalMulai) > new Date(tanggalSelesai)) {
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai');
            return false;
        }

        return true;
    }

    function loadAbsensiData() {
        $('#loadingAbsensi').show();
        $('#downloadGroup').hide();

        const formData = {
            tanggal_mulai: $('#tanggal_mulai').val(),
            tanggal_selesai: $('#tanggal_selesai').val(),
            pegawai_id: $('#pegawai_id').val(),
            status: $('#status').val()
        };

        $.get('<?php echo e(route("admin.rekap-absensi.get-data")); ?>', formData)
            .done(function(response) {
                $('#loadingAbsensi').hide();

                if (response.success && response.data) {
                    let tableRows = '';

                    if (response.data.length > 0) {
                        response.data.forEach(function(item, index) {
                            const statusClass = getStatusClass(item.status);
                            tableRows += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${item.tanggal}</td>
                                    <td>${item.nama}</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>
                                        <span class="badge badge-${statusClass}">
                                            ${item.status}
                                        </span>
                                    </td>
                                    <td>${item.lokasi}</td>
                                </tr>
                            `;
                        });

                        $('#tbodyAbsensi').html(tableRows);
                        $('#btnDownloadPegawai').show();
                        $('#btnDownloadOPD').hide();
                        $('#downloadGroup').show();
                    } else {
                        $('#tbodyAbsensi').html(`
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-calendar-times fa-2x text-muted"></i>
                                    <p class="mt-2 text-muted">Tidak ditemukan data yang sesuai</p>
                                </td>
                            </tr>
                        `);
                    }
                } else {
                    $('#tbodyAbsensi').html(`
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-calendar-times fa-2x text-muted"></i>
                                <p class="mt-2 text-muted">Tidak ditemukan data yang sesuai</p>
                            </td>
                        </tr>
                    `);
                }
            })
            .fail(function() {
                $('#loadingAbsensi').hide();
                alert('Gagal memuat data absensi');
            });
    }

    function loadAbsensiDataOPD() {
        $('#loadingAbsensi').show();
        $('#downloadGroup').hide();

        const formData = {
            tanggal_mulai: $('#tanggal_mulai').val(),
            tanggal_selesai: $('#tanggal_selesai').val(),
            unit_kerja_id: $('#unit_kerja_id').val(),
            status: $('#status').val()
        };

        $.get('<?php echo e(route("admin.rekap-absensi.get-data-opd")); ?>', formData)
            .done(function(response) {
                $('#loadingAbsensi').hide();

                if (response.success && response.data) {
                    let tableRows = '';

                    if (response.data.length > 0) {
                        response.data.forEach(function(item, index) {
                            const statusClass = getStatusClass(item.status);
                            tableRows += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${item.tanggal}</td>
                                    <td>${item.nama}</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>
                                        <span class="badge badge-${statusClass}">
                                            ${item.status}
                                        </span>
                                    </td>
                                    <td>${item.lokasi}</td>
                                </tr>
                            `;
                        });

                        $('#tbodyAbsensi').html(tableRows);
                        $('#btnDownloadPegawai').hide();
                        $('#btnDownloadOPD').show();
                        $('#downloadGroup').show();
                    } else {
                        $('#tbodyAbsensi').html(`
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-calendar-times fa-2x text-muted"></i>
                                    <p class="mt-2 text-muted">Tidak ditemukan data yang sesuai</p>
                                </td>
                            </tr>
                        `);
                    }
                } else {
                    $('#tbodyAbsensi').html(`
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-calendar-times fa-2x text-muted"></i>
                                <p class="mt-2 text-muted">Tidak ditemukan data yang sesuai</p>
                            </td>
                        </tr>
                    `);
                }
            })
            .fail(function() {
                $('#loadingAbsensi').hide();
                alert('Gagal memuat data absensi');
            });
    }

    function downloadRekap(type, format) {
        if (!validateFilter()) return;

        let formData = {
            tanggal_mulai: $('#tanggal_mulai').val(),
            tanggal_selesai: $('#tanggal_selesai').val(),
            status: $('#status').val(),
            format: format
        };

        let url = '';
        const pegawaiId = $('#pegawai_id').val();
        const unitKerjaId = $('#unit_kerja_id').val();

        if (type === 'pegawai') {
            if (!pegawaiId) {
                alert('Pilih pegawai terlebih dahulu');
                return;
            }
            formData.pegawai_id = pegawaiId;
            url = '<?php echo e(route("admin.rekap-absensi.generate-per-pegawai")); ?>';
        } else {
            if (!unitKerjaId) {
                alert('Pilih unit kerja terlebih dahulu');
                return;
            }
            formData.unit_kerja_id = unitKerjaId;
            url = '<?php echo e(route("admin.rekap-absensi.generate-per-opd")); ?>';
        }

        // Create form and submit
        const form = $('<form>', {
            method: 'POST',
            action: url
        });

        // Add CSRF token
        form.append($('<input>', {
            type: 'hidden',
            name: '_token',
            value: '<?php echo e(csrf_token()); ?>'
        }));

        // Add form data
        Object.keys(formData).forEach(function(key) {
            form.append($('<input>', {
                type: 'hidden',
                name: key,
                value: formData[key]
            }));
        });

        $('body').append(form);
        form.submit();
        form.remove();
    }

    function getStatusClass(status) {
        const statusMap = {
            'Hadir': 'success',
            'Terlambat': 'warning',
            'Alpha': 'danger',
            'Izin': 'info',
            'Sakit': 'secondary',
            'Cuti': 'primary'
        };
        return statusMap[status] || 'secondary';
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.adminlte', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/rekap-absensi/index.blade.php ENDPATH**/ ?>