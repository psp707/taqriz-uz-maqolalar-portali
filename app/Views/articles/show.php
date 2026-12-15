<?php $canEdit = !empty($user) && ($isOwner || in_array($user['role'],['admin','editor'],true)); ?>
<article class="article-full">
  <div class="card-top"><?= statusBadge($article['status']) ?> <span class="badge badge-info"><?= h($article['category_name']) ?></span></div>
  <h1><?= h($article['title']) ?></h1>
  <div class="card-meta big">
    <span>👤 Muallif: <strong><?= h($article['author_name']) ?></strong></span>
    <span>🗓 <?= formatDate($article['created_at']) ?></span>
    <span>👁 <?= (int)$article['view_count'] ?> o‘qish</span>
    <span>⏱ <?= (int)$article['reading_time'] ?> daqiqa</span>
  </div>
  <?php if (!empty($article['keywords'])): ?><p class="keywords">🏷 <?= h($article['keywords']) ?></p><?php endif; ?>
  <div class="abstract-box"><strong>Annotatsiya.</strong> <?= h($article['abstract']) ?></div>

  <?php if ($canEdit): ?>
  <section class="panel">
    <h3>⚙️ Boshqaruv va holat jarayoni</h3>
    <div class="workflow">
      <?php foreach (['draft','in_review','revision_needed','accepted','published'] as $st): ?>
        <span class="wf-step <?= $article['status']===$st?'current':'' ?>"><?= h(statusLabel($st)) ?></span><?php if ($st!=='published'): ?><span class="wf-arrow">→</span><?php endif; ?>
      <?php endforeach; ?>
    </div>
    <div class="actions wrap">
      <a class="btn btn-outline btn-sm" href="/maqolalar/<?= (int)$article['id'] ?>/tahrirlash">✏️ Tahrirlash</a>
      <?php if ($article['status']==='draft' || $article['status']==='revision_needed'): ?>
      <form method="post" action="/maqolalar/<?= (int)$article['id'] ?>/holat" class="inline-form"><?= csrfField() ?><input type="hidden" name="to_status" value="in_review"><button class="btn btn-primary btn-sm">📤 Taqrizga yuborish</button></form>
      <?php endif; ?>
      <?php if ($article['status']==='accepted' && in_array($user['role'],['editor','admin'],true)): ?>
      <form method="post" action="/maqolalar/<?= (int)$article['id'] ?>/holat" class="inline-form"><?= csrfField() ?><input type="hidden" name="to_status" value="published"><button class="btn btn-success btn-sm">🚀 Nashr qilish</button></form>
      <?php endif; ?>
      <?php if ($article['status']==='in_review' && in_array($user['role'],['editor','admin'],true)): ?>
      <a class="btn btn-warning btn-sm" href="/taqrizlar/yangi?article_id=<?= (int)$article['id'] ?>">✍️ Taqriz yozish</a>
      <?php endif; ?>
      <form method="post" action="/maqolalar/<?= (int)$article['id'] ?>/ochirish" class="inline-form" data-confirm="Bu maqolani o‘chirish/arxivlashni tasdiqlaysizmi?"><?= csrfField() ?><button class="btn btn-danger btn-sm">🗑 O‘chirish / arxivlash</button></form>
    </div>
    <p class="muted small">Taqriz tarixi bo‘lgan maqola jismoniy o‘chirilmaydi — arxivlanadi va ommaviy ro‘yxatdan yashiriladi.</p>
  </section>
  <?php endif; ?>

  <div class="article-body"><?= $article['body'] /* muallif matni: serverda strip_tags bilan tozalanib saqlanadi (form.php) */ ?></div>
</article>

