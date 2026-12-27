<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, DB, View};

final class AuthController {
    private static function next(): string { $n = (string)($_REQUEST['next'] ?? ''); return preg_match('#^/(?!/)#', $n) ? $n : '/account'; }

    function loginForm(array $p): void { if (Auth::check()) redirect('/account'); View::render('auth/login', ['title' => 'Вход', 'next' => self::next()]); }

    function login(array $p): void {
        $ip = $_SERVER['REMOTE_ADDR'] ?? ''; $id = trim((string)($_POST['login'] ?? ''));
        if ((int)DB::val('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at > NOW() - INTERVAL 15 MINUTE', [$ip]) >= 8) {
            flash('Слишком много попыток входа. Подождите 15 минут.', 'err'); redirect('/login');
        }
        $u = DB::one('SELECT * FROM users WHERE username = ? OR email = ?', [$id, $id]);
        if (!$u || !password_verify((string)($_POST['password'] ?? ''), $u['password_hash'])) {
            DB::run('INSERT INTO login_attempts (ip, login) VALUES (?,?)', [$ip, mb_substr($id, 0, 190)]);
            flash('Неверный логин или пароль.', 'err'); redirect('/login?next=' . urlencode(self::next()));
        }
        Auth::login((int)$u['id']);
        redirect(self::next());
    }

    function registerForm(array $p): void { if (Auth::check()) redirect('/account'); View::render('auth/register', ['title' => 'Регистрация']); }

    function register(array $p): void {
        $name = trim((string)($_POST['username'] ?? '')); $email = trim((string)($_POST['email'] ?? ''));
        $pw = (string)($_POST['password'] ?? ''); $err = null;
        if (!preg_match('/^[A-Za-z0-9_]{3,32}$/', $name)) $err = 'Имя: 3–32 символа, латиница, цифры и «_».';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) $err = 'Укажите корректный email.';
        elseif (mb_strlen($pw) < 8) $err = 'Пароль должен быть не короче 8 символов.';
        elseif ($pw !== ($_POST['password2'] ?? '')) $err = 'Пароли не совпадают.';
        elseif (DB::val('SELECT 1 FROM users WHERE username = ? OR email = ?', [$name, $email])) $err = 'Такое имя или email уже занято.';
        if ($err) { flash($err, 'err'); View::render('auth/register', ['title' => 'Регистрация']); return; }
        $id = DB::insert('INSERT INTO users (username, email, password_hash) VALUES (?,?,?)', [$name, $email, password_hash($pw, PASSWORD_DEFAULT)]);
        Auth::login($id);
        flash('Добро пожаловать! Аккаунт создан.');
        redirect('/account');
    }

    function logout(array $p): void { Auth::logout(); redirect('/'); }
}
