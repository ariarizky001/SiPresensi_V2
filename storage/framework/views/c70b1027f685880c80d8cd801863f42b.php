<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-9 mx-auto">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Tambah Pegawai Baru</h4>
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

                    <form action="<?php echo e(route('pegawai.store')); ?>" method="POST" enctype="multipart/form-data" id="formTambahPegawai">
                        <?php echo csrf_field(); ?>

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
                                            <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama lengkap pegawai" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="foto" class="col-sm-3 col-form-label">Foto</label>
                                    <div class="col-sm-9">
                                        <div class="custom-file">
                                            <input type="file" name="foto" class="custom-file-input" id="foto" accept="image/*">
                                            <label class="custom-file-label" for="foto">Pilih foto...</label>
                                        </div>
                                        <div id="previewFoto" class="mt-2 text-center" style="display:none">
                                            <img id="fotoPreview" src="" alt="Preview" style="max-height: 150px; max-width: 100%;" class="img-thumbnail">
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
                                            <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Staf Administrasi" required>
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
                                                    <option value="<?php echo e($unit->kode_unit); ?>" <?php echo e(old('kode_unit') == $unit->kode_unit ? 'selected' : ''); ?>>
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
                                            <input type="text" name="telepon" class="form-control" placeholder="08xx..." required>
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
                                            <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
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
                                            <input type="text" name="nik" id="nik" class="form-control" placeholder="Masukkan NIK..." required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card card-outline card-primary mb-3">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="fas fa-user-lock mr-2"></i> Akun Pengguna</h5>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="buat_akun" name="buat_akun">
                                        <label class="custom-control-label" for="buat_akun">Aktifkan</label>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body" id="userFields" style="display: none;">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Data akun akan dibuat otomatis berdasarkan informasi pegawai
                                </div>

                                <div class="form-group row">
                                    <label for="user_nama" class="col-sm-3 col-form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>
                                            <input type="text" name="user_nama" id="user_nama" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="username" class="col-sm-3 col-form-label">Username <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                            </div>
                                            <input type="text" name="username" id="username" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="password" class="col-sm-3 col-form-label">Password <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            </div>
                                            <input type="password" name="password" id="password" class="form-control" readonly>
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted"><i class="fas fa-info-circle mr-1"></i> Password otomatis sama dengan username (NIK)</small>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="role" class="col-sm-3 col-form-label">Role <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                                            </div>
                                            <select name="role" id="role" class="form-control" required>
                                                <option value="">-- Pilih Role --</option>
                                                <option value="user">User</option>
                                                <option value="admin">Admin</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-3 mb-3">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fas fa-save mr-2"></i> Simpan Data
                            </button>
                            <a href="<?php echo e(route('pegawai.index')); ?>" class="btn btn-secondary px-5 ml-2">
                                <i class="fas fa-times mr-2"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('buat_akun');
        const userFields = document.getElementById('userFields');

        const namaInput = document.getElementById('nama');
        const userNamaInput = document.getElementById('user_nama');

        const nikInput = document.getElementById('nik');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');

        const roleSelect = document.getElementById('role');
        const togglePassword = document.getElementById('togglePassword');
        const fotoInput = document.getElementById('foto');
        const previewFoto = document.getElementById('previewFoto');
        const fotoPreview = document.getElementById('fotoPreview');

        // Animasi toggle saat menampilkan/menyembunyikan field akun user
        function updateUserFields() {
            if (checkbox.checked) {
                $(userFields).slideDown(300);
                userNamaInput.value = namaInput.value;
                usernameInput.value = nikInput.value;
                passwordInput.value = nikInput.value;

                userNamaInput.setAttribute('required', 'required');
                usernameInput.setAttribute('required', 'required');
                passwordInput.setAttribute('required', 'required');
                roleSelect.setAttribute('required', 'required');
            } else {
                $(userFields).slideUp(300);

                userNamaInput.value = '';
                usernameInput.value = '';
                passwordInput.value = '';
                roleSelect.value = '';

                userNamaInput.removeAttribute('required');
                usernameInput.removeAttribute('required');
                passwordInput.removeAttribute('required');
                roleSelect.removeAttribute('required');
            }
        }

        // Toggle password visibility
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Change icon
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });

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

        checkbox.addEventListener('change', updateUserFields);

        namaInput.addEventListener('input', function () {
            if (checkbox.checked) {
                userNamaInput.value = this.value;
            }
        });

        nikInput.addEventListener('input', function () {
            if (checkbox.checked) {
                usernameInput.value = this.value;
                passwordInput.value = this.value;
            }
        });

        // Form validation with highlight effect
        $('#formTambahPegawai').on('submit', function(e) {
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

        // Initialize with proper status
        updateUserFields();
    });
</script>
<?php $__env->stopPush(); ?>



<?php echo $__env->make('layouts.adminlte', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/admin/pegawai/create.blade.php ENDPATH**/ ?>