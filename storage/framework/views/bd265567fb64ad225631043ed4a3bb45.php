<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
        <img src="<?php echo e(asset('lte/dist/img/icon_menu.png')); ?>" alt="SiPresensi" class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-light">SiPresensi</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?php echo e(asset('lte/dist/img/admin_logo.png')); ?>" alt="Admin" class="img-circle elevation-2" style="width: 2.1rem; height: 2.1rem; object-fit: cover;">
            </div>
            <div class="info">
                <a href="#" class="d-block"><?php echo e(Auth::user()->name); ?></a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="<?php echo e(route('admin')); ?>" class="nav-link <?php echo e(request()->is('admin') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item has-treeview <?php echo e(request()->is('admin/position*') || request()->is('admin/jamkerja*') || request()->is('admin/pegawai*') || request()->is('admin/unitkerja*') ? 'menu-open' : ''); ?>">
                    <a href="#" class="nav-link <?php echo e(request()->is('admin/position*') || request()->is('admin/jamkerja*') || request()->is('admin/pegawai*') || request()->is('admin/unitkerja*') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-th"></i>
                        <p>
                            Master
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview pl-3">
                        <li class="nav-item">
                            <a href="<?php echo e(route('lokasi.index')); ?>" class="nav-link <?php echo e(request()->is('admin/lokasi*') ? 'active' : ''); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Lokasi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('jamkerja.index')); ?>" class="nav-link <?php echo e(request()->is('admin/jamkerja*') ? 'active' : ''); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Jam Kerja</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('unitkerja.index')); ?>" class="nav-link <?php echo e(request()->is('admin/unitkerja*') ? 'active' : ''); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Unit Kerja</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('pegawai.index')); ?>" class="nav-link <?php echo e(request()->is('admin/pegawai*') && !request()->is('admin/akses-akun-pegawai*') ? 'active' : ''); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Pegawai</p>
                            </a>
                        </li>
                    </ul>
                </li>

                
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.akses-akun-pegawai.index')); ?>" class="nav-link <?php echo e(request()->is('admin/akses-akun-pegawai*') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-user-shield"></i>
                        <p>Akses Akun Pegawai</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('cuti.index')); ?>" class="nav-link <?php echo e(request()->is('admin/cuti') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-calendar-minus"></i>
                        <p>Permohonan Cuti</p>
                    </a>
                </li>
                <li class="nav-item has-treeview <?php echo e(request()->is('admin/absensi*') || request()->is('admin/rekap-absensi*') ? 'menu-open' : ''); ?>">
                    <a href="#" class="nav-link <?php echo e(request()->is('admin/absensi*') || request()->is('admin/rekap-absensi*') ? 'active' : ''); ?>">
                        <i class="nav-icon fas fa-check-circle"></i>
                        <p>
                            Absensi
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview pl-3">
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.absensi')); ?>" class="nav-link <?php echo e(request()->is('admin/absensi') && !request()->is('admin/rekap-absensi*') ? 'active' : ''); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Absensi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.rekap-absensi.index')); ?>" class="nav-link <?php echo e(request()->is('admin/rekap-absensi*') ? 'active' : ''); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Rekap Absensi</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
<?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/layouts/partials/sidebar.blade.php ENDPATH**/ ?>