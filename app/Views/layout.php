<?php /** @var string $content */ $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH); ?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title ?? 'Taqriz.uz') ?> — Ilmiy va ommabop maqolalar portali</title>
<meta name="description" content="<?= h($metaDesc ?? 'Ilmiy va ommabop maqolalarni taqrizlash portali: maqolalar, yo‘nalishlar, taqrizlar, versiyalar.') ?>">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container header-row">
    <a class="logo" href="/"><span class="logo-mark">§</span><span>Taqriz<em>.uz</em></span></a>
    <button class="menu-btn" id="menuBtn" aria-label="Menyuni ochish">☰</button>
    <nav class="main-nav" id="mainNav" aria-label="Asosiy menyu">
      <a href="/" class="<?= $path==='/'?'active':'' ?>">Bosh sahifa</a>
      <a href="/maqolalar" class="<?= str_contains($path,'/maqola')?'active':'' ?>">Maqolalar</a>
      <a href="/yonalishlar" class="<?= str_contains($path,'yonalish')?'active':'' ?>">Yo‘nalishlar</a>
      <a href="/taqrizlar" class="<?= str_contains($path,'taqriz')?'active':'' ?>">Taqrizlar</a>
      <a href="/versiyalar" class="<?= str_contains($path,'versiy')?'active':'' ?>">Versiyalar</a>
      <a href="/haqimizda" class="<?= str_contains($path,'haqimizda')?'active':'' ?>">Biz haqimizda</a>
      <a href="/aloqa" class="<?= str_contains($path,'aloqa')?'active':'' ?>">Aloqa</a>
      <?php if (!empty($user)): ?>
        <a href="/boshqaruv" class="nav-cta">Kabinet</a>
        <span class="user-chip"><?= h($user['name']) ?> <span class="badge badge-<?= $user['role']==='admin'?'error':($user['role']==='editor'?'warning':'info') ?>"><?= h(['admin'=>'Administrator','editor'=>'Muharrir','author'=>'Muallif'][$user['role']] ?? $user['role']) ?></span></span>
        <form method="post" action="/chiqish" class="inline-form"><?= csrfField() ?><button class="btn btn-ghost btn-sm" type="submit">Chiqish</button></form>
      <?php else: ?>
        <a href="/kirish" class="nav-cta">Kirish</a>
        <a href="/royxatdan-otish" class="btn btn-primary btn-sm">Muallif bo‘lish</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="container">
  <?php if ($m = flash('success')): ?><div class="alert alert-success" role="status"><?= h($m) ?></div><?php endif; ?>
  <?php if ($m = flash('error')): ?><div class="alert alert-error" role="alert"><?= h($m) ?></div><?php endif; ?>
  <?= $content ?>
</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <div><div class="logo light"><span class="logo-mark">§</span><span>Taqriz<em>.uz</em></span></div>
      <p>Ilmiy va ommabop maqolalarni taqrizlash portali — maqola topshirish, taqriz olish, tuzatish va nashr etish jarayoni versiyalar bilan boshqariladi.</p></div>
    <div><h4>Bo‘limlar</h4><a href="/maqolalar">Maqolalar</a><a href="/yonalishlar">Yo‘nalishlar</a><a href="/taqrizlar">Taqrizlar</a><a href="/versiyalar">Versiyalar</a></div>
    <div><h4>Portal</h4><a href="/haqimizda">Biz haqimizda</a><a href="/aloqa">Aloqa</a><a href="/kirish">Kirish</a><a href="/royxatdan-otish">Ro‘yxatdan o‘tish</a></div>
    <div><h4>Texnologiyalar</h4><p>Sof PHP (MVC) · MySQL (PDO)<br>HTML · CSS · JavaScript</p></div>
  </div>
  <div class="container footer-bottom">© <?= date('Y') ?> Taqriz.uz — “Web dasturlashga kirish” mustaqil ta’lim loyihasi (9-mavzu). Andijon — 2026</div>
</footer>
<script src="/assets/js/app.js" defer></script>
</body>
</html>
