<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section><h1>Мои товары</h1><p><a class="btn" href="<?= url('/seller/products/new') ?>">Добавить товар</a></p>
<?php if (!$items): ?><p class="empty">Товаров пока нет.</p><?php else: ?>
<table class="tbl"><thead><tr><th>Название</th><th>Категория</th><th>Цена</th><th>Остаток</th><th>Статус</th><th></th></tr></thead><tbody>
<?php foreach ($items as $p): ?><tr><td><a href="<?= url('/product/' . $p['slug']) ?>"><?= e($p['title']) ?></a></td><td><?= e($p['category']) ?></td><td><?= money($p['price']) ?></td><td><?= (int)$p['stock'] ?></td>
  <td><?= $p['is_active'] ? 'В каталоге' : 'Скрыт' ?></td>
  <td class="row"><a href="<?= url('/seller/products/' . $p['id'] . '/edit') ?>">Изменить</a>
    <form method="post" action="<?= url('/seller/products/' . $p['id'] . '/toggle') ?>"><?= csrf_field() ?><button class="link"><?= $p['is_active'] ? 'Скрыть' : 'Показать' ?></button></form></td></tr>
<?php endforeach; ?></tbody></table><?php endif; ?></section></div>
