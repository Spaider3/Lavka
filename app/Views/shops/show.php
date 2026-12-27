<h1><?= e($shop['name']) ?></h1>
<p class="muted">Продавец <?= e($shop['username']) ?> · с <?= date('d.m.Y', strtotime($shop['created_at'])) ?> · завершённых заказов: <?= (int)$done ?></p>
<div class="prose"><?= nl2br(e($shop['description'])) ?></div>
<?php if (\App\Core\Auth::check() && \App\Core\Auth::id() !== (int)$shop['owner_id']): ?><p><a class="btn ghost" href="<?= url('/messages/' . $shop['username']) ?>">Написать продавцу</a></p><?php endif; ?>
<h2>Товары</h2>
<?php if ($items): ?><div class="grid"><?php foreach ($items as $p) partial('card', compact('p')); ?></div><?php else: ?><p class="empty">В магазине пока нет товаров.</p><?php endif; ?>
