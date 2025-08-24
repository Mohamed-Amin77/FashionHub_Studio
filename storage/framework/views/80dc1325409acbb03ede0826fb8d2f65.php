<header class="site">
  <div class="container nav">
    <a href="<?php echo e(route('home')); ?>" class="brand">
      <span class="brand-logo" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
          <path d="M7 2h10l2 5H5l2-5zM4 9h16l-1.5 9.5A2 2 0 0 1 16.5 21h-9A2 2 0 0 1 5.5 18.5L4 9z"/>
        </svg>
      </span>
      <span>FashionHub <span style="color:var(--brand-400)">Studio</span></span>
    </a>

    <div class="stack" style="position:relative">
      <?php if(auth()->guard()->guest()): ?>
        <a class="btn btn-muted" href="<?php echo e(route('login')); ?>">Inloggen</a>
        <a class="btn btn-primary" href="<?php echo e(route('register')); ?>">Registreren</a>
      <?php else: ?>
        <?php if (! (auth()->user()->isAdmin())): ?>
        <a class="btn btn-muted" href="<?php echo e(url('/cart')); ?>">Mijn Winkelmand</a>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
          <?php echo csrf_field(); ?>
          <button class="btn btn-primary" type="submit">Uitloggen</button>
        </form>
      <?php endif; ?>

      <button id="menuToggle" class="menu-toggle" aria-expanded="false" aria-controls="menuPanel" aria-label="Open menu">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M3 6h18v2H3V6zm0 5.5h18v2H3v-2zM3 17h18v2H3v-2z"/>
        </svg>
      </button>

      <div id="menuPanel" class="menu-panel" role="menu" aria-labelledby="menuToggle">
        
        <div class="menu-section">
          <p class="menu-title">Publiek</p>
          <div class="menu-grid">
            <a class="menu-link" href="<?php echo e(route('home')); ?>">Home</a>
            <a class="menu-link" href="<?php echo e(route('products.index')); ?>">Shop</a>
            <a class="menu-link" href="<?php echo e(route('news.index')); ?>">Nieuws</a>
            <a class="menu-link" href="<?php echo e(route('faq.public')); ?>">FAQ</a>
            <a class="menu-link" href="<?php echo e(route('contact.form')); ?>">Contact</a>
          </div>
        </div>

        <!-- Alleen normale users -> registered -->
         <?php if(auth()->guard()->check()): ?>
          <?php if (! (auth()->user()->isAdmin())): ?>
            <div class="menu-section">
              <p class="menu-title">Account</p>
              <div class="menu-grid">
                <a class="menu-link" href="<?php echo e(url('/cart')); ?>">Winkelmand</a>
                <a class="menu-link" href="<?php echo e(url('/checkout')); ?>">Checkout</a>
                <a class="menu-link" href="<?php echo e(url('/orders')); ?>">Mijn bestellingen</a>
                <a class="menu-link" href="<?php echo e(route('user.dashboard')); ?>">Mijn profiel</a>
              </div>
            </div>
          <?php endif; ?>
        <?php endif; ?>

        <?php if(auth()->guard()->check()): ?>  <!-- Admins  -->
          <?php if(auth()->user()->isAdmin()): ?>
            <a class="menu-link" href="<?php echo e(url('/admin/dashboard')); ?>">Admin Dashboard</a>
          <?php endif; ?>
        <?php endif; ?>

        <?php if(auth()->guard()->guest()): ?>
          <div class="menu-section">
            <p class="menu-title">Account</p>
            <div class="menu-grid">
              <a class="menu-link" href="<?php echo e(route('login')); ?>">Inloggen</a>
              <a class="menu-link" href="<?php echo e(route('register')); ?>">Registreren</a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</header>
<?php /**PATH /home/sba/Laravel_FashionHub_Studio/resources/views/partials/header.blade.php ENDPATH**/ ?>