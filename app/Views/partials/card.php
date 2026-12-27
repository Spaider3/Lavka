<article class="card">
  <a href="<?= url('/product/' . $p['slug']) ?>" class="thumb">
    <?php if ($p['image']): ?><img src="<?= url('uploads/' . $p['image']) ?>" alt="" loading="lazy">
    <?php else: ?><div class="ph" style="--h:<?= ((int)$p['id'] * 47) % 360 ?>"><?= e(mb_substr($p['title'], 0, 1)) ?></div><?php endif; ?>
  </a>
  <div class="cbody">
    <a class="ctitle" href="<?= url('/product/' . $p['slug']) ?>"><?= e($p['title']) ?></a>
    <div class="muted"><?= e($p['shop_name'] ?? '') ?></div>
    <div class="price"><?= money($p['price']) ?><?= (int)$p['stock'] < 1 ? ' <span class="tag">нет в наличии</span>' : '' ?></div>
  </div>
</article>
