<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section><h1>Заказы магазина</h1>
<?php if (!$orders): ?><p class="empty">Заказов пока нет.</p><?php else: ?>
<table class="tbl"><thead><tr><th>№</th><th>Покупатель</th><th>Товары</th><th>Сумма</th><th>Статус</th><th>Дата</th></tr></thead><tbody>
<?php foreach ($orders as $o): ?><tr><td><a href="<?= url('/orders/' . $o['id']) ?>">№<?= (int)$o['id'] ?></a></td><td><?= e($o['buyer']) ?></td><td><?= e(mb_strimwidth($o['titles'], 0, 70, '…')) ?></td>
  <td><?= money($o['total']) ?></td><td><span class="st <?= e($o['status']) ?>"><?= status_label($o['status']) ?></span></td><td><?= dt($o['created_at']) ?></td></tr>
<?php endforeach; ?></tbody></table><?php endif; ?></section></div>
