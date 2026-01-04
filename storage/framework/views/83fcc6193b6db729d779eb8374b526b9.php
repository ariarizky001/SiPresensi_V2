<?php $__env->startSection('title', 'Login - SiPresensi'); ?>

<?php $__env->startSection('content'); ?>
<div class="login-box">
  <div class="login-logo mb-4">
    <div class="text-center">
      <h1 class="siabsen-title mb-2">
        <span class="text-primary">Si</span><span class="text-dark">Presensi</span>
      </h1>
      <p class="siabsen-subtitle text-muted">Sistem Informasi Presensi</p>
    </div>
  </div>

  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Silahkan masuk sesuai akun anda</p>
        <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($item); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

      <form action="<?php echo e(route('login')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <div class="input-group mb-3">
          <input type="email" value="<?php echo e(old("email")); ?>" name="email" class="form-control" placeholder="Email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember">
              <label for="remember">Remember Me</label>
            </div>
          </div>
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="text-center mt-3">
    <small class="text-muted">&copy; <?php echo e(date('Y')); ?> SiPresensi - Sistem Informasi Absensi</small>
  </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
.login-box {
    width: 400px;
}

.siabsen-title {
    font-size: 3.5rem;
    font-weight: 700;
    letter-spacing: -1px;
    margin: 0;
    filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.1));
}

.siabsen-subtitle {
    font-size: 1.1rem;
    font-weight: 400;
    letter-spacing: 1px;
    margin: 0;
    position: relative;
    display: inline-block;
}

.siabsen-subtitle:before,
.siabsen-subtitle:after {
    content: '';
    position: absolute;
    height: 1px;
    background: #dee2e6;
    top: 50%;
    width: 30px;
}

.siabsen-subtitle:before {
    right: 100%;
    margin-right: 15px;
}

.siabsen-subtitle:after {
    left: 100%;
    margin-left: 15px;
}

.login-card-body {
    border-radius: 10px;
}

.card {
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    border: none;
    border-radius: 10px;
}

.input-group-text {
    border-radius: 5px;
}

.form-control {
    border-radius: 5px;
}

.btn {
    border-radius: 5px;
}

.alert {
    border-radius: 5px;
}

.alert ul {
    padding-left: 20px;
}

.login-box-msg {
    font-size: 0.95rem;
}

/* Animation for the title */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-logo {
    animation: fadeInDown 0.5s ease-out;
}
</style>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ProyekUtamaInformatika\Backend\proyekutamav2\resources\views/auth/login.blade.php ENDPATH**/ ?>