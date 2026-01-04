<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-9 mx-auto">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Edit Data Pegawai</h4>
                </div>

                <div class="card-body">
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

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <strong>Keterangan</strong><br>
                        Field yang ditandai dengan (<span class="text-danger font-weight-bold">*</span>) wajib diisi!
                    </div>

                    <form action="<?php echo e(route('pegawai.update', $pegawai->id)); ?>" method="POST" enctype="multipart/form-data" id="formEditPegawai">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="card card-outline card-primary mb-3">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-user-circle mr-2"></i> Informasi Dasar</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="nama" class="col-sm-3 col-form-label">Nama <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>
                                            <input type="text" name="nama" id="nama" class="form-control" value="<?php echo e(old('nama', $pegawai->nama)); ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="foto" class="col-sm-3 col-form-label">Foto</label>
                                    <div class="col-sm-9">
                                        <div class="custom-file">
                                            <input type="file" name="foto" class="custom-file-input" id="foto" accept="image/*">
                                            <label class="custom-file-label" for="foto">Pilih foto baru...</label>
                                        </div>
                                        <div id="previewContainer" class="mt-2">
                                            <?php if($pegawai->foto): ?>
                                                <div class="text-center mb-2">
                                                    <img src="<?php echo e(asset('uploads/pegawai/'.$pegawai->foto)); ?>" alt="Foto Pegawai" class="img-thumbnail" style="max-height: 150px; max-width: 100%;">
                                                    <p class="small text-muted mt-1">Foto saat ini</p>
                                                </div>
                                            <?php endif; ?>
                                            <div id="previewFoto" class="text-center" style="display:none">
                                                <img id="fotoPreview" src="" alt="Preview" style="max-height: 150px; max-width: 100%;" class="img-thumbnail">
                                                <p class="small text-muted mt-1">Foto baru</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="jabatan" class="col-sm-3 col-form-label">Jabatan <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                            </div>
                                            <input type="text" name="jabatan" class="form-control" value="<?php echo e(old('jabatan', $pegawai->jabatan)); ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="kode_unit" class="col-sm-3 col-form-label">Unit Kerja</label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                                            </div>
                                            <select name="kode_unit" id="kode_unit" class="form-control">
                                                <option value="">-- Pilih Unit Kerja --</option>
                                                <?php $__currentLoopData = \App\Models\UnitKerja::aktif()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($unit->kode_unit); ?>" <?php echo e(old('kode_unit', $pegawai->kode_unit) == $unit->kode_unit ? 'selected' : ''); ?>>
                                                        <?php echo e($unit->kode_unit); ?> - <?php echo e($unit->nama_unit); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle mr-1"></i> Pilih unit kerja tempat pegawai bekerja (opsional)
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card card-outline card-primary mb-3">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-address-card mr-2"></i> Kontak & Identitas</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="telepon" class="col-sm-3 col-form-label">No. Telp <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                            </div>
                                            <input type="text" name="telepon" class="form-control" value="<?php echo e(old('telepon', $pegawai->telepon)); ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="email" class="col-sm-3 col-form-label">Email <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            </div>
                                            <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $pegawai->email)); ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="nik" class="col-sm-3 col-form-label">NIK <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                            </div>
                                            <input type="text" name="nik" id="nik" class="form-control" value="<?php echo e($pegawai->nik); ?>" readonly>
                                            <div class="input-group-append">
                                                <span class="input-group-text bg-light"><i class="fas fa-lock text-secondary"></i></span>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted"><i class="fas fa-info-circle mr-1"></i> NIK tidak dapat diubah</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-3 mb-3">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fas fa-save mr-2"></i> Simpan Perubahan
                            </button>
                            <a href="<?php echo e(route('pegawai.index')); ?>" class="btn btn-secondary px-5 ml-2">
                                <i class="fas fa-times mr-2"></i> Batal
                            </a>
                        </div>
                    </form>

                    <!-- Danger Zone -->
                    <div class="card card-danger card-outline mt-4">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-exclamation-triangle"></i> Danger Zone</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Tindakan berikut ini dapat menyebabkan perubahan yang tidak dapat dikembalikan. Harap berhati-hati.</p>
                            <form action="<?php echo e(route('pegawai.reset-password', $pegawai->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mereset password user ini ke NIK pegawai? Tindakan ini tidak dapat dibatalkan.');">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-key mr-2"></i> Reset Password ke NIK
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fotoInput = document.getElementById('foto');
        const previewFoto = document.getElementById('previewFoto');
        const fotoPreview = document.getElementById('fotoPreview');

        // Preview foto yang dipilih
        fotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    fotoPreview.src = e.target.result;
                    previewFoto.style.display = 'block';
                }

                reader.readAsDataURL(file);

                // Update label dengan nama file
                const fileName = file.name;
                const nextSibling = this.nextElementSibling;
                nextSibling.innerText = fileName;
            } else {
                previewFoto.style.display = 'none';
            }
        });

        // Form validation with highlight effect
        $('#formEditPegawai').on('submit', function(e) {
            const requiredFields = $(this).find('[required]');
            let isValid = true;

            requiredFields.each(function() {
                if (!$(this).val()) {
                    isValid = false;
                    $(this).addClass('is-invalid').parent().append(
                        '<div class="invalid-feedback">Field ini wajib diisi!</div>'
                    );
                } else {
                    $(this).removeClass('is-invalid').addClass('is-valid');
                    $(this).siblings('.invalid-feedback').remove();
                }
            });

            if (!isValid) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: $('.is-invalid:first').offset().top - 100
                }, 500);
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.adminlte', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/pegawai/edit.blade.php ENDPATH**/ ?>