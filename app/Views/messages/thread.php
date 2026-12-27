<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section><h1>Диалог с <?= e($peer['username']) ?></h1>
<div class="chat"><?php foreach ($list as $m): $mine = (int)$m['sender_id'] === \App\Core\Auth::id(); ?>
  <div class="msg <?= $mine ? 'mine' : '' ?>"><?= nl2br(e($m['body'])) ?><small><?= dt($m['created_at']) ?></small></div>
<?php endforeach; if (!$list): ?><p class="empty">Напишите первое сообщение.</p><?php endif; ?></div>
<form method="post" action="<?= url('/messages/' . $peer['username']) ?>" class="form"><?= csrf_field() ?>
  <label>Сообщение<textarea name="body" rows="3" maxlength="3000" required></textarea></label><button class="btn">Отправить</button></form>
</section></div>
