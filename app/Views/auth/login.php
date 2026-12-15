<div class="auth-wrap"><form method="post" action="/kirish" class="form-card narrow" id="loginForm">
<h1>🔐 Kirish</h1>
<?php if (!empty($errors)): ?><div class="alert alert-error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?= csrfField() ?>
<label>Email<input type="email" name="email" required value="<?= h(old('email')) ?>" autocomplete="username"></label>
<label>Parol<input type="password" name="password" required minlength="8" autocomplete="current-password"></label>
<button class="btn btn-primary btn-block" type="submit">Kirish</button>
<p class="muted small">Hisobingiz yo‘qmi? <a href="/royxatdan-otish">Ro‘yxatdan o‘ting</a> (muallif sifatida).</p>
<details class="demo-box"><summary>🧪 Himoya uchun sinov hisoblari</summary>
<table><tr><td>Administrator</td><td>admin@taqriz.uz / admin123</td></tr>
<tr><td>Muharrir</td><td>editor@taqriz.uz / editor123</td></tr>
<tr><td>Muallif</td><td>author@taqriz.uz / author123</td></tr></table></details>
</form></div>
