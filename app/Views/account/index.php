<div class="acct"><?php partial('acct_nav', compact('tab')); $u = \App\Core\Auth::user(); ?>
<section>
  <h1>Мой профиль</h1>
  <dl class="kv">
    <dt>Имя</dt><dd><?= e($u['username']) ?></dd>
    <dt>Email</dt><dd><?= e($u['email']) ?></dd>
    <dt>Роль</dt><dd><?= ['buyer' => 'Покупатель', 'seller' => 'Продавец', 'admin' => 'Администратор'][$u['role']] ?></dd>
    <dt>Баланс</dt><dd><?= money($u['balance']) ?> · <a href="<?= url('/account/wallet') ?>">пополнить</a></dd>
    <dt>На сайте с</dt><dd><?= date('d.m.Y', strtotime($u['created_at'])) ?></dd>
  </dl>
  <p>Заказов: <a href="<?= url('/account/orders') ?>"><?= $stats['orders'] ?></a>, из них в работе: <?= $stats['active'] ?>. В избранном: <a href="<?= url('/account/favorites') ?>"><?= $stats['favs'] ?></a>.</p>
</section></div>
