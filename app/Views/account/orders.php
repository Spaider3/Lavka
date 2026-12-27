<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section>
  <h1>Мои заказы</h1>
  <?php if (!$orders): ?><p class="empty">Заказов пока нет. <a href="<?= url('/catalog') ?>">Выбрать что-нибудь в каталоге</a></p><?php else: ?>
  <table class="tbl"><thead><tr><th>№</th><th>Магазин</th><th>Товары</th><th>Сумма</th><th>Статус</th><th>Дата</th></tr></thead><tbody>
  <?php foreach ($orders as $o): ?><tr><td><a href="<?= url('/orders/' . $o['id']) ?>">№<?= (int)$o['id'] ?></a></td><td><?= e($o['shop_name']) ?></td>
    <td><?= e(mb_strimwidth($o['titles'], 0, 70, '…')) ?></td><td><?= money($o['total']) ?></td><td><span class="st <?= e($o['status']) ?>"><?= status_label($o['status']) ?></span></td><td><?= dt($o['created_at']) ?></td></tr>
  <?php endforeach; ?></tbody></table><?php endif; ?>
</section></div>