<?php if (!empty($files)): ?>
<section><h2>📎 Fayllar</h2><div class="list">
  <?php foreach ($files as $fl): ?>
    <div class="list-row"><span><?= $fl['kind']==='image'?'🖼':($fl['kind']==='pdf'?'📄':'🎬') ?> <strong><?= h($fl['title']) ?></strong> <small class="muted"><?= h($fl['original_name']) ?> · <?= round($fl['size']/1024) ?> KB</small></span>
    <a class="btn btn-outline btn-sm" href="/fayl/<?= (int)$fl['id'] ?>" target="_blank">Ochish</a></div>
  <?php endforeach; ?></div></section>
<?php endif; ?>

<section><h2>✍️ Taqrizlar (<?= count($reviews) ?>)</h2>
<?php if (empty($reviews)): ?><p class="empty">Hozircha taqrizlar yo‘q.</p><?php else: ?>
<div class="list">
<?php foreach ($reviews as $r): $avg = ($r['relevance_score']+$r['quality_score']+$r['originality_score'])/3; ?>
  <div class="review-card">
    <div class="review-head"><strong><?= h($r['reviewer_name']) ?></strong>
      <span class="badge badge-<?= $r['decision']==='accept'?'success':($r['decision']==='revision'?'warning':'error') ?>"><?= h(Review::DECISIONS[$r['decision']] ?? $r['decision']) ?></span>
      <span class="muted small"><?= formatDate($r['created_at']) ?> · versiya v<?= h($r['version_number'] ?? '—') ?></span></div>
    <div class="scores">
      <span>Moslik <?= (int)$r['relevance_score'] ?>/5</span><span>Sifat <?= (int)$r['quality_score'] ?>/5</span><span>Asllik <?= (int)$r['originality_score'] ?>/5</span>
      <strong>O‘rtacha: <?= number_format($avg,1) ?></strong>
    </div>
    <p><?= nl2br(h($r['comment'])) ?></p>
    <?php if (!empty($r['suggestions'])): ?><p class="muted"><b>Takliflar:</b> <?= nl2br(h($r['suggestions'])) ?></p><?php endif; ?>
  </div>
<?php endforeach; ?></div><?php endif; ?></section>

<section><h2>⧉ Versiyalar tarixi</h2>
<?php if ($canEdit || $article['status']==='published'): ?>
<div class="list">
<?php foreach ($versions as $v): ?>
  <div class="list-row"><span><strong>v<?= (int)$v['version_number'] ?></strong> — <?= h($v['change_note']) ?> <small class="muted"><?= h($v['created_by_name']) ?> · <?= formatDate($v['created_at']) ?></small></span>
  <a class="btn btn-outline btn-sm" href="/versiya/<?= (int)$v['id'] ?>">Ko‘rish</a></div>
<?php endforeach; ?></div>
<?php else: ?><p class="muted">Versiyalar tarixi faqat muallif va muharrirlarga ko‘rinadi.</p><?php endif; ?>

<?php if ($canEdit && in_array($article['status'], ['draft','revision_needed','in_review'], true)): ?>
<form method="post" action="/versiyalar" class="panel" id="versionForm">
  <?= csrfField() ?><input type="hidden" name="article_id" value="<?= (int)$article['id'] ?>">
  <h3>➕ Yangi versiya qo‘shish</h3>
  <label>O‘zgarish izohi *<input name="change_note" required minlength="10" value="<?= h(old('change_note')) ?>" placeholder="Masalan: Taqrizdagi 2- va 3-izohlarga asosan kirish qismi qayta yozildi"></label>
  <label>Yangi matn (content snapshot) *<textarea name="content_snapshot" rows="7" required minlength="50" placeholder="Maqolaning yangi tahriri matnini shu yerga joylang…"><?= h(old('content_snapshot')) ?></textarea></label>
  <p class="muted small">Raqam avtomatik oshadi. Holat “Tuzatish kerak” bo‘lsa, yangi versiya maqolani qayta “Taqrizda” holatiga o‘tkazadi.</p>
  <button class="btn btn-primary" type="submit">Versiyani saqlash</button>
</form>
<?php endif; ?>
</section>
