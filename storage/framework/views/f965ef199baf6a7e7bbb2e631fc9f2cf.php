<?php $__env->startSection('title', $product->name); ?>

<?php $__env->startSection('content'); ?>
  <section class="section" style="display:grid; gap:24px; grid-template-columns: 1fr 1fr">
    
    <div class="card" style="border:1px solid rgba(255,255,255,.08)">
      <div class="card-media" style="aspect-ratio: 4 / 5">
        <?php if($product->image): ?>
          <img src="<?php echo e(asset($product->image)); ?>" alt="<?php echo e($product->name); ?>" style="width:100%; height:100%; object-fit:cover">
        <?php else: ?>
          <div class="placeholder">Geen afbeelding</div>
        <?php endif; ?>
      </div>
    </div>

    
    <div>
      <a href="<?php echo e(route('products.index')); ?>" class="link" style="text-decoration:none"><span class="muted">← Terug naar shop</span></a>

      <h1 style="margin:.25rem 0 0"><?php echo e($product->name); ?></h1>
      <div class="stack" style="justify-content:space-between; margin:.5rem 0 1rem">
        <span class="muted"><?php echo e(ucfirst($product->category ?? 'Fashion')); ?></span>
        <span class="price" style="font-size:1.4rem">€<?php echo e(number_format($product->price, 2, ',', '.')); ?></span>
      </div>

      <p class="muted" style="margin:0 0 1rem">
        <?php echo e($product->description ?? '—'); ?>

      </p>

      <?php if(auth()->guard()->check()): ?>
        <form action="<?php echo e(route('cart.add')); ?>" method="POST" style="display:grid; gap:.75rem; max-width:420px">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">

          <div class="grid" style="grid-template-columns: 1fr 1fr; gap:.5rem">
            <input class="field" type="text" name="size"  placeholder="Maat"  required>
            <input class="field" type="text" name="color" placeholder="Kleur" required>
          </div>

          <div class="grid" style="grid-template-columns: 120px 1fr; gap:.5rem">
            <input class="field" type="number" name="quantity" min="1" value="1">
            <button class="btn btn-primary" type="submit">In winkelmand</button>
          </div>
        </form>
      <?php else: ?>
        <a class="btn btn-primary" href="<?php echo e(route('login')); ?>">Inloggen om te bestellen</a>
      <?php endif; ?>>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/products/show.blade.php ENDPATH**/ ?>