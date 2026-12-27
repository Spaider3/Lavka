<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section>
  <h1>Заказ №<?= (int)$o['id'] ?> <span class="st <?= e($o['status']) ?>"><?= status_label($o['status']) ?></span></h1>
  <p class="muted">Магазин <a href="<?= url('/shop/' . $o['shop_slug']) ?>"><?= e($o['shop_name']) ?></a> · покупатель <?= e($o['buyer']) ?> · <?= dt($o['created_at']) ?></p>
  <table class="tbl"><thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th></tr></thead><tbody>
  <?php foreach ($items as $i): ?><tr><td><a href="<?= url('/product/' . $i['slug']) ?>"><?= e($i['title']) ?></a></td><td><?= money($i['price']) ?></td><td><?= (int)$i['qty'] ?></td><td><?= money($i['price'] * $i['qty']) ?></td></tr><?php endforeach; ?>
  </tbody></table>
  <p class="bigprice">Итого: <?= money($o['total']) ?></p>
  <div class="row">
  <?php $act = fn(string $a, string $label, string $cls = '') => print('<form method="post" action="' . url('/orders/' . $o['id'] . '/' . $a) . '">' . csrf_field() . '<button class="btn ' . $cls . '">' . e($label) . '</button></form>'); ?>
  <?php if (!$isBuyer && $o['status'] === 'paid') $act('ship', 'Отметить отправленным'); ?>
  <?php if ($isBuyer && $o['status'] === 'shipped') $act('complete', 'Подтвердить получение'); ?>
  <?php if ($o['status'] === 'paid') $act('cancel', 'Отменить и вернуть деньги', 'ghost'); ?>
  <a class="btn ghost" href="<?= url('/messages/' . ($isBuyer ? $o['seller'] : $o['buyer'])) ?>">Написать <?= $isBuyer ? 'продавцу' : 'покупателю' ?></a>
  </div>
  <?php if ($isBuyer && $o['status'] === 'shipped'): ?><p class="muted">Деньги переведены продавцу только после подтверждения получения.</p><?php endif; ?>
</section></div>
