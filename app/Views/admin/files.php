<h1>📎 Fayllar</h1>
<p class="muted">Ruxsat: JPG/PNG/WEBP ≤ 2 MB · PDF ≤ 5 MB · MP4 ≤ 20 MB. Fayl turi kengaytma + MIME bilan serverda tekshiriladi, tasodifiy nom bilan <code>storage/uploads</code>ga (public'dan tashqariga) saqlanadi.</p>
<div class="stats-mini"><span>🖼 Rasm: <b><?= (int)$stats['image'] ?></b></span><span>📄 PDF: <b><?= (int)$stats['pdf'] ?></b></span><span>🎬 Video: <b><?= (int)$stats['video'] ?></b></span></div>

<form method="post" action="/fayllar/yuklash" enctype="multipart/form-data" class="form-card" id="uploadForm">
  <?= csrfField() ?>
  <h3>⬆️ Fayl yuklash</h3>
  <div class="form-row">
    <label class="grow">Fayl *<input type="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf,.mp4"></label>
    <label class="grow">Maqolaga bog‘lash
      <select name="article_id"><option value="">Bog‘lanmasin</option>
      <?php foreach ($articles as $a): ?><option value="<?= (int)$a['id'] ?>"><?= h($a['title']) ?></option><?php endforeach; ?></select></label>
  </div>
  <label>Sarlavha<input name="title" placeholder="Fayl tavsifi uchun sarlavha"></label>
  <label>Tavsif<textarea name="description" rows="2"></textarea></label>
  <p class="muted small" id="fileInfo"></p>
  <button class="btn btn-primary" type="submit">Yuklash</button>
</form>

<form method="get" action="/fayllar" class="filter-bar"><label class="grow">Fayl qidiruv (nomi/tavsifi)<input type="search" name="q" value="<?= h($q) ?>"></label><button class="btn btn-primary self-end">Qidirish</button></form>

<?php if (empty($files)): ?><div class="empty">Fayllar topilmadi.</div><?php else: ?>
<div class="table-wrap"><table class="oc-table"><thead><tr><th>Fayl</th><th>Tur</th><th>Hajm</th><th>Maqola</th><th>Sana</th><th>Amallar</th></tr></thead><tbody>
<?php foreach ($files as $f): ?>
<tr><td><strong><?= h($f['title']) ?></strong><br><small class="muted"><?= h($f['original_name']) ?></small></td>
<td><?= $f['kind']==='image'?'🖼 Rasm':($f['kind']==='pdf'?'📄 PDF':'🎬 Video') ?></td>
<td><?= round($f['size']/1024) ?> KB</td><td><?= $f['article_title'] ? h($f['article_title']) : '<span class="muted">—</span>' ?></td><td><?= formatDate($f['created_at']) ?></td>
<td class="row-actions">
  <a class="btn btn-outline btn-sm" href="/fayl/<?= (int)$f['id'] ?>" target="_blank">Ochish</a>
  <form method="post" action="/fayllar/<?= (int)$f['id'] ?>/almashtirish" enctype="multipart/form-data" class="inline-form replace-form"><?= csrfField() ?><input type="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf,.mp4"><button class="btn btn-outline btn-sm">Almashtirish</button></form>
  <form method="post" action="/fayllar/<?= (int)$f['id'] ?>/ochirish" class="inline-form" data-confirm="Faylni o‘chirasizmi?"><?= csrfField() ?><button class="btn btn-danger btn-sm">O‘chirish</button></form>
</td></tr>
<?php endforeach; ?>
</tbody></table></div><?php endif; ?>
