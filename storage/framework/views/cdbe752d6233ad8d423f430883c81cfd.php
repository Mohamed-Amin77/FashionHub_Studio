<!-- <nav class="container" style="display:flex; gap:.35rem; padding-block:10px; justify-content:center; flex-wrap:wrap">
  <a class="link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Home</a>
  <a class="link <?php echo e(request()->routeIs('news.*') ? 'active' : ''); ?>" href="<?php echo e(route('news.index')); ?>">Nieuws</a>
  <a class="link <?php echo e(request()->routeIs('faq.*') ? 'active' : ''); ?>" href="<?php echo e(route('faq.public')); ?>">FAQ</a>
  <a class="link <?php echo e(request()->routeIs('contact.*') ? 'active' : ''); ?>" href="<?php echo e(route('contact.form')); ?>">Contact</a> -->

  <!-- Authenticated users -->
  <!-- <?php if(auth()->guard()->check()): ?>
    <a class="link <?php echo e(request()->is('cart') ? 'active' : ''); ?>" href="<?php echo e(url('/cart')); ?>">Winkelmand</a>
    <a class="link <?php echo e(request()->is('checkout') ? 'active' : ''); ?>" href="<?php echo e(url('/checkout')); ?>">Checkout</a>
    <a class="link <?php echo e(request()->routeIs('orders.*') && !request()->is('admin/orders*') ? 'active' : ''); ?>" href="<?php echo e(url('/orders')); ?>">Mijn bestellingen</a>
  <?php endif; ?> -->

  <!-- Admin -->
  <!-- <?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->isAdmin()): ?>
      <a class="link <?php echo e(request()->is('admin/*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">Admin</a>
    <?php endif; ?>
  <?php endif; ?> -->

  
  <!-- <?php if(auth()->guard()->check()): ?>
    <a class="link <?php echo e(request()->routeIs('user.*') ? 'active' : ''); ?>" href="<?php echo e(route('user.dashboard')); ?>">Dashboard</a>
  <?php endif; ?>
</nav> -->
<?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/partials/navbar.blade.php ENDPATH**/ ?>