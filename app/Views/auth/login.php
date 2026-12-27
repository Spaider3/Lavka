<form method="post" action="<?= url('/login') ?>" class="form narrow"><?= csrf_field() ?>
  <h1>Вход</h1>
  <input type="hidden" name="next" value="<?= e($next) ?>">
  <label>Имя или email<input name="login" value="<?= old('login') ?>" required autofocus autocomplete="username"></label>
  <label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
  <button class="btn">Войти</button>
  <p class="muted">Нет аккаунта? <a href="<?= url('/register') ?>">Зарегистрироваться</a></p>
</form>
