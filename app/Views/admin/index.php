<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section><h1>Администрирование</h1>
<p>Пользователей: <?= $stats['users'] ?> · магазинов: <?= $stats['shops'] ?> · товаров: <?= $stats['products'] ?> · оборот завершённых заказов: <?= money($stats['turnover']) ?></p>
<h2>Категории</h2>
<ul class="cats-admin"><?php foreach (\App\Models\Category::all() as $c): ?><li><?= e($c['name']) ?> <span class="muted">/<?= e($c['slug']) ?></span>
  <form method="post" action="<?= url('/admin/categories/' . $c['id'] . '/delete') ?>" onsubmit="return confirm('Удалить категорию вместе с вложенными?')"><?= csrf_field() ?><button class="link">Удалить</button></form></li><?php endforeach; ?></ul>
<form method="post" action="<?= url('/admin/categories') ?>" class="form row"><?= csrf_field() ?>
  <label>Название<input name="name" required maxlength="100"></label>
  <label>Родитель<select name="parent_id"><option value="0">— верхний уровень —</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></label>
  <button class="btn">Добавить</button></form>
<h2>Пользователи</h2>
<table class="tbl"><thead><tr><th>Имя</th><th>Email</th><th>Роль</th><th>Баланс</th><th>Корректировка баланса</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr><td><?= e($u['username']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= money($u['balance']) ?></td>
  <td><form method="post" action="<?= url('/admin/users/' . $u['id'] . '/topup') ?>" class="row"><?= csrf_field() ?><input class="qty" type="number" step="0.01" name="amount" required><button class="link">Применить</button></form></td></tr>
<?php endforeach; ?></tbody></table></section></div>
