<p><a href="/maqola/<?= h($article['slug']) ?>">← Maqolaga qaytish</a></p>
<h1>⧉ <?= h($article['title']) ?> — v<?= (int)$version['version_number'] ?></h1>
<div class="card-meta big"><span>👤 <?= h($version['created_by_name']) ?></span><span>🗓 <?= formatDate($version['created_at']) ?></span><?= statusBadge($article['status']) ?></div>
<div class="abstract-box"><strong>O‘zgarish izohi:</strong> <?= h($version['change_note']) ?></div>
<h3>Versiya matni (snapshot)</h3>
<div class="article-body snapshot"><?= cleanHtml($version['content_snapshot'] ?? '') ?></div>
<p class="muted small">Bu matn — aynan shu versiya topshirilgandagi holati. Keyingi versiyalar uni o‘zgartirmaydi. Taqrizlar qaysi versiyaga yozilgani bo‘yicha bog‘lanadi.</p>
