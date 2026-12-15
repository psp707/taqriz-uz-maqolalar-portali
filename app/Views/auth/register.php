<div class="auth-wrap"><form method="post" action="/royxatdan-otish" class="form-card narrow" id="registerForm">
<h1>📝 Ro‘yxatdan o‘tish</h1>
<p class="muted small">Ro‘yxatdan o‘tgan foydalanuvchiga <b>muallif</b> roli beriladi. Administrator/muharrir rollarini faqat administrator belgilaydi.</p>
<?php if (!empty($errors)): ?><div class="alert alert-error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?= csrfField() ?>
<label>Ism familiya *<input name="name" required minlength="2" value="<?= h(old('name')) ?>"></label>
<label>Email *<input type="email" name="email" required value="<?= h(old('email')) ?>"></label>
<label>Telefon<input name="phone" value="<?= h(old('phone')) ?>" placeholder="+99890…"></label>
<label>Parol * (kamida 8 belgi)<input type="password" name="password" required minlength="8"></label>
<button class="btn btn-primary btn-block" type="submit">Hisob yaratish</button>
<p class="muted small">Parol <code>password_hash()</code> bilan xeshlenib saqlanadi.</p>
</form></div>
