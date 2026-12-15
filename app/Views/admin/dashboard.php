<h1>👋 Salom, <?= h($user['name']) ?></h1>
<p class="muted">Rolingiz: <b><?= h(['admin'=>'Administrator','editor'=>'Muharrir','author'=>'Muallif'][$user['role']]) ?></b> · Bu sahifa qidiruv tizimlariga yopiq (robots.txt + noindex vazifasini server huquqi bajaradi).</p>

<div class="grid grid-3 stats-grid">
  <div class="stat-card"><strong><?= (int)$stats['total'] ?></strong><span>Jami maqolalar</span></div>
  <div class="stat-card"><strong><?= (int)$stats['published'] ?></strong><span>Nashr qilingan</span></div>
  <div class="stat-card warn"><strong><?= (int)$stats['in_review'] ?></strong><span>Taqrizda (navbat)</span></div>
  <div class="stat-card"><strong><?= (int)$stats['reviews'] ?></strong><span>Taqrizlar</span></div>
  <div class="stat-card"><strong><?= (int)($fileStats['image']+$fileStats['pdf']+$fileStats['video']) ?></strong><span>Fayllar (rasm/PDF/video)</span></div>
  <div class="stat-card"><strong><?= (int)$unread ?></strong><span>O‘qilmagan xabarlar</span></div>
</div>

<div class="admin-links">
  <a href="/maqolalar/yangi" class="link-card">📝 Yangi maqola</a>
  <a href="/fayllar" class="link-card">📎 Fayllarim / yuklash</a>
  <?php if (in_array($user['role'],['editor','admin'],true)): ?>
  <a href="/taqrizlar/yangi" class="link-card">✍️ Taqriz yozish</a>
  <a href="/yonalishlar/yangi" class="link-card">🗂 Yo‘nalish qo‘shish</a>
  <a href="/boshqaruv/xabarlar" class="link-card">✉️ Aloqa xabarlari</a>
  <?php endif; ?>
  <?php if ($user['role']==='admin'): ?><a href="/boshqaruv/foydalanuvchilar" class="link-card">👥 Foydalanuvchilar va rollar</a><?php endif; ?>
  <a href="/eksport/maqolalar.csv" class="link-card">⬇ CSV eksport</a>
</div>

<div class="two-col">
<section class="panel"><h3>📊 Holatlar bo‘yicha maqolalar</h3>
<?php if ($user['role']==='author' && !empty($myArticles)): ?>
  <div class="list"><?php foreach ($myArticles as $a): ?><div class="list-row"><a href="/maqola/<?= h($a['slug']) ?>"><?= h($a['title']) ?></a><?= statusBadge($a['status']) ?></div><?php endforeach; ?></div>
<?php else: ?>
  <ul class="plain"><?php foreach ($byStatus as $s=>$n): ?><li><?= statusBadge($s) ?> — <b><?= (int)$n ?></b> ta</li><?php endforeach; ?></ul>
<?php endif; ?>
<p class="muted small">Rollar: <?php foreach ($byRole as $r=>$n): ?><?= h($r) ?>: <?= (int)$n ?> · <?php endforeach; ?></p>
</section>
<section class="panel"><h3>🕐 So‘nggi taqrizlar</h3>
<?php if (empty($recentReviews)): ?><p class="muted">Yo‘q.</p><?php else: ?><div class="list">
<?php foreach ($recentReviews as $r): ?><div class="list-row"><span><a href="/maqola/<?= h($r['article_slug']) ?>"><?= h($r['article_title']) ?></a> <small class="muted"><?= h($r['reviewer_name']) ?> · <?= formatDate($r['created_at']) ?></small></span><span class="badge badge-info"><?= number_format(($r['relevance_score']+$r['quality_score']+$r['originality_score'])/3,1) ?>/5</span></div><?php endforeach; ?>
</div><?php endif; ?></section>
</div>
