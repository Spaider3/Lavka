<?php use App\Models\Category; $title = ''; ?>
<section class="hero">
  <h1>Вещи и файлы, которые сделали люди, а не конвейер</h1>
  <p>Керамика, текстиль, постеры, украшения и цифровые товары от независимых мастеров. Деньги остаются у площадки, пока вы не подтвердите получение.</p>
  <p><a class="btn" href="<?= url('/catalog') ?>">Открыть каталог</a> <a class="btn ghost" href="<?= url('/seller') ?>">Продавать на Лавке</a></p>
</section>
<h2>Новое</h2>
<?php if ($new): ?><div class="grid"><?php foreach ($new as $p) partial('card', compact('p')); ?></div>
<?php else: ?><p class="empty">Пока нет товаров. <a href="<?= url('/seller') ?>">Станьте первым продавцом.</a></p><?php endif; ?>
<h2>Свежие магазины</h2>
<div class="shops"><?php foreach ($shops as $s): ?>
  <a class="shop" href="<?= url('/shop/' . $s['slug']) ?>"><strong><?= e($s['name']) ?></strong><span class="muted"><?= (int)$s['cnt'] ?> товаров</span></a>
<?php endforeach; ?></div>
