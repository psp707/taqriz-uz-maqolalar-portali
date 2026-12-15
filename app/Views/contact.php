<h1>✉️ Aloqa</h1><p class="muted">Savol, hamkorlik taklifi yoki maqola bo‘yicha murojaat yuboring. Xabar bazaga saqlanadi va muharririyat manziliga jo‘natiladi.</p>
<?php if (!empty($errors)): ?><div class="alert alert-error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="/aloqa" class="form-card" id="contactForm">
  <?= csrfField() ?>
  <div class="form-row"><label class="grow">Ismingiz *<input name="name" required minlength="2" value="<?= h(old('name')) ?>"></label>
  <label class="grow">Email *<input type="email" name="email" required value="<?= h(old('email')) ?>"></label></div>
  <label>Mavzu<input name="subject" maxlength="255" value="<?= h(old('subject')) ?>"></label>
  <label>Xabar *<textarea name="message" rows="6" required minlength="10" maxlength="2000" placeholder="Kamida 10 belgi…"><?= h(old('message')) ?></textarea></label>
  <button class="btn btn-primary" type="submit">✉️ Yuborish</button>
  <p class="muted small">Spamdan himoya: 10 daqiqada 3 tadan ortiq xabar yuborib bo‘lmaydi (server tekshiruvi).</p>
</form>
