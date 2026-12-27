<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section>
  <h1>Баланс: <?= money(\App\Core\Auth::user()['balance']) ?></h1>
  <?php if (config('app.demo_topup')): ?>
  <form method="post" action="<?= url('/account/wallet/topup') ?>" class="form row"><?= csrf_field() ?>
    <label>Сумма, ₽<input type="number" name="amount" min="1" max="100000" step="1" value="1000" required></label>
    <button class="btn">Пополнить (демо)</button>
  </form>
  <p class="muted">Демо-режим: деньги не списываются с реальной карты. Для боевого сайта подключите платёжного провайдера и отключите <code>demo_topup</code>.</p>
  <?php endif; ?>
  <h2>История операций</h2>
  <?php if (!$tx): ?><p class="empty">Операций пока нет.</p><?php else: ?>
  <table class="tbl"><thead><tr><th>Дата</th><th>Описание</th><th>Сумма</th></tr></thead><tbody>
  <?php foreach ($tx as $t): ?><tr><td><?= dt($t['created_at']) ?></td><td><?= e($t['note']) ?></td><td class="<?= $t['amount'] < 0 ? 'neg' : 'pos' ?>"><?= ($t['amount'] > 0 ? '+' : '') . money($t['amount']) ?></td></tr><?php endforeach; ?>
  </tbody></table><?php endif; ?>
</section></div>
