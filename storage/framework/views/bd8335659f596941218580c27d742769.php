<?php $__env->startSection('title', 'Gebruikersbeheer – Admin Panel'); ?>

<?php $__env->startSection('content'); ?>
  <div class="section" style="margin-bottom:16px">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
      <div>
        <h1 style="margin:0; font-weight:800;">Gebruikersbeheer</h1>
        <p class="muted" style="margin:.25rem 0 0 0">Overzicht van alle gebruikers.</p>
      </div>

      <a href="<?php echo e(route('admin.users.create')); ?>" class="btn"
         style="background:linear-gradient(180deg, #6a78f5, #505ee0); color:#fff; text-decoration:none;">
        + Nieuwe gebruiker
      </a>
    </div>
  </div>

  <div class="section">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Foto</th>
          <th>Naam</th>
          <th>Gebruikersnaam</th>
          <th>E-mail</th>
          <th style="text-align:center;">Admin?</th>
          <th>Acties</th>
        </tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td><?php echo e($user->id); ?></td>
            <td>
              <?php if($user->profile_picture): ?>
                <img src="<?php echo e(asset('storage/'.$user->profile_picture)); ?>" alt="Foto <?php echo e($user->name); ?>"
                     style="width:40px; height:40px; object-fit:cover; border-radius:50%;">
              <?php else: ?>
                <div style="width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,.08)"></div>
              <?php endif; ?>
            </td>
            <td><?php echo e($user->name); ?></td>
            <td><?php echo e($user->username); ?></td>
            <td><?php echo e($user->email); ?></td>
            <td style="text-align:center">
              <?php if($user->id === 1): ?>
                Ja
              <?php else: ?>
                <form method="POST"
                      action="<?php echo e($user->is_admin ? route('admin.users.demote', $user) : route('admin.users.promote', $user)); ?>"
                      style="display:inline;">
                  <?php echo csrf_field(); ?>
                  <input type="checkbox" onchange="this.form.submit()" <?php echo e($user->is_admin ? 'checked' : ''); ?>>
                </form>
              <?php endif; ?>
            </td>
            <td>
              <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="link">Bewerk</a>
              <?php if($user->id !== 1): ?>
                <form method="POST" action="<?php echo e(route('admin.users.destroy', $user)); ?>" style="display:inline;">
                  <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                  <button class="btn btn-danger" type="submit"
                          onclick="return confirm('Gebruiker verwijderen?')">Verwijder</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>

    <div style="margin-top:12px; text-align:center;">
      <?php echo e($users->links()); ?>

    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/admin/users/index.blade.php ENDPATH**/ ?>