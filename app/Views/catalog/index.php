<nav class="crumbs"><a href="<?= url('/catalog') ?>">Каталог</a><?php foreach ($crumbs as $c): ?> / <a href="<?= url('/catalog/' . $c['slug']) ?>"><?= e($c['name']) ?></a><?php endforeach; ?></nav>
<h1><?= e($cat['name'] ?? 'Каталог') ?></h1>
<?php if ($subs): ?><div class="chips"><?php foreach ($subs as $s): ?><a href="<?= url('/catalog/' . $s['slug']) ?>"><?= e($s['name']) ?></a><?php endforeach; ?></div><?php endif; ?>
<div class="layout2">
  <form class="filters" method="get">
    <label>Поиск<input name="q" value="<?= e($q) ?>"></label>
    <label>Цена от<input name="min" type="number" min="0" step="1" value="<?= e($min) ?>"></label>
    <label>Цена до<input name="max" type="number" min="0" step="1" value="<?= e($max) ?>"></label>
    <label>Сортировка<select name="sort">
      <?php foreach (['new' => 'Сначала новые', 'cheap' => 'Сначала дешёвые', 'expensive' => 'Сначала дорогие'] as $k => $l): ?><option value="<?= $k ?>"<?= $sort === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
    </select></label>
    <button class="btn">Применить</button>
  </form>
  <div>
    <p class="muted">Найдено: <?= (int)$total ?></p>
    <?php if ($items): ?><div class="grid"><?php foreach ($items as $p) partial('card', compact('p')); ?></div><?= pager($page, $pages) ?>
    <?php else: ?><p class="empty">Ничего не найдено. Сбросьте фильтры или поищите другое слово.</p><?php endif; ?>
  </div>
</div>
