<div class="acct"><?php partial('acct_nav', compact('tab')); ?>
<section>
  <h1>Настройки</h1>
  <form method="post" action="<?= url('/account/settings/email') ?>" class="form"><?= csrf_field() ?>
    <h2>Email</h2>
    <label>Новый email<input type="email" name="email" value="<?= e(\App\Core\Auth::user()['email']) ?>" required></label>
    <label>Текущий пароль<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn">Сохранить email</button>
  </form>
  <form method="post" action="<?= url('/account/settings/password') ?>" class="form"><?= csrf_field() ?>
    <h2>Пароль</h2>
    <label>Текущий пароль<input type="password" name="current" required autocomplete="current-password"></label>
    <label>Новый пароль (от 8 символов)<input type="password" name="new" minlength="8" required autocomplete="new-password"></label>
    <label>Повторите новый пароль<input type="password" name="new2" minlength="8" required autocomplete="new-password"></label>
    <button class="btn">Сменить пароль</button>
  </form>
</section></div>
