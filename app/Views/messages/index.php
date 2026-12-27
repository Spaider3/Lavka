<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section><h1>Сообщения</h1>
<?php if (!$dialogs): ?><p class="empty">Диалогов пока нет. Написать продавцу можно со страницы товара или магазина.</p><?php endif; ?>
<ul class="dialogs"><?php foreach ($dialogs as $d): ?>
  <li><a href="<?= url('/messages/' . $d['username']) ?>"><strong><?= e($d['username']) ?></strong><?= $d['unread'] ? ' <b class="dot">' . (int)$d['unread'] . '</b>' : '' ?>
    <span class="muted"><?= e(mb_strimwidth($d['body'], 0, 90, '…')) ?> · <?= dt($d['created_at']) ?></span></a></li>
<?php endforeach; ?></ul></section></div>
