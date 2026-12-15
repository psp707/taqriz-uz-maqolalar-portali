<h1>✉️ Aloqa xabarlari</h1><p class="muted">Aloqa shaklidan kelgan xabarlar bazada saqlanadi; pochta yuborish holati ustunda ko‘rsatiladi.</p>
<?php if (empty($messages)): ?><div class="empty">Xabarlar yo‘q.</div><?php else: ?>
<div class="list">
<?php foreach ($messages as $m): ?>
<div class="review-card <?= $m['is_read']?'':'unread' ?>">
  <div class="review-head"><strong><?= h($m['name']) ?></strong> <span class="muted"><?= h($m['email']) ?></span>
  <span class="badge badge-<?= $m['mail_status']==='sent'?'success':'warning' ?>">pochta: <?= h($m['mail_status']) ?></span>
  <span class="muted small"><?= formatDate($m['created_at']) ?></span></div>
  <?php if (!empty($m['subject'])): ?><p><b><?= h($m['subject']) ?></b></p><?php endif; ?>
  <p><?= nl2br(h($m['message'])) ?></p>
  <div class="actions">
    <?php if (!$m['is_read']): ?><form method="post" action="/boshqaruv/xabarlar/<?= (int)$m['id'] ?>/oqildi" class="inline-form"><?= csrfField() ?><button class="btn btn-outline btn-sm">O‘qildi deb belgilash</button></form><?php endif; ?>
    <form method="post" action="/boshqaruv/xabarlar/<?= (int)$m['id'] ?>/ochirish" class="inline-form" data-confirm="Xabarni o‘chirasizmi?"><?= csrfField() ?><button class="btn btn-danger btn-sm">O‘chirish</button></form>
  </div>
</div>
<?php endforeach; ?></div><?php endif; ?>
