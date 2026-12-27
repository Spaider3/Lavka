<form method="post" action="<?= url('/register') ?>" class="form narrow"><?= csrf_field() ?>
  <h1>Регистрация</h1>
  <label>Имя пользователя<input name="username" value="<?= old('username') ?>" required pattern="[A-Za-z0-9_]{3,32}" autocomplete="username"></label>
  <label>Email<input type="email" name="email" value="<?= old('email') ?>" required autocomplete="email"></label>
  <label>Пароль (от 8 символов)<input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
  <label>Повторите пароль<input type="password" name="password2" minlength="8" required autocomplete="new-password"></label>
  <button class="btn">Создать аккаунт</button>
  <p class="muted">Уже есть аккаунт? <a href="<?= url('/login') ?>">Войти</a></p>
</form>
