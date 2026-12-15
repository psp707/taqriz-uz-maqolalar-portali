<h1>✍️ Taqriz yozish</h1>
<p class="muted">Faqat <b>“Taqrizda”</b> holatidagi maqolaga taqriz yoziladi. Qaror maqola holatini avtomatik o‘zgartiradi: Qabul → “Qabul qilindi”, Tuzatish → “Tuzatish kerak”, Rad → “Rad etildi”. Muallif o‘z maqolasiga taqriz yoza olmaydi.</p>
<?php if (!empty($errors)): ?><div class="alert alert-error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if (empty($articles)): ?><div class="alert alert-warning">Hozircha taqriz kutayotgan (“Taqrizda”) maqolalar yo‘q.</div><?php endif; ?>

<form method="post" action="/taqrizlar" class="form-card" id="reviewForm">
  <?= csrfField() ?>
  <label>Maqola *
    <select name="article_id" required><option value="">Tanlang…</option>
    <?php foreach ($articles as $a): ?><option value="<?= (int)$a['id'] ?>" <?= (int)(old('article_id',$article_id))===(int)$a['id']?'selected':'' ?>><?= h($a['title']) ?> (<?= h(statusLabel($a['status'])) ?>)</option><?php endforeach; ?>
    </select></label>
  <div class="form-row">
    <label>Mavzuga moslik (1–5)<input type="number" name="relevance" id="sc1" min="1" max="5" required value="<?= h(old('relevance','5')) ?>"></label>
    <label>Ilmiylik sifati (1–5)<input type="number" name="quality" id="sc2" min="1" max="5" required value="<?= h(old('quality','4')) ?>"></label>
    <label>Asllik / originality (1–5)<input type="number" name="originality" id="sc3" min="1" max="5" required value="<?= h(old('originality','4')) ?>"></label>
  </div>
  <div class="score-box" id="scoreBox">⭐ O‘rtacha baho va tavsiya shu yerda jonli hisoblanadi…</div>
  <label>Qaror *
    <select name="decision" id="decisionSel" required>
      <?php foreach (Review::DECISIONS as $k=>$v): ?><option value="<?= $k ?>"><?= h($v) ?></option><?php endforeach; ?>
    </select></label>
  <label>Taqriz matni * (kamida 30 belgi)<textarea name="comment" rows="5" required minlength="30" placeholder="Kuchli va zaif tomonlar, aniq izohlar…"><?= h(old('comment')) ?></textarea></label>
  <label>Takliflar (ixtiyoriy)<textarea name="suggestions" rows="3" placeholder="Muallifga aniq tavsiyalar…"><?= h(old('suggestions')) ?></textarea></label>
  <div class="actions"><button class="btn btn-primary" type="submit">Taqrizni saqlash</button><a class="btn btn-ghost" href="/taqrizlar">Bekor</a></div>
</form>
