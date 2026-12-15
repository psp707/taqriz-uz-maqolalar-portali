<h1>👥 Foydalanuvchilar va rollar</h1><p class="muted">Faqat administrator. Rolni o‘zgartirish serverda tekshiriladi; o‘z administratorligingizni olib tashlay olmaysiz.</p>
<div class="table-wrap"><table class="oc-table"><thead><tr><th>Ism</th><th>Email</th><th>Rol</th><th>Faol</th><th>Ro‘yxatdan sana</th><th>Amal</th></tr></thead><tbody>
<?php foreach ($users as $u): ?>
<tr><td><strong><?= h($u['name']) ?></strong></td><td><?= h($u['email']) ?></td>
<td><form method="post" action="/boshqaruv/foydalanuvchilar/<?= (int)$u['id'] ?>/rol" class="inline-form"><?= csrfField() ?>
<select name="role"><?php foreach (['admin'=>'Administrator','editor'=>'Muharrir','author'=>'Muallif'] as $k=>$v): ?><option value="<?= $k ?>" <?= $u['role']===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select>
<button class="btn btn-outline btn-sm">Saqlash</button></form></td>
<td><?= $u['is_active'] ? '✅' : '⛔' ?></td><td><?= formatDate($u['created_at']) ?></td>
<td><form method="post" action="/boshqaruv/foydalanuvchilar/<?= (int)$u['id'] ?>/holat" class="inline-form"><?= csrfField() ?><button class="btn btn-ghost btn-sm"><?= $u['is_active'] ? 'Bloklash' : 'Faollashtirish' ?></button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
