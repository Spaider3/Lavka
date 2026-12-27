<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section><h1>Избранное</h1>
<?php if ($items): ?><div class="grid"><?php foreach ($items as $p) partial('card', compact('p')); ?></div>
<?php else: ?><p class="empty">Здесь появятся товары, которые вы отметите кнопкой «В избранное».</p><?php endif; ?>
</section></div>
