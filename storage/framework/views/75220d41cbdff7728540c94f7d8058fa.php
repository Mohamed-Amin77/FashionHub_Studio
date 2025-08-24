<?php $__env->startSection('title', 'Afrekenen'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:800px;margin:2rem auto;">
  <h1 style="text-align:center;color:#2C3E50;margin-bottom:1rem;">Afrekenen</h1>

  <table style="width:100%;border-collapse:collapse;">
    <thead>
      <tr style="background:#f3f4f6;">
        <th style="padding:.6rem;text-align:left;">Item</th>
        <th style="padding:.6rem;">Aantal</th>
        <th style="padding:.6rem;">Prijs</th>
        <th style="padding:.6rem;">Totaal</th>
      </tr>
    </thead>
    <tbody>
      <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $lineTotal = $line['unit_price'] * $line['quantity']; ?>
        <tr style="border-bottom:1px solid #e5e7eb;">
          <td style="padding:.6rem;">
            <?php echo e($line['name']); ?>

            <div><small>Maat: <?php echo e($line['size'] ?? '—'); ?>, Kleur: <?php echo e($line['color'] ?? '—'); ?></small></div>
          </td>
          <td style="padding:.6rem; text-align:center;"><?php echo e($line['quantity']); ?></td>
          <td style="padding:.6rem; text-align:right;">€ <?php echo e(number_format($line['unit_price'],2,',','.')); ?></td>
          <td style="padding:.6rem; text-align:right;">€ <?php echo e(number_format($lineTotal,2,',','.')); ?></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>

  <div style="text-align:right;margin-top:1rem;">
    <strong>Totaal: € <?php echo e(number_format($total,2,',','.')); ?></strong>
  </div>

  <form action="<?php echo e(route('checkout.place')); ?>" method="POST" style="margin-top:1rem; text-align:right;">
    <?php echo csrf_field(); ?>
    <button type="submit" style="background:#16a34a;color:#fff;padding:.6rem 1rem;border:none;border-radius:6px;">
      Bestelling plaatsen
    </button>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/checkout/show.blade.php ENDPATH**/ ?>