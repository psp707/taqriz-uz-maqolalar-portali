<?php $isEdit = !empty($article); $val = fn($k) => old($k, $article[$k] ?? ''); ?>
<h1><?= $isEdit ? '✏️ Maqolani tahrirlash' : '📝 Yangi maqola yaratish' ?></h1>
<p class="muted">Maqola “Qoralama” sifatida saqlanadi. Taqrizga yuborish uchun maqola sahifasida holatni o‘zgartiring.</p>
<?php if (!empty($errors)): ?><div class="alert alert-error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

<form method="post" action="<?= $isEdit ? '/maqolalar/'.(int)$article['id'].'/yangilash' : '/maqolalar' ?>" class="form-card" id="articleForm" novalidate>
  <?= csrfField() ?>
  <label>Sarlavha *<input name="title" id="f_title" required minlength="10" maxlength="255" value="<?= h($val('title')) ?>" placeholder="Kamida 10 belgi…"></label>
  <div class="form-row">
    <label class="grow">Yo‘nalish *
      <select name="category_id" required><option value="">Tanlang…</option>
      <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (string)$val('category_id')===(string)$c['id']?'selected':'' ?>><?= h($c['icon'].' '.$c['name']) ?></option><?php endforeach; ?>
      </select></label>
    <label class="grow">Slug (manzil)<input name="slug" value="<?= h($val('slug')) ?>" placeholder="bo‘sh qolsa sarlavhadan yasaladi"></label>
  </div>
  <label>Annotatsiya * <small class="muted" id="abstractCount"></small><textarea name="abstract" id="f_abstract" rows="3" required minlength="40" placeholder="40–600 belgi: maqola qisqacha mazmuni"><?= h($val('abstract')) ?></textarea></label>
  <label>Kalit so‘zlar<input name="keywords" value="<?= h($val('keywords')) ?>" placeholder="masalan: sun’iy intellekt, ta’lim, …"></label>
  <label>Maqola matni * <small class="muted" id="bodyStats"></small>
    <textarea name="body" id="f_body" rows="12" required minlength="200" placeholder="<p>…</p> HTML ruxsat etiladi, lekin <script> kabi teglar serverda tozalanadi. Kamida 200 belgi."><?= h($val('body')) ?></textarea></label>
  <div class="reading-box" id="readingBox">⏱ O‘qish vaqti: hisoblanmoqda…</div>
  <?php if (!empty($user) && in_array($user['role'] ?? '', ['admin','editor'], true)): ?>
  <label class="check"><input type="checkbox" name="featured" <?= $val('featured') ? 'checked' : '' ?>> ⭐ Tavsiya etilganlarga qo‘shish (faqat muharrir/admin)</label>
  <?php endif; ?>
  <div class="actions"><button class="btn btn-primary" type="submit"><?= $isEdit ? 'Saqlash' : 'Qoralama sifatida yaratish' ?></button><a class="btn btn-ghost" href="/maqolalar">Bekor qilish</a></div>
  <p class="muted small">⚠️ JavaScript tekshiruvi qulaylik uchun; server ham barcha qoidalarni mustaqil tekshiradi (§5.6).</p>
</form>
