<?php $__env->startSection('title','Winkelwagen'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:900px;margin:2rem auto;">
  <h1 style="color:#2C3E50;text-align:center;margin-bottom:1rem;">Winkelwagen</h1>

  <?php if(session('success')): ?>
    <div style="background:#e6ffe6;color:#065f46;padding:1rem;border-radius:6px;margin-bottom:1rem;">
      <?php echo e(session('success')); ?>

    </div>
  <?php endif; ?>

  <?php
    $cart = $cart ?? [];
  ?>

  <?php if(empty($cart)): ?>
    <p style="text-align:center;color:#777;">Je winkelwagen is leeg.</p>
  <?php else: ?>
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="background:#f3f4f6;">
          <th style="padding:.75rem;text-align:left;">Item</th>
          <th style="padding:.75rem;">Opties</th>
          <th style="padding:.75rem;">Aantal</th>
          <th style="padding:.75rem;">Prijs</th>
          <th style="padding:.75rem;">Totaal</th>
        </tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $lineTotal = $line['unit_price'] * $line['quantity']; ?>
          <tr style="border-bottom:1px solid #e5e7eb;">
            <td style="padding:.75rem;"><?php echo e($line['name']); ?></td>
            <td style="padding:.75rem; text-align:center;">
              <small>Maat: <?php echo e($line['size'] ?? '—'); ?>, Kleur: <?php echo e($line['color'] ?? '—'); ?></small>
            </td>
            <td style="padding:.75rem; text-align:center;">
              <form action="<?php echo e(route('cart.update')); ?>" method="POST" style="display:inline-flex; gap:.5rem; align-items:center;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="key" value="<?php echo e($key); ?>">
                <input type="number" name="quantity" min="0" value="<?php echo e($line['quantity']); ?>" style="width:70px;">
                <button type="submit" style="padding:.35rem .6rem;">Update</button>
              </form>
            </td>
            <td style="padding:.75rem; text-align:right;">€ <?php echo e(number_format($line['unit_price'],2,',','.')); ?></td>
            <td style="padding:.75rem; text-align:right;">€ <?php echo e(number_format($lineTotal,2,',','.')); ?></td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>

    <div style="display:flex;justify-content:space-between;margin-top:1rem;">
      <form action="<?php echo e(route('cart.clear')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit" style="background:#9ca3af;color:#fff;padding:.6rem .9rem;border:none;border-radius:6px;">Winkelwagen leegmaken</button>
      </form>

      <div>
        <strong>Totaal:</strong>
        € <?php echo e(number_format($total,2,',','.')); ?>

        <a href="<?php echo e(route('checkout.show')); ?>" style="margin-left:1rem;background:#2563eb;color:#fff;padding:.6rem .9rem;border-radius:6px;">Afrekenen</a>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/cart/index.blade.php ENDPATH**/ ?>