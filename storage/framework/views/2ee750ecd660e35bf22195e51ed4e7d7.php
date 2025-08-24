<?php $__env->startSection('title', 'FashionHub'); ?>

<?php $__env->startSection('content'); ?>
  
  <section class="section" style="margin-top:0">
    <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
      <h2 style="margin:0">Onze Collectie</h2>
      <a href="<?php echo e(route('products.index')); ?>" style="text-decoration:none"><span class="muted">Bekijk alles →</span></a>
    </div>

    <div class="grid grid-3">
      <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="card">
          <a href="<?php echo e(route('products.show', $product->slug ?? $product->id)); ?>" style="text-decoration:none; color:inherit">
            <div class="card-media">
              <?php if($product->image): ?>
                <img src="<?php echo e(asset($product->image)); ?>" alt="<?php echo e($product->name); ?>" style="width:100%; height:100%; object-fit:cover">
              <?php else: ?>
                <div style="width:100%; height:100%; display:grid; place-items:center; color:#6b7280; background:#f3f4f6">Geen afbeelding</div>
              <?php endif; ?>
            </div>
            <div class="card-body">
              <strong><?php echo e($product->name); ?></strong>
              <div class="stack" style="justify-content:space-between">
                <span class="muted"><?php echo e(ucfirst($product->category ?? 'Fashion')); ?></span>
                <span class="price">€<?php echo e(number_format($product->price, 2, ',', '.')); ?></span>
              </div>
            </div>
          </a>

          <?php if(auth()->guard()->check()): ?>
            <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="product-form">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
              <input type="hidden" name="color" value="default">
              <input class="field" type="text" name="size" placeholder="Maat" required>
              <input class="field qty" type="number" name="quantity" min="1" value="1">
              <button class="btn btn-primary" type="submit">In winkelmand</button>
            </form>
          <?php else: ?>
            <div style="padding: 0 14px 14px 14px">
              <a class="btn btn-primary" href="<?php echo e(route('login')); ?>" style="width:100%">Inloggen om te bestellen</a>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="muted" style="text-align:center">Sorry, momenteel geen producten beschikbaar.</p>
      <?php endif; ?>
    </div>
  </section>

  
  <section class="section" style="margin-top:24px">
    <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
      <h2 style="margin:0">Laatste nieuws</h2>
      <a href="<?php echo e(route('news.index')); ?>" style="text-decoration:none"><span class="muted">Alle nieuws →</span></a>
    </div>

    <div class="grid grid-3">
      <?php $__currentLoopData = $newsItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="card">
          <a href="<?php echo e(route('news.show', $item)); ?>" style="text-decoration:none; color:inherit">
            <div class="card-media" style="aspect-ratio: 16 / 10">
              <?php if($item->image_path): ?>
                <img src="<?php echo e(asset('storage/'.$item->image_path)); ?>" alt="<?php echo e($item->title); ?>" style="width:100%; height:100%; object-fit:cover">
              <?php else: ?>
                <div style="width:100%; height:100%; display:grid; place-items:center; color:#6b7280; background:#f3f4f6">Geen afbeelding</div>
              <?php endif; ?>
            </div>
            <div class="card-body">
              <strong><?php echo e($item->title); ?></strong>
              <p class="muted" style="margin:.25rem 0"><?php echo e(Str::limit(strip_tags($item->content), 100)); ?></p>
              <small class="muted"><?php echo e(optional($item->published_at)->format('d-m-Y')); ?></small>
            </div>
          </a>
        </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/welcome.blade.php ENDPATH**/ ?>