<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, DB, View};

final class AccountController {
    function index(array $p): void {
        $id = Auth::id();
        $stats = [
            'orders'   => (int)DB::val('SELECT COUNT(*) FROM orders WHERE buyer_id = ?', [$id]),
            'active'   => (int)DB::val("SELECT COUNT(*) FROM orders WHERE buyer_id = ? AND status IN ('paid','shipped')", [$id]),
            'favs'     => (int)DB::val('SELECT COUNT(*) FROM favorites WHERE user_id = ?', [$id]),
        ];
        View::render('account/index', compact('stats') + ['title' => 'Мой профиль', 'tab' => 'index']);
    }

    function orders(array $p): void {
        $orders = DB::all('SELECT o.*, s.name AS shop_name, (SELECT GROUP_CONCAT(title SEPARATOR ", ") FROM order_items WHERE order_id = o.id) AS titles
                           FROM orders o JOIN shops s ON s.id = o.shop_id WHERE o.buyer_id = ? ORDER BY o.id DESC', [Auth::id()]);
        View::render('account/orders', compact('orders') + ['title' => 'Мои заказы', 'tab' => 'orders']);
    }

    function favorites(array $p): void {
        $items = DB::all('SELECT p.*, s.name AS shop_name FROM favorites f JOIN products p ON p.id = f.product_id JOIN shops s ON s.id = p.shop_id
                          WHERE f.user_id = ? ORDER BY f.created_at DESC', [Auth::id()]);
        View::render('account/favorites', compact('items') + ['title' => 'Избранное', 'tab' => 'favorites']);
    }

    function wallet(array $p): void {
        $tx = DB::all('SELECT * FROM transactions WHERE user_id = ? ORDER BY id DESC LIMIT 100', [Auth::id()]);
        View::render('account/wallet', compact('tx') + ['title' => 'Баланс', 'tab' => 'wallet']);
    }

    function topup(array $p): void {
        if (!config('app.demo_topup')) abort(404);
        $sum = round((float)($_POST['amount'] ?? 0), 2);
        if ($sum < 1 || $sum > 100000) { flash('Сумма пополнения: от 1 до 100 000 ₽.', 'err'); redirect('/account/wallet'); }
        DB::tx(function () use ($sum) {
            DB::run('UPDATE users SET balance = balance + ? WHERE id = ?', [$sum, Auth::id()]);
            DB::run("INSERT INTO transactions (user_id, type, amount, note) VALUES (?, 'topup', ?, 'Демо-пополнение')", [Auth::id(), $sum]);
        });
        flash('Баланс пополнен на ' . money($sum) . '.');
        redirect('/account/wallet');
    }

    function settings(array $p): void { View::render('account/settings', ['title' => 'Настройки', 'tab' => 'settings']); }

    function updateEmail(array $p): void {
        $email = trim((string)($_POST['email'] ?? ''));
        if (!password_verify((string)($_POST['password'] ?? ''), Auth::user()['password_hash'])) flash('Неверный текущий пароль.', 'err');
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) flash('Укажите корректный email.', 'err');
        elseif (DB::val('SELECT 1 FROM users WHERE email = ? AND id <> ?', [$email, Auth::id()])) flash('Этот email уже используется.', 'err');
        else { DB::run('UPDATE users SET email = ? WHERE id = ?', [$email, Auth::id()]); flash('Email обновлён.'); }
        redirect('/account/settings');
    }

    function updatePassword(array $p): void {
        $new = (string)($_POST['new'] ?? '');
        if (!password_verify((string)($_POST['current'] ?? ''), Auth::user()['password_hash'])) flash('Неверный текущий пароль.', 'err');
        elseif (mb_strlen($new) < 8) flash('Новый пароль должен быть не короче 8 символов.', 'err');
        elseif ($new !== ($_POST['new2'] ?? '')) flash('Пароли не совпадают.', 'err');
        else {
            DB::run('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), Auth::id()]);
            DB::run('UPDATE user_sessions SET revoked_at = NOW() WHERE user_id = ? AND id <> ? AND revoked_at IS NULL', [Auth::id(), Auth::user()['sid']]);
            flash('Пароль изменён. На других устройствах выполнен выход.');
        }
        redirect('/account/settings');
    }

    function sessions(array $p): void {
        $list = DB::all('SELECT * FROM user_sessions WHERE user_id = ? AND revoked_at IS NULL ORDER BY last_seen_at DESC', [Auth::id()]);
        View::render('account/sessions', ['list' => $list, 'current' => (int)Auth::user()['sid'], 'title' => 'Мои сессии', 'tab' => 'sessions']);
    }

    function revokeSession(array $p): void {
        DB::run('UPDATE user_sessions SET revoked_at = NOW() WHERE id = ? AND user_id = ?', [(int)$p['id'], Auth::id()]);
        flash('Сессия завершена.');
        redirect('/account/sessions');
    }

    function revokeOthers(array $p): void {
        DB::run('UPDATE user_sessions SET revoked_at = NOW() WHERE user_id = ? AND id <> ? AND revoked_at IS NULL', [Auth::id(), Auth::user()['sid']]);
        flash('Выход выполнен на всех остальных устройствах.');
        redirect('/account/sessions');
    }
}
