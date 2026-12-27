<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section>
<?php if (!$shop): ?>
  <h1>Открыть магазин</h1><p class="muted">Это бесплатно. Платёж покупателя поступит вам после подтверждения получения, комиссия площадки — <?= round(config('app.commission') * 100) ?>%.</p>
<?php else: ?>
  <h1><?= e($shop['name']) ?></h1>
  <p>Товаров: <a href="<?= url('/seller/products') ?>"><?= $stats['products'] ?></a> · новых заказов: <a href="<?= url('/seller/orders') ?>"><?= $stats['new'] ?></a> · в пути: <?= $stats['shipped'] ?>
   · <a href="<?= url('/shop/' . $shop['slug']) ?>">страница магазина</a></p>
  <p class="row"><a class="btn" href="<?= url('/seller/products/new') ?>">Добавить товар</a><a class="btn ghost" href="<?= url('/seller/orders') ?>">Заказы</a></p>
<?php endif; ?>
  <form method="post" action="<?= url('/seller/shop') ?>" class="form"><?= csrf_field() ?>
    <label>Название магазина<input name="name" value="<?= e($shop['name'] ?? ($_POST['name'] ?? '')) ?>" required minlength="3" maxlength="100"></label>
    <label>Описание<textarea name="description" rows="5" maxlength="3000"><?= e($shop['description'] ?? ($_POST['description'] ?? '')) ?></textarea></label>
    <button class="btn"><?= $shop ? 'Сохранить' : 'Создать магазин' ?></button>
  </form>
</section></div>
