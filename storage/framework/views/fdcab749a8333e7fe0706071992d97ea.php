<?php $__env->startSection('title', 'Inloggen – FashionHub Studio.'); ?>

<?php $__env->startSection('content'); ?>
  <section class="section" style="max-width:420px; margin:28px auto;">
    <h1 style="margin:0 0 12px; font-weight:800;">Inloggen</h1>
    <p class="muted" style="margin:0 0 16px;">Welkom terug! Log in om verder te gaan.</p>

    <?php if($errors->any()): ?>
      <div style="background:#1a1212; border:1px solid #4a2323; color:#f2b8b5; padding:12px; border-radius:12px; margin-bottom:12px">
        <ul style="margin:0; padding-left:18px;">
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>" class="stack" style="flex-direction:column; gap:12px;">
      <?php echo csrf_field(); ?>

      <div>
        <label for="email" class="muted" style="display:block; margin-bottom:6px;">E-mailadres</label>
        <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus class="field">
      </div>

      <div>
        <label for="password" class="muted" style="display:block; margin-bottom:6px;">Wachtwoord</label>
        <input id="password" type="password" name="password" required class="field">
      </div>

      <div class="stack" style="justify-content:space-between; align-items:center; margin-top:4px;">
        <label class="muted" style="font-size:.95rem;">
          <input type="checkbox" name="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>> Onthoud mij
        </label>
        <?php if(Route::has('password.request')): ?>
          <a class="menu-link" href="<?php echo e(route('password.request')); ?>" style="padding:0; border-radius:0;">Wachtwoord vergeten?</a>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Inloggen</button>

      <p class="muted" style="text-align:center; margin-top:4px;">
        Nog geen account?
        <a class="menu-link" href="<?php echo e(route('register')); ?>" style="padding:0; border-radius:0;">Registreer hier</a>
      </p>
    </form>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/auth/login.blade.php ENDPATH**/ ?>