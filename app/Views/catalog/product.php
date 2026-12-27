<nav class="crumbs"><a href="<?= url('/catalog') ?>">Каталог</a><?php foreach ($crumbs as $c): ?> / <a href="<?= url('/catalog/' . $c['slug']) ?>"><?= e($c['name']) ?></a><?php endforeach; ?></nav>
<div class="product">
  <div class="pimg"><?php if ($pr['image']): ?><img src="<?= url('uploads/' . $pr['image']) ?>" alt="<?= e($pr['title']) ?>">
    <?php else: ?><div class="ph big" style="--h:<?= ((int)$pr['id'] * 47) % 360 ?>"><?= e(mb_substr($pr['title'], 0, 1)) ?></div><?php endif; ?></div>
  <div>
    <h1><?= e($pr['title']) ?></h1>
    <p class="muted">Магазин <a href="<?= url('/shop/' . $pr['shop_slug']) ?>"><?= e($pr['shop_name']) ?></a>
      <?= $avg !== null ? ' · оценка ' . number_format($avg, 1, ',', '') . ' из 5 (' . count($reviews) . ')' : '' ?></p>
    <p class="bigprice"><?= money($pr['price']) ?></p>
    <?php if (!$pr['is_active']): ?><p class="tag">Скрыт из каталога</p><?php endif; ?>
    <?php if ((int)$pr['stock'] > 0 && !$own): ?>
      <form method="post" action="<?= url('/cart/add') ?>" class="row"><?= csrf_field() ?>
        <input type="hidden" name="product_id" value="<?= (int)$pr['id'] ?>">
        <label class="inl">Количество <input type="number" name="qty" value="1" min="1" max="<?= (int)$pr['stock'] ?>"></label>
        <button class="btn">В корзину</button>
      </form>
      <p class="muted">В наличии: <?= (int)$pr['stock'] ?></p>
    <?php elseif ($own): ?><p><a class="btn ghost" href="<?= url('/seller/products/' . $pr['id'] . '/edit') ?>">Редактировать</a></p>
    <?php else: ?><p class="tag">Нет в наличии</p><?php endif; ?>
    <div class="row">
      <?php if (\App\Core\Auth::check()): ?>
        <form method="post" action="<?= url('/favorite/' . $pr['id']) ?>"><?= csrf_field() ?><button class="btn ghost"><?= $fav ? 'Убрать из избранного' : 'В избранное' ?></button></form>
        <?php if (!$own): ?><a class="btn ghost" href="<?= url('/messages/' . $pr['seller']) ?>">Написать продавцу</a><?php endif; ?>
      <?php endif; ?>
    </div>
    <h2>Описание</h2><div class="prose"><?= nl2br(e($pr['description'])) ?></div>
  </div>
</div>
<h2>Отзывы</h2>
<?php foreach ($reviews as $r): ?><div class="review"><strong><?= e($r['username']) ?></strong> — <?= (int)$r['rating'] ?>/5 <span class="muted"><?= dt($r['created_at']) ?></span><p><?= nl2br(e($r['body'])) ?></p></div>
<?php endforeach; if (!$reviews): ?><p class="empty">Отзывов пока нет.</p><?php endif; ?>
<?php if ($canReview): ?>
<form method="post" action="<?= url('/product/' . $pr['slug'] . '/review') ?>" class="form"><?= csrf_field() ?>
  <h3>Ваш отзыв</h3>
  <label>Оценка<select name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?></option><?php endfor; ?></select></label>
  <label>Текст<textarea name="body" rows="4" maxlength="2000" required></textarea></label>
  <button class="btn">Сохранить отзыв</button>
</form>
<?php endif; ?>
<?php if ($related): ?><h2>Ещё из этой категории</h2><div class="grid"><?php foreach ($related as $p) partial('card', compact('p')); ?></div><?php endif; ?>
