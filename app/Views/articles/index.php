<div class="page-head">
  <div><h1>📚 Maqolalar</h1><p class="muted">Qidiruv, filtr, saralash va sahifalash — jami <?= (int)$res['total'] ?> ta maqola topildi.</p></div>
  <div class="actions">
    <?php if (!empty($user)): ?><a class="btn btn-primary" href="/maqolalar/yangi">+ Yangi maqola</a><?php endif; ?>
    <a class="btn btn-outline" href="/eksport/maqolalar.csv?<?= h(http_build_query(array_filter(['q'=>$f['q']??'','category'=>$f['category_id']??'','status'=>$f['status']??'','sort'=>$f['sort']??'new']))) ?>">⬇ CSV eksport</a>
  </div>
</div>

<form method="get" action="/maqolalar" class="filter-bar" id="filterForm">
  <label class="grow">Qidiruv<input type="search" name="q" id="liveSearch" value="<?= h($f['q'] ?? '') ?>" placeholder="Sarlavha, annotatsiya, kalit so‘z…" autocomplete="off"></label>
  <label>Yo‘nalish
    <select name="category" id="filterCategory">
      <option value="">Barchasi</option>
      <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (string)($f['category_id']??'') === (string)$c['id'] ? 'selected' : '' ?>><?= h($c['name']) ?></option><?php endforeach; ?>
    </select></label>
  <?php if (!empty($user)): ?>
  <label>Holat
    <select name="status"><option value="">Barchasi</option>
    <?php foreach (['draft','in_review','revision_needed','accepted','rejected','published','archived'] as $s): ?><option value="<?= $s ?>" <?= ($f['status']??'') === $s ? 'selected' : '' ?>><?= h(statusLabel($s)) ?></option><?php endforeach; ?>
    </select></label>
  <?php endif; ?>
  <label>Saralash
    <select name="sort">
      <option value="new" <?= ($f['sort']??'')==='new'?'selected':'' ?>>Eng yangi</option>
      <option value="old" <?= ($f['sort']??'')==='old'?'selected':'' ?>>Eng eski</option>
      <option value="title" <?= ($f['sort']??'')==='title'?'selected':'' ?>>Sarlavha (A–Z)</option>
      <option value="views" <?= ($f['sort']??'')==='views'?'selected':'' ?>>Ko‘rishlar bo‘yicha</option>
      <option value="rating" <?= ($f['sort']??'')==='rating'?'selected':'' ?>>Taqriz bahosi</option>
    </select></label>
  <button class="btn btn-primary self-end" type="submit">Qo‘llash</button>
  <a class="btn btn-ghost self-end" href="/maqolalar">Tozalash</a>
</form>
<p class="muted small" id="liveHint" aria-live="polite"></p>

<?php if (empty($res['rows'])): ?>
  <div class="empty"><h3>Hech narsa topilmadi 😕</h3><p>Qidiruv so‘zi yoki filtrlarni o‘zgartirib ko‘ring.</p></div>
<?php else: ?>
<div class="grid grid-3" id="articleGrid">
<?php foreach ($res['rows'] as $a): ?>
  <article class="card article-card" data-search="<?= h(mb_strtolower($a['title'].' '.$a['abstract'].' '.$a['keywords'])) ?>">
    <div class="card-top"><?= statusBadge($a['status']) ?> <span class="badge badge-info"><?= h($a['category_name']) ?></span><?php if (!empty($a['featured'])): ?><span class="badge badge-warning">⭐</span><?php endif; ?></div>
    <h3><a href="/maqola/<?= h($a['slug']) ?>"><?= h($a['title']) ?></a></h3>
    <p class="muted"><?= h(strLimit($a['abstract'],150)) ?></p>
    <?php if (!empty($a['avg_score'])): ?><div class="score-bar"><span>Taqriz: <?= number_format((float)$a['avg_score'],1) ?>/5</span><div class="bar" style="--value:<?= round($a['avg_score']/5*100) ?>%"></div></div><?php endif; ?>
    <div class="card-meta"><span>👤 <?= h($a['author_name']) ?></span><span>👁 <?= (int)$a['view_count'] ?></span><span>✍ <?= (int)$a['reviews_count'] ?> taqriz</span><span>⧉ v<?= (int)$a['versions_count'] ?></span></div>
    <div class="card-meta muted"><span><?= formatDate($a['created_at']) ?></span><span>⏱ <?= (int)$a['reading_time'] ?> daqiqa o‘qish</span></div>
  </article>
<?php endforeach; ?>
</div>

<nav class="pagination" aria-label="Sahifalar">
  <?php for ($i=1; $i<=$res['pages']; $i++): ?>
    <a class="<?= $i===$res['page']?'active':'' ?>" href="/maqolalar?<?= h(http_build_query(array_filter(['q'=>$f['q']??'','category'=>$f['category_id']??'','status'=>$f['status']??'','sort'=>$f['sort']??'new','page'=>$i]))) ?>"><?= $i ?></a>
  <?php endfor; ?>
</nav>
<?php endif; ?>
