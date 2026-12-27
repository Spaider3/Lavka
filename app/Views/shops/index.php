<h1>Магазины</h1>
<?php if (!$shops): ?><p class="empty">Магазинов пока нет.</p><?php endif; ?>
<div class="shops"><?php foreach ($shops as $s): ?>
  <a class="shop" href="<?= url('/shop/' . $s['slug']) ?>"><strong><?= e($s['name']) ?></strong>
    <span class="muted"><?= e(mb_strimwidth($s['description'], 0, 110, '…')) ?></span><span class="muted"><?= (int)$s['cnt'] ?> товаров</span></a>
<?php endforeach; ?></div>
