<div class="page-head"><div><h1>✍️ Taqrizlar</h1><p class="muted">Bo‘lim 3/4. Jami <?= (int)$res['total'] ?> ta taqriz. <?php if (!empty($user) && $user['role']==='author'): ?>Siz faqat o‘z maqolalaringizga yozilgan taqrizlarni ko‘rasiz.<?php endif; ?></p></div>
<?php if (!empty($user) && in_array($user['role'],['editor','admin'],true)): ?><a class="btn btn-primary" href="/taqrizlar/yangi">+ Taqriz yozish</a><?php endif; ?></div>

<form method="get" action="/taqrizlar" class="filter-bar">
  <label class="grow">Qidiruv<input type="search" name="q" value="<?= h($f['q'] ?? '') ?>" placeholder="Maqola sarlavhasi yoki taqriz matni…"></label>
  <label>Qaror<select name="decision"><option value="">Barchasi</option>
    <?php foreach (Review::DECISIONS as $k=>$v): ?><option value="<?= $k ?>" <?= ($f['decision']??'')===$k?'selected':'' ?>><?= h($v) ?></option><?php endforeach; ?></select></label>
  <label>Saralash<select name="sort"><option value="new">Yangi avval</option><option value="old" <?= ($f['sort']??'')==='old'?'selected':'' ?>>Eski avval</option><option value="score" <?= ($f['sort']??'')==='score'?'selected':'' ?>>Bahosi baland</option></select></label>
  <button class="btn btn-primary self-end">Filtrlash</button>
</form>

<?php if (empty($res['rows'])): ?><div class="empty"><h3>Taqrizlar topilmadi</h3><p>Filtrlarni o‘zgartiring yoki “Taqrizda” holatidagi maqolani tekshiring.</p></div><?php else: ?>
<div class="list">
<?php foreach ($res['rows'] as $r): $avg = ($r['relevance_score']+$r['quality_score']+$r['originality_score'])/3; ?>
  <div class="review-card">
    <div class="review-head"><a href="/maqola/<?= h($r['article_slug']) ?>"><strong><?= h($r['article_title']) ?></strong></a>
      <span class="badge badge-<?= $r['decision']==='accept'?'success':($r['decision']==='revision'?'warning':'error') ?>"><?= h(Review::DECISIONS[$r['decision']] ?? $r['decision']) ?></span>
      <span class="muted small"><?= h($r['reviewer_name']) ?> · <?= formatDate($r['created_at']) ?></span></div>
    <div class="scores"><span>Moslik <?= (int)$r['relevance_score'] ?>/5</span><span>Sifat <?= (int)$r['quality_score'] ?>/5</span><span>Asllik <?= (int)$r['originality_score'] ?>/5</span><strong>O‘rtacha <?= number_format($avg,1) ?></strong></div>
    <p><?= nl2br(h(strLimit($r['comment'],300))) ?></p>
    <?php if (!empty($user) && $user['role']==='admin'): ?>
    <form method="post" action="/taqrizlar/<?= (int)$r['id'] ?>/ochirish" data-confirm="Taqrizni o‘chirishni tasdiqlaysizmi?"><?= csrfField() ?><button class="btn btn-danger btn-sm">O‘chirish (admin)</button></form>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
</div>
<nav class="pagination"><?php for($i=1;$i<=$res['pages'];$i++): ?><a class="<?= $i===$res['page']?'active':'' ?>" href="/taqrizlar?<?= h(http_build_query(array_filter(['q'=>$f['q']??'','decision'=>$f['decision']??'','sort'=>$f['sort']??'new','page'=>$i]))) ?>"><?= $i ?></a><?php endfor; ?></nav>
<?php endif; ?>
