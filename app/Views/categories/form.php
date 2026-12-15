<?php $isEdit = !empty($cat); $val = fn($k) => old($k, $cat[$k] ?? ''); ?>
<h1><?= $isEdit ? '✏️ Yo‘nalishni tahrirlash' : '🗂 Yangi yo‘nalish' ?></h1>
<?php if (!empty($errors)): ?><div class="alert alert-error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= $isEdit ? '/yonalishlar/'.(int)$cat['id'].'/yangilash' : '/yonalishlar' ?>" class="form-card">
  <?= csrfField() ?>
  <label>Nomi *<input name="name" required value="<?= h($val('name')) ?>"></label>
  <div class="form-row">
    <label class="grow">Slug<input name="slug" value="<?= h($val('slug')) ?>" placeholder="bo‘sh — nomdan yasaladi"></label>
    <label>Ikona (emoji)<input name="icon" maxlength="4" value="<?= h($val('icon') ?: '📰') ?>"></label>
  </div>
  <label>Tavsif<textarea name="description" rows="3"><?= h($val('description')) ?></textarea></label>
  <label class="check"><input type="checkbox" name="is_active" <?= ($val('is_active') ?? 1) ? 'checked' : '' ?>> Faol (ro‘yxatda ko‘rinadi)</label>
  <div class="actions"><button class="btn btn-primary"><?= $isEdit ? 'Saqlash' : 'Yaratish' ?></button><a class="btn btn-ghost" href="/yonalishlar">Bekor</a></div>
</form>
