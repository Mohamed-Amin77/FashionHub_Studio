<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8"/>
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?php echo $__env->yieldContent('title', 'FashionHub Studio'); ?> – FashionHub Studio.</title>

  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>

  
  

  <style>
    :root{
      --bg:#0b0b0c; --card:#141419; --muted:#8a8fa1; --text:#F6F7FB;
      --brand-400:#8f9af8; --brand-500:#6a78f5; --brand-600:#505ee0;
      --radius:14px; --container:1140px;  /* narrower container */
      --ring:0 0 0 3px rgba(106,120,245,.35);
      --shadow-soft:0 8px 24px rgba(10,12,20,.25);
    }
    *{box-sizing:border-box}
    body{
      margin:0; font-family:'Outfit',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; color:var(--text);
      background: radial-gradient(1200px 800px at 80% -10%, rgba(106,120,245,.12), transparent 60%),
                  radial-gradient(1200px 800px at -10% 110%, rgba(245,158,11,.08), transparent 60%), var(--bg);
      -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;
    }
    .container{max-width:var(--container); margin-inline:auto; padding-inline:1.25rem}
    .stack{display:flex; gap:.75rem; align-items:center}

    .btn{display:inline-flex; align-items:center; gap:.5rem; padding:.6rem .9rem; border-radius:10px;
         border:1px solid transparent; font-weight:600; text-decoration:none; cursor:pointer;
         transition:transform .12s, box-shadow .12s, background .12s, border-color .12s}
    .btn:focus-visible{outline:none; box-shadow:var(--ring)}
    .btn:hover{transform:translateY(-1px)} .btn:active{transform:translateY(0)}
    .btn-primary{background:linear-gradient(180deg,var(--brand-500),var(--brand-600)); color:white; box-shadow:var(--shadow-soft)}
    .btn-muted{background:rgba(255,255,255,.06); color:var(--text); border-color:rgba(255,255,255,.12)}
    .btn-ghost{background:transparent; color:var(--text); border-color:rgba(255,255,255,.12)}
    .field{background:rgba(255,255,255,.06); color:var(--text); border:1px solid rgba(255,255,255,.12); border-radius:10px; padding:.6rem .75rem; width:100%}
    .field:focus{outline:none; box-shadow:var(--ring); border-color:transparent}

    header.site{position:sticky; top:0; z-index:50; backdrop-filter:blur(8px);
      background: color-mix(in srgb, #0b0b0c 70%, transparent); border-bottom:1px solid rgba(255,255,255,.06)}
    .nav{height:64px; display:flex; align-items:center; justify-content:space-between; gap:1rem}
    .brand{display:flex; align-items:center; gap:.65rem; font-weight:800; text-decoration:none}
    .brand-logo{width:36px; height:36px; display:grid; place-items:center; border-radius:10px; color:white;
      background: radial-gradient(100% 100% at 50% 0, var(--brand-500), #3e49b3)}
    main.page{padding-block:28px}

    /* Sections = white blocks on dark background for contrast */
    .section{
      background:#141419;              /* darker */
      color: var(--text);
      border:1px solid rgba(255,255,255,.08);
      border-radius:14px;
      box-shadow:0 10px 26px rgba(0,0,0,.35);
      padding:24px;
    }
    .muted{ color:#a4a9bd; }

    /* Product/news grid */
    .grid{display:grid; gap:16px}
    .grid-3{grid-template-columns: repeat(3, minmax(0,1fr))}
    @media (max-width: 1024px){ .grid-3{grid-template-columns: repeat(2, minmax(0,1fr))} }
    @media (max-width: 640px){ .grid-3{grid-template-columns: 1fr} }
    .card{
      background:#1a1b21;             /* dark card */
      color: var(--text);
      border:1px solid rgba(255,255,255,.08);
      border-radius:12px;
      overflow:hidden;
      box-shadow:0 8px 22px rgba(0,0,0,.35);
    }
    .card-media{ aspect-ratio: 3 / 4; background:#0f1014; } /* dark media area */
    .card-body{ color: var(--text); }
    .price{ color:#F6F7FB; }
    .placeholder{
      display:grid; place-items:center; height:100%;
      color:#a4a9bd; background:#0f1014;   /* dark, not white */
    }

    /* Product form row inside cards */
    .product-form{
      display:grid; grid-template-columns: 1fr 90px 140px; gap:.5rem; width:100%;
      padding: 0 14px 14px 14px;
    }
    .product-form .qty{ text-align:center }
    .product-form .btn{ width:100% }

    /* Hamburger menu */
    .menu-toggle{background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.12); border-radius:12px; padding:.6rem .75rem}
    .menu-toggle:focus-visible{outline:none; box-shadow:var(--ring)}
    .menu-panel{
      position:absolute; right:1.25rem; top:64px; width:min(92vw, 360px);
      background: color-mix(in srgb, #141419 95%, transparent); color:#F6F7FB;
      border:1px solid rgba(255,255,255,.08); border-radius:16px; box-shadow:var(--shadow-soft);
      opacity:0; transform: translateY(-6px); pointer-events:none; transition:opacity .15s ease, transform .15s ease;
    }
    .menu-panel.open{opacity:1; transform: translateY(0); pointer-events:auto}
    .menu-section{padding:12px 14px; border-bottom:1px solid rgba(255,255,255,.06)}
    .menu-section:last-child{border-bottom:none}
    .menu-title{font-weight:700; font-size:.9rem; color:#cfd2e3; margin:0 0 6px}
    .menu-grid{display:grid; gap:6px}
    .menu-link{display:flex; align-items:center; gap:.5rem; text-decoration:none; color:#F6F7FB;
      padding:.55rem .6rem; border-radius:10px}
    .menu-link:hover{background:rgba(255,255,255,.06)}
  </style>

  <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body>

  <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  
  <?php if(session('success') || session('error')): ?>
    <div class="container" style="margin-top:16px">
      <?php if(session('success')): ?>
        <div style="background:#0f1a13; border:1px solid #1b3f2a; color:#0f5132; padding:12px; border-radius:12px"><?php echo e(session('success')); ?></div>
      <?php endif; ?>
      <?php if(session('error')): ?>
        <div style="background:#1a1212; border:1px solid #4a2323; color:#842029; padding:12px; border-radius:12px"><?php echo e(session('error')); ?></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <main class="page container">
    <?php echo $__env->yieldContent('content'); ?>
  </main>

  <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /home/sba/Laravel_webapplication_italian_restaurant/resources/views/layouts/app.blade.php ENDPATH**/ ?>