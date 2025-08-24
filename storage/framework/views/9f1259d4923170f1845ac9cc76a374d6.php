<?php $__env->startSection('title', trim($__env->yieldContent('title', 'Admin – FashionHub Studio.'))); ?>

<?php $__env->startSection('content'); ?>
  <div class="container" style="display:grid; grid-template-columns: 260px 1fr; gap:24px; align-items:start">
      <section>
      <?php echo $__env->yieldContent('content'); ?>
    </section>
  </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/admin/news/index.blade.php ENDPATH**/ ?>