<?php $__env->startSection('title', 'Mijn dashboard – FashionHub Studio'); ?>

<?php $__env->startSection('content'); ?>
  
  <?php if(auth()->user()->isAdmin()): ?>
    <div class="section" style="margin-top:0; border-left:4px solid var(--brand-500)">
      <div class="stack" style="justify-content:space-between; align-items:center">
        <div>
          <strong>Je bent ingelogd als admin.</strong>
          <span class="muted" style="margin-left:.5rem">Gebruik het admin dashboard om te beheren.</span>
        </div>
        <a class="btn btn-primary" href="<?php echo e(route('admin.dashboard')); ?>">Naar admin →</a>
      </div>
    </div>
  <?php endif; ?>

  <section class="section" style="margin-top:16px">
    <div class="stack" style="align-items:flex-start; gap:16px">
      <?php if(auth()->user()->profile_picture): ?>
        <img src="<?php echo e(asset('storage/' . auth()->user()->profile_picture)); ?>" alt="Profielfoto"
             style="width:96px; height:96px; border-radius:50%; object-fit:cover; border:1px solid rgba(255,255,255,.08)">
      <?php else: ?>
        <div class="card" style="width:96px; height:96px; border-radius:50%; display:grid; place-items:center">Geen foto</div>
      <?php endif; ?>

      <div class="card" style="flex:1">
        <div class="card-body">
          <h2 style="margin:0 0 .25rem 0">Welkom, <?php echo e(auth()->user()->name); ?></h2>
          <div class="grid" style="grid-template-columns: repeat(3,minmax(0,1fr)); gap:10px; margin-top:10px">
            <div class="section" style="padding:12px">
              <div class="muted" style="font-size:.85rem">Gebruikersnaam</div>
              <strong><?php echo e(auth()->user()->username); ?></strong>
            </div>
            <div class="section" style="padding:12px">
              <div class="muted" style="font-size:.85rem">E-mail</div>
              <strong><?php echo e(auth()->user()->email); ?></strong>
            </div>
            <div class="section" style="padding:12px">
              <div class="muted" style="font-size:.85rem">Geboortedatum</div>
              <strong>
                <?php echo e(auth()->user()->birthday ? \Carbon\Carbon::parse(auth()->user()->birthday)->format('d-m-Y') : 'Niet opgegeven'); ?>

              </strong>
            </div>
          </div>

          <div style="margin-top:12px">
            <div class="muted" style="margin-bottom:6px">Over mij</div>
            <div class="card" style="padding:12px"><?php echo e(auth()->user()->about ?: 'Geen extra info'); ?></div>
          </div>

          <div class="stack" style="justify-content:flex-end; margin-top:16px">
            <a class="btn btn-muted" href="<?php echo e(url('/orders')); ?>">Mijn bestellingen</a>
            <a class="btn btn-muted" href="<?php echo e(url('/cart')); ?>">Winkelmand</a>
            <a class="btn btn-primary" href="<?php echo e(route('user.edit')); ?>">Profiel bewerken</a>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/user/dashboard.blade.php ENDPATH**/ ?>