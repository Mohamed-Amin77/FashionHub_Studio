<?php $__env->startSection('title', 'FAQ Beheer – FashionHub Studio.'); ?>

<?php $__env->startSection('content'); ?>
<section class="section" style="margin-top:0">
  <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
    <h1 style="margin:0">FAQ Beheer</h1>
    <span class="muted">Categorieën, nieuwe vragen en beantwoorde vragen</span>
  </div>

  
  <article class="card" style="margin-bottom:16px; overflow:hidden">
    <div class="card-body">
      <div class="stack" style="justify-content:space-between; align-items:center; margin-bottom:8px">
        <strong>Categorieën</strong>
        <a class="btn btn-muted" href="<?php echo e(route('admin.faq-categories.create')); ?>">+ Nieuwe categorie</a>
      </div>

      <?php if($categories->isEmpty()): ?>
        <p class="muted" style="margin:0">Geen categorieën gevonden.</p>
      <?php else: ?>
        <div style="overflow:auto">
          <table style="width:100%; border-collapse:collapse;">
            <thead>
              <tr style="background:rgba(255,255,255,.04);">
                <th style="text-align:left; padding:10px 12px;">Naam</th>
                <th style="text-align:left; padding:10px 12px; white-space:nowrap;">Acties</th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr style="border-top:1px solid rgba(255,255,255,.06);">
                  <td style="padding:10px 12px;"><?php echo e($cat->name); ?></td>
                  <td style="padding:10px 12px;">
                    <div class="stack">
                      <a class="btn btn-muted" href="<?php echo e(route('admin.faq-categories.edit', $cat)); ?>">Bewerk</a>
                      <form method="POST" action="<?php echo e(route('admin.faq-categories.destroy', $cat)); ?>"
                            onsubmit="return confirm('Categorie \"<?php echo e($cat->name); ?>\" verwijderen?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-ghost" style="border-color:rgba(255,255,255,.12);">
                          Verwijder
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </article>

  
  <article class="card" style="margin-bottom:16px; overflow:hidden">
    <div class="card-body">
      <div class="stack" style="justify-content:space-between; align-items:center; margin-bottom:8px">
        <strong>Opgestuurde vragen (nog antwoord nodig)</strong>
        <a class="btn btn-muted" href="<?php echo e(route('admin.faq.create')); ?>">+ Nieuwe vraag</a>
      </div>

      <?php if($pendingFaqs->isEmpty()): ?>
        <p class="muted" style="margin:0">Geen nieuwe vragen.</p>
      <?php else: ?>
        <div style="overflow:auto">
          <table style="width:100%; border-collapse:collapse;">
            <thead>
              <tr style="background:rgba(255,255,255,.04);">
                <th style="text-align:left; padding:10px 12px;">Categorie</th>
                <th style="text-align:left; padding:10px 12px;">Vraag</th>
                <th style="text-align:left; padding:10px 12px; white-space:nowrap;">Acties</th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $pendingFaqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr style="border-top:1px solid rgba(255,255,255,.06);">
                  <td style="padding:10px 12px;"><?php echo e($faq->category->name ?? '-'); ?></td>
                  <td style="padding:10px 12px;">
                    <?php echo e(\Illuminate\Support\Str::limit($faq->question, 120)); ?>

                  </td>
                  <td style="padding:10px 12px;">
                    <div class="stack">
                      <a class="btn btn-muted" href="<?php echo e(route('admin.faq.edit', $faq)); ?>">Beantwoorden</a>
                      <form method="POST" action="<?php echo e(route('admin.faq.destroy', $faq)); ?>"
                            onsubmit="return confirm('Vraag verwijderen?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-ghost" style="border-color:rgba(255,255,255,.12);">
                          Verwijder
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </article>

  
  <article class="card" style="overflow:hidden">
    <div class="card-body">
      <strong style="display:block; margin-bottom:8px">Beantwoorde vragen</strong>

      <?php if($answeredFaqs->isEmpty()): ?>
        <p class="muted" style="margin:0">Nog geen beantwoorde vragen.</p>
      <?php else: ?>
        <div style="overflow:auto">
          <table style="width:100%; border-collapse:collapse;">
            <thead>
              <tr style="background:rgba(255,255,255,.04);">
                <th style="text-align:left; padding:10px 12px;">Categorie</th>
                <th style="text-align:left; padding:10px 12px;">Vraag</th>
                <th style="text-align:left; padding:10px 12px;">Antwoord</th>
                <th style="text-align:left; padding:10px 12px; white-space:nowrap;">Acties</th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $answeredFaqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr style="border-top:1px solid rgba(255,255,255,.06);">
                  <td style="padding:10px 12px;"><?php echo e($faq->category->name ?? '-'); ?></td>
                  <td style="padding:10px 12px;"><?php echo e($faq->question); ?></td>
                  <td style="padding:10px 12px; white-space:pre-wrap;"><?php echo e($faq->answer); ?></td>
                  <td style="padding:10px 12px;">
                    <div class="stack">
                      <a class="btn btn-muted" href="<?php echo e(route('admin.faq.edit', $faq)); ?>">Bewerk</a>
                      <form method="POST" action="<?php echo e(route('admin.faq.destroy', $faq)); ?>"
                            onsubmit="return confirm('Vraag verwijderen?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-ghost" style="border-color:rgba(255,255,255,.12);">
                          Verwijder
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </article>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/admin/faq/index.blade.php ENDPATH**/ ?>