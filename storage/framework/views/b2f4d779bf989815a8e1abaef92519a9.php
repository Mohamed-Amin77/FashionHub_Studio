<footer class="site">
  <div class="container foot">
    <div>
      <div class="stack" style="gap:.5rem">
        <span class="brand-logo" aria-hidden="true"></span>
        <strong>FashionHub Studio</strong>
      </div>
      <p class="muted" style="margin-top:.6rem">
        Tijdloze kleding en moderne essentials. Zorgvuldig geselecteerd voor kwaliteit en stijl.
      </p>
      <div style="margin-top:.8rem">
        <span class="badge">Gratis retour 30 dagen</span>
      </div>
    </div>

    <div>
      <h4 style="margin:0 0 .5rem; font-weight:700">Shop</h4>
      <ul style="list-style:none; padding:0; margin:0; display:grid; gap:.35rem">
        <li><a class="link" href="<?php echo e(route('products.index')); ?>">Alle producten</a></li>
        <!-- <li><a class="link" href="<?php echo e(url('/cart')); ?>">Winkelmand</a></li>
        <li><a class="link" href="<?php echo e(url('/orders')); ?>">Bestellingen</a></li> -->
      </ul> 
    </div>

    <div>
      <h4 style="margin:0 0 .5rem; font-weight:700">Informatie</h4>
      <ul style="list-style:none; padding:0; margin:0; display:grid; gap:.35rem">
        <li><a class="link" href="<?php echo e(route('news.index')); ?>">Nieuws</a></li>
        <li><a class="link" href="<?php echo e(route('faq.public')); ?>">FAQ</a></li>
        <li><a class="link" href="<?php echo e(route('contact.form')); ?>">Contact</a></li>
      </ul>
    </div>

    <div>
      <h4 style="margin:0 0 .5rem; font-weight:700">Contact</h4>
      <p class="muted" style="margin:.2rem 0">Brussel, België</p>
      <a class="link" href="mailto:mohamed-amin.khaouch@student.ehb.be">mohamed-amin.khaouch@student.ehb.be</a>
      <p class="muted" style="margin:.8rem 0 0">+32 2 123 45 67</p>
    </div>
  </div>

  <div style="border-top:1px solid rgba(255,255,255,.06)">
    <div class="container" style="display:flex; justify-content:space-between; align-items:center; padding: 14px 0; font-size:.9rem; color:var(--muted)">
      <span>© <?php echo e(date('Y')); ?> FashionHub Studio. Alle rechten voorbehouden.</span>
      
    </div>
  </div>
</footer>
<?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/partials/footer.blade.php ENDPATH**/ ?>