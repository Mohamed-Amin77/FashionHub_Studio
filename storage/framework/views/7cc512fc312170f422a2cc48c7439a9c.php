<?php $__env->startSection('title', $newsItem->title); ?>

<?php $__env->startSection('content'); ?>
  <section class="section">
    <nav class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
      <a class="link" href="<?php echo e(route('news.index')); ?>">← Terug naar overzicht</a>
      <small class="muted"><?php echo e(optional($newsItem->published_at)->format('d-m-Y')); ?></small>
    </nav>

    <article class="card">
      <div class="card-body">
        <h1 style="margin:0 0 8px 0"><?php echo e($newsItem->title); ?></h1>
        <div class="muted" style="margin-bottom:12px">
          Gepubliceerd op <?php echo e(optional($newsItem->published_at)->format('d-m-Y')); ?>

        </div>

        <?php if(!empty($newsItem->body)): ?>
          <?php echo $newsItem->body; ?>

        <?php elseif(!empty($newsItem->content)): ?>
          <?php echo nl2br(e($newsItem->content)); ?>

        <?php else: ?>
          <p class="muted">Dit item heeft nog geen inhoud.</p>
        <?php endif; ?>
      </div>
    </article>

    <div class="stack" style="justify-content:flex-start; margin-top:12px">
      <a class="btn btn-ghost" href="<?php echo e(route('news.index')); ?>">Alle nieuwsitems</a>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/news/show.blade.php ENDPATH**/ ?>