<?php $__env->startSection('title', 'Producten beheren – Admin'); ?>

<?php $__env->startSection('content'); ?>
  <article class="card">
    <div class="card-body">
      <div class="stack" style="justify-content:space-between; align-items:center; margin-bottom:12px">
        <h3 style="margin:0">Product-overzicht</h3>
        <a class="btn btn-primary" href="<?php echo e(route('admin.products.create')); ?>">+ Nieuw product</a>
      </div>

      <?php if(session('success')): ?>
        <div style="background:#0f1a13; border:1px solid #1b3f2a; color:#0f5132; padding:12px; border-radius:12px; margin-bottom:12px">
          <?php echo e(session('success')); ?>

        </div>
      <?php endif; ?>

      <?php if($products->isEmpty()): ?>
        <p class="muted">Geen producten gevonden.</p>
      <?php else: ?>
        <table style="width:100%; border-collapse:collapse;">
          <thead>
            <tr>
              <th style="padding:.6rem; text-align:left;">Foto</th>
              <th style="padding:.6rem; text-align:left;">Naam</th>
              <th style="padding:.6rem; text-align:left;">Prijs</th>
              <th style="padding:.6rem; text-align:left;">Acties</th>
            </tr>
          </thead>
          <tbody>
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $src = $product->image_path
                      ? asset('storage/'.$product->image_path)
                      : ($product->image ? asset($product->image) : null);
              ?>
              <tr style="border-top:1px solid rgba(255,255,255,.08);">
                <td style="padding:.6rem;">
                  <?php if($src): ?>
                    <div style="width:52px; height:52px; border-radius:8px; overflow:hidden; background:#0f1014;">
                      <img src="<?php echo e($src); ?>" alt="<?php echo e($product->name); ?>" style="width:100%; height:100%; object-fit:cover;">
                    </div>
                  <?php else: ?>
                    <div class="placeholder" style="width:52px; height:52px; border-radius:8px;">—</div>
                  <?php endif; ?>
                </td>
                <td style="padding:.6rem;"><?php echo e($product->name); ?></td>
                <td style="padding:.6rem;">€ <?php echo e(number_format($product->price, 2, ',', '.')); ?></td>
                <td style="padding:.6rem; white-space:nowrap;">
                  <a class="btn btn-ghost" href="<?php echo e(route('admin.products.edit', $product)); ?>">Bewerk</a>
                  <form method="POST" action="<?php echo e(route('admin.products.destroy', $product)); ?>" style="display:inline;">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-ghost" style="color:#ff8c8c"
                            onclick="return confirm('Product “<?php echo e($product->name); ?>” verwijderen?')" type="submit">
                      Verwijder
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>

        <div style="margin-top:12px; text-align:center;">
          <?php echo e($products->links()); ?>

        </div>
      <?php endif; ?>
    </div>
  </article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/admin/products/index.blade.php ENDPATH**/ ?>