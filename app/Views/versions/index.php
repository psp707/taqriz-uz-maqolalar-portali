<div class="page-head"><div><h1>⧉ Versiyalar</h1><p class="muted">Bo‘lim 4/4. Har bir tuzatish — yangi versiya. Eski versiyalar o‘chirilmaydi, taqrizlar aniq versiyaga bog‘lanadi. Jami <?= (int)$res['total'] ?> ta.</p></div></div>
<form method="get" action="/versiyalar" class="filter-bar"><label class="grow">Qidiruv<input type="search" name="q" value="<?= h($f['q'] ?? '') ?>" placeholder="Maqola nomi yoki o‘zgarish izohi…"></label><button class="btn btn-primary self-end">Qidirish</button></form>
<?php if (empty($res['rows'])): ?><div class="empty"><h3>Versiyalar topilmadi</h3></div><?php else: ?>
<div class="list">
<?php foreach ($res['rows'] as $v): ?>
  <div class="list-row"><div><strong><a href="/versiya/<?= (int)$v['id'] ?>">v<?= (int)$v['version_number'] ?></a></strong> — <a href="/maqola/<?= h($v['article_slug']) ?>"><?= h($v['article_title']) ?></a>
    <?= statusBadge($v['article_status']) ?><small class="muted"><?= h($v['change_note']) ?> · <?= h($v['created_by_name']) ?> · <?= formatDate($v['created_at']) ?></small></div>
    <a class="btn btn-outline btn-sm" href="/versiya/<?= (int)$v['id'] ?>">Matnni ko‘rish</a></div>
<?php endforeach; ?>
</div>
<nav class="pagination"><?php for($i=1;$i<=$res['pages'];$i++): ?><a class="<?= $i===$res['page']?'active':'' ?>" href="/versiyalar?q=<?= urlencode($f['q']??'') ?>&page=<?= $i ?>"><?= $i ?></a><?php endfor; ?></nav>
<?php endif; ?>
