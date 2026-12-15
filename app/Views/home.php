<section class="hero">
  <div class="hero-text">
    <span class="eyebrow">Ilmiy va ommabop maqolalar portali</span>
    <h1>Yozing — <span>taqriz oling</span> — tuzating — nashr eting</h1>
    <p>Muallif maqolasini topshiradi, muharrir xolis taqriz yozadi, maqola har bir tuzatish bilan yangi versiya sifatida saqlanadi. Jarayonning har bir bosqichi shaffof va kuzatiladigan.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="/maqolalar">Maqolalarni ko‘rish</a>
      <?php if (empty($user)): ?><a class="btn btn-outline" href="/royxatdan-otish">Maqola topshirish →</a><?php else: ?><a class="btn btn-outline" href="/maqolalar/yangi">+ Yangi maqola</a><?php endif; ?>
    </div>
    <div class="hero-stats">
      <div><strong><?= (int)$stats['total'] ?></strong><span>maqola</span></div>
      <div><strong><?= (int)$stats['published'] ?></strong><span>nashr qilingan</span></div>
      <div><strong><?= (int)$stats['reviews'] ?></strong><span>taqriz</span></div>
      <div><strong><?= (int)$stats['authors'] ?></strong><span>muallif</span></div>
    </div>
  </div>
  <div class="hero-card">
    <h3>📝 Maqolalar qanday nashrga chiqadi?</h3>
    <ol class="steps">
      <li><b>Qoralama</b> — muallif maqola va annotatsiyani kiritadi (v1 versiya yaratiladi)</li>
      <li><b>Taqrizda</b> — muharrir maqolani baholaydi: moslik, sifat, asllik</li>
      <li><b>Tuzatish</b> — izohlar asosida yangi versiya (v2, v3…) yuklanadi</li>
      <li><b>Qabul + nashr</b> — ijobiy taqrizdan so‘ng maqola ommaga chiqadi</li>
    </ol>
    <?php if (!empty($user) && in_array($user['role'],['editor','admin'],true)): ?><a class="btn btn-primary btn-sm" href="/taqrizlar/yangi">Taqriz yozish (navbat: <?= (int)$stats['in_review'] ?>)</a><?php endif; ?>
  </div>
</section>

<?php if (!empty($featured)): ?>
<section><div class="section-head"><h2>⭐ Tavsiya etilgan maqolalar</h2><a href="/maqolalar?sort=views">Barchasi →</a></div>
<div class="grid grid-3">
<?php foreach ($featured as $a): ?>
  <article class="card">
    <span class="badge badge-info"><?= h($a['category_name']) ?></span>
    <h3><a href="/maqola/<?= h($a['slug']) ?>"><?= h($a['title']) ?></a></h3>
    <p class="muted"><?= h(strLimit($a['abstract'],150)) ?></p>
    <div class="card-meta"><span>👤 <?= h($a['author_name']) ?></span><span>👁 <?= (int)$a['view_count'] ?></span><span>⏱ <?= (int)$a['reading_time'] ?> daqiqa</span></div>
  </article>
<?php endforeach; ?></div></section>
<?php endif; ?>

<section><div class="section-head"><h2>🗂 Yo‘nalishlar</h2><a href="/yonalishlar">Barcha yo‘nalishlar →</a></div>
<div class="grid grid-3">
<?php foreach ($categories as $c): ?>
  <a class="cat-card" href="/maqolalar?category=<?= (int)$c['id'] ?>"><span class="cat-icon"><?= h($c['icon'] ?: '📰') ?></span><div><strong><?= h($c['name']) ?></strong><small><?= h(strLimit($c['description'] ?? '',70)) ?></small></div><span class="cat-count"><?= (int)$c['articles_count'] ?> ta</span></a>
<?php endforeach; ?></div></section>

<section><div class="section-head"><h2>🆕 So‘nggi nashrlar</h2><a href="/maqolalar">Maqolalar →</a></div>
<?php if (empty($latest)): ?><p class="empty">Hozircha nashr qilingan maqolalar yo‘q.</p><?php else: ?>
<div class="grid grid-3">
<?php foreach ($latest as $a): ?>
  <article class="card">
    <span class="badge badge-success">Nashr qilingan</span> <span class="badge badge-info"><?= h($a['category_name']) ?></span>
    <h3><a href="/maqola/<?= h($a['slug']) ?>"><?= h($a['title']) ?></a></h3>
    <p class="muted"><?= h(strLimit($a['abstract'],140)) ?></p>
    <div class="card-meta"><span>👤 <?= h($a['author_name']) ?></span><span>🗓 <?= formatDate($a['published_at'] ?? $a['created_at']) ?></span></div>
  </article>
<?php endforeach; ?></div><?php endif; ?></section>
