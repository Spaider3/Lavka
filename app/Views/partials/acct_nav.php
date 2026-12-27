<?php
use App\Core\Auth;
$tabs = ['index' => ['/account', 'Профиль'], 'orders' => ['/account/orders', 'Заказы'], 'favorites' => ['/account/favorites', 'Избранное'],
         'messages' => ['/messages', 'Сообщения'], 'wallet' => ['/account/wallet', 'Баланс'], 'settings' => ['/account/settings', 'Настройки'],
         'sessions' => ['/account/sessions', 'Сессии'], 'seller' => ['/seller', Auth::shop() ? 'Мой магазин' : 'Открыть магазин']];
?>
<aside class="side"><nav aria-label="Личный кабинет">
  <?php foreach ($tabs as $k => [$href, $label]): ?><a href="<?= url($href) ?>"<?= ($tab ?? '') === $k ? ' aria-current="page"' : '' ?>><?= e($label) ?></a><?php endforeach; ?>
  <form method="post" action="<?= url('/logout') ?>"><?= csrf_field() ?><button class="link">Выйти</button></form>
</nav></aside>
