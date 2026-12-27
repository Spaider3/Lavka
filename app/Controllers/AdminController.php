<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{DB, View};
use App\Models\Category;

final class AdminController {
    function index(array $p): void {
        $users = DB::all('SELECT id, username, email, role, balance, created_at FROM users ORDER BY id DESC LIMIT 100');
        $stats = [
            'users'    => (int)DB::val('SELECT COUNT(*) FROM users'),
            'shops'    => (int)DB::val('SELECT COUNT(*) FROM shops'),
            'products' => (int)DB::val('SELECT COUNT(*) FROM products'),
            'turnover' => (float)DB::val("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status = 'completed'"),
        ];
        View::render('admin/index', ['users' => $users, 'stats' => $stats, 'cats' => Category::options(), 'title' => 'Администрирование', 'tab' => 'admin']);
    }

    function addCategory(array $p): void {
        $name = trim((string)($_POST['name'] ?? '')); $parent = (int)($_POST['parent_id'] ?? 0) ?: null;
        if ($name === '' || mb_strlen($name) > 100) flash('Укажите название категории.', 'err');
        else {
            DB::insert('INSERT INTO categories (parent_id, name, slug) VALUES (?,?,?)', [$parent, $name, unique_slug('categories', $name)]);
            flash('Категория добавлена.');
        }
        redirect('/admin');
    }

    function deleteCategory(array $p): void {
        try { DB::run('DELETE FROM categories WHERE id = ?', [(int)$p['id']]); flash('Категория удалена вместе с вложенными.'); }
        catch (\PDOException $e) { flash('Нельзя удалить: в категории есть товары.', 'err'); }
        redirect('/admin');
    }

    function topup(array $p): void {
        $sum = round((float)($_POST['amount'] ?? 0), 2);
        if ($sum == 0.0 || abs($sum) > 1000000) { flash('Укажите сумму (можно отрицательную для списания).', 'err'); redirect('/admin'); }
        DB::tx(function () use ($p, $sum) {
            DB::run('UPDATE users SET balance = balance + ? WHERE id = ?', [$sum, (int)$p['id']]);
            DB::run("INSERT INTO transactions (user_id, type, amount, note) VALUES (?, 'topup', ?, 'Корректировка администратором')", [(int)$p['id'], $sum]);
        });
        flash('Баланс изменён.');
        redirect('/admin');
    }
}
