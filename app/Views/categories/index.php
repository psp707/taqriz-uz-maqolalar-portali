<div class="page-head"><div><h1>🗂 Yo‘nalishlar</h1><p class="muted">Bo‘lim 2/4. Har bir yo‘nalish maqolalarni guruhlaydi.</p></div>
<?php if (!empty($user) && in_array($user['role'],['admin','editor'],true)): ?><a class="btn btn-primary" href="/yonalishlar/yangi">+ Yangi yo‘nalish</a><?php endif; ?></div>
<div class="grid grid-3">
<?php foreach ($categories as $c): ?>
  <article class="card">
    <div class="card-top"><span class="cat-icon-lg"><?= h($c['icon'] ?: '📰') ?></span>
    <?php if (empty($c['is_active'])): ?><span class="badge badge-muted">Yashirilgan</span><?php endif; ?></div>
    <h3><a href="/maqolalar?category=<?= (int)$c['id'] ?>"><?= h($c['name']) ?></a></h3>
    <p class="muted"><?= h($c['description'] ?? '') ?></p>
    <div class="card-meta"><span>📚 <?= (int)$c['articles_count'] ?> nashr qilingan maqola</span><span class="muted">/<?= h($c['slug']) ?></span></div>
    <?php if (!empty($user) && in_array($user['role'],['admin','editor'],true)): ?>
    <div class="actions">
      <a class="btn btn-outline btn-sm" href="/yonalishlar/<?= (int)$c['id'] ?>/tahrirlash">Tahrirlash</a>
      <form method="post" action="/yonalishlar/<?= (int)$c['id'] ?>/ochirish" class="inline-form" data-confirm="Yo‘nalishni o‘chirasizmi? (Maqolalar bo‘lsa o‘chirilmaydi)"><?= csrfField() ?><button class="btn btn-danger btn-sm">O‘chirish</button></form>
    </div><?php endif; ?>
  </article>
<?php endforeach; ?>
</div>
