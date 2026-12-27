<?php
use App\Core\{Auth, DB};
use App\Models\Category;
$me = Auth::user(); $cartCount = 0; $unread = 0;
if ($me) {
    $cartCount = (int)DB::val('SELECT COALESCE(SUM(qty),0) FROM cart_items WHERE user_id = ?', [$me['id']]);
    $unread = (int)DB::val('SELECT COUNT(*) FROM messages WHERE recipient_id = ? AND read_at IS NULL', [$me['id']]);
}
?><!doctype html>
<html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(!empty($title) ? $title . ' — ' : '') . e(config('app.name')) ?></title>
<link rel="stylesheet" href="<?= asset('style.css') ?>">
</head><body>
<header class="top">
  <div class="wrap bar">
    <a class="logo" href="<?= url('/') ?>"><?= e(config('app.name')) ?></a>
    <form class="search" action="<?= url('/catalog') ?>" role="search">
      <input name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Керамика, шрифты, постеры…" aria-label="Поиск по каталогу"><button>Найти</button>
    </form>
    <nav class="acts" aria-label="Аккаунт">
      <?php if ($me): ?>
        <a href="<?= url('/cart') ?>">Корзина<?= $cartCount ? ' <b class="dot">' . $cartCount . '</b>' : '' ?></a>
        <a href="<?= url('/messages') ?>">Сообщения<?= $unread ? ' <b class="dot">' . $unread . '</b>' : '' ?></a>
        <a href="<?= url('/account') ?>"><?= e($me['username']) ?> · <?= money($me['balance']) ?></a>
      <?php else: ?>
        <a href="<?= url('/login') ?>">Войти</a><a class="btn sm" href="<?= url('/register') ?>">Регистрация</a>
      <?php endif; ?>
    </nav>
  </div>
  <nav class="wrap cats" aria-label="Категории">
    <?php foreach (Category::roots() as $c): ?><a href="<?= url('/catalog/' . $c['slug']) ?>"><?= e($c['name']) ?></a><?php endforeach; ?>
    <a href="<?= url('/shops') ?>" class="sep">Магазины</a>
    <?php if ($me): ?><a href="<?= url('/seller') ?>"><?= Auth::shop() ? 'Мой магазин' : 'Открыть магазин' ?></a><?php endif; ?>
    <?php if (Auth::is('admin')): ?><a href="<?= url('/admin') ?>">Админка</a><?php endif; ?>
  </nav>
</header>
<main class="wrap">
  <?php foreach (flash() as [$t, $m]): ?><div class="flash <?= $t === 'err' ? 'err' : 'ok' ?>" role="status"><?= e($m) ?></div><?php endforeach; ?>
  <?= $content ?>
</main>
<footer class="wrap foot">© <?= date('Y') ?> <?= e(config('app.name')) ?>. Платёж удерживается до подтверждения получения товара.</footer>
</body></html>
