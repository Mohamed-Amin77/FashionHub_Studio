<?php $__env->startSection('title', 'Nieuws'); ?>

<?php $__env->startSection('content'); ?>
  <section class="section">
    <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
      <h1 style="margin:0">Alle nieuwsitems</h1>

      <?php if(auth()->guard()->check()): ?>
        <?php if(auth()->user()->isAdmin()): ?>
          <a href="<?php echo e(route('admin.news.index')); ?>" class="btn btn-primary">
            Beheer nieuws
          </a>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <?php if($newsItems->isEmpty()): ?>
      <p class="muted">Er zijn nog geen nieuwsitems.</p>
    <?php else: ?>
      <div class="stack" style="gap:12px; flex-direction:column; align-items:stretch">
        <?php $__currentLoopData = $newsItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <article class="card" style="width:100%">
            <a href="<?php echo e(route('news.show', $item)); ?>" style="display:block; text-decoration:none; color:inherit">
              <div class="card-body">
                <strong style="display:block; margin:0 0 .35rem 0"><?php echo e($item->title); ?></strong>
                <p class="muted" style="margin:.25rem 0">
                  <?php echo e(\Illuminate\Support\Str::limit(strip_tags($item->body ?? $item->content ?? ''), 160)); ?>

                </p>
                <small class="muted"><?php echo e(optional($item->published_at)->format('d-m-Y')); ?></small>
              </div>
            </a>
          </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>

      <?php if($newsItems->hasPages()): ?>
        <nav class="stack" style="justify-content:center; gap:8px; margin-top:16px">
          <?php if($newsItems->onFirstPage()): ?>
            <span class="btn btn-ghost" aria-disabled="true">Vorige</span>
          <?php else: ?>
            <a class="btn btn-ghost" href="<?php echo e($newsItems->previousPageUrl()); ?>">Vorige</a>
          <?php endif; ?>

          <span class="muted" style="padding:.5rem .8rem; border:1px solid var(--line); border-radius:8px">
            Pagina <?php echo e($newsItems->currentPage()); ?> / <?php echo e($newsItems->lastPage()); ?>

          </span>

          <?php if($newsItems->hasMorePages()): ?>
            <a class="btn btn-ghost" href="<?php echo e($newsItems->nextPageUrl()); ?>">Volgende</a>
          <?php else: ?>
            <span class="btn btn-ghost" aria-disabled="true">Volgende</span>
          <?php endif; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/news/index.blade.php ENDPATH**/ ?>