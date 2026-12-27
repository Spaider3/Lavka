<h1>Корзина</h1>
<?php if (!$groups): ?><p class="empty">Корзина пуста. <a href="<?= url('/catalog') ?>">Перейти в каталог</a></p>
<?php else: ?>
<form method="post" action="<?= url('/cart/update') ?>"><?= csrf_field() ?>
<?php foreach ($groups as $shop => $rows): ?>
  <h3>Магазин «<?= e($shop) ?>»</h3>
  <table class="tbl"><thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><a href="<?= url('/product/' . $r['slug']) ?>"><?= e($r['title']) ?></a><?= (int)$r['stock'] < (int)$r['qty'] ? ' <span class="tag">осталось ' . (int)$r['stock'] . '</span>' : '' ?></td>
      <td><?= money($r['price']) ?></td>
      <td><input class="qty" type="number" min="0" name="qty[<?= (int)$r['id'] ?>]" value="<?= (int)$r['qty'] ?>"></td>
      <td><?= money($r['price'] * $r['qty']) ?></td>
      <td><button class="link" formaction="<?= url('/cart/remove/' . $r['id']) ?>" formmethod="post">Убрать</button></td></tr>
  <?php endforeach; ?></tbody></table>
<?php endforeach; ?>
  <p class="row"><button class="btn ghost">Пересчитать</button></p>
</form>
<p class="bigprice">Итого: <?= money($total) ?></p>
<p class="muted">Ваш баланс: <?= money(\App\Core\Auth::user()['balance']) ?>. По каждому магазину создаётся отдельный заказ.</p>
<form method="post" action="<?= url('/checkout') ?>"><?= csrf_field() ?><button class="btn">Оплатить с баланса</button> <a href="<?= url('/account/wallet') ?>">Пополнить баланс</a></form>
<?php endif; ?>
