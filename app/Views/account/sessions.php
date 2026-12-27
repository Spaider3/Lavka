<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section>
  <h1>Мои сессии</h1>
  <p class="muted">Устройства, на которых выполнен вход в ваш аккаунт. Если видите незнакомое — завершите сессию и смените пароль.</p>
  <table class="tbl"><thead><tr><th>Устройство</th><th>IP</th><th>Вход</th><th>Активность</th><th></th></tr></thead><tbody>
  <?php foreach ($list as $s): ?><tr>
    <td><?= e(mb_strimwidth($s['user_agent'] ?: 'Неизвестно', 0, 60, '…')) ?><?= (int)$s['id'] === $current ? ' <span class="tag">это устройство</span>' : '' ?></td>
    <td><?= e($s['ip']) ?></td><td><?= dt($s['created_at']) ?></td><td><?= dt($s['last_seen_at']) ?></td>
    <td><?php if ((int)$s['id'] !== $current): ?><form method="post" action="<?= url('/account/sessions/' . $s['id'] . '/revoke') ?>"><?= csrf_field() ?><button class="link">Завершить</button></form><?php endif; ?></td>
  </tr><?php endforeach; ?></tbody></table>
  <form method="post" action="<?= url('/account/sessions/revoke-others') ?>"><?= csrf_field() ?><button class="btn ghost">Выйти на всех остальных устройствах</button></form>
</section></div>
