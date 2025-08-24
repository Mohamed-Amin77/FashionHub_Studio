<?php $__env->startSection('title', 'Veelgestelde vragen'); ?>

<?php $__env->startSection('content'); ?>
  <section class="section">
    <h1 style="margin:0 0 12px 0">Veelgestelde vragen</h1>
    <p class="muted" style="margin:0 0 16px 0">Vind snel een antwoord per categorie.</p>

    <div class="stack" style="gap:16px; flex-direction:column; align-items:stretch">
      <?php $__empty_1 = true; $__currentLoopData = $faqCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="card" style="width:100%">
          <div class="card-body">
            <h3 style="margin:0 0 10px 0"><?php echo e($category->name); ?></h3>

            <?php if($category->faqs->isEmpty()): ?>
              <p class="muted" style="margin:0">Nog geen vragen in deze categorie.</p>
            <?php else: ?>
              <ul style="margin:0; padding-left:1.2rem; list-style:disc">
                <?php $__currentLoopData = $category->faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li style="margin:.35rem 0">
                    <strong><?php echo e($faq->question); ?></strong><br>
                    <span class="muted"><?php echo e($faq->answer); ?></span>
                  </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </ul>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="muted">Er zijn nog geen FAQ-categorieën.</p>
      <?php endif; ?>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/faq/index.blade.php ENDPATH**/ ?>