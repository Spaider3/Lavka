<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, DB, View};
use App\Services\OrderService;

final class CartController {
    function index(array $p): void {
        $rows = DB::all('SELECT c.qty, p.*, s.name AS shop_name, s.id AS sid FROM cart_items c JOIN products p ON p.id = c.product_id
                         JOIN shops s ON s.id = p.shop_id WHERE c.user_id = ? ORDER BY s.id, p.title', [Auth::id()]);
        $groups = []; $total = 0.0;
        foreach ($rows as $r) { $groups[$r['shop_name']][] = $r; $total += (float)$r['price'] * (int)$r['qty']; }
        View::render('cart/index', compact('groups', 'total') + ['title' => 'Корзина']);
    }

    function add(array $p): void {
        $pr = DB::one('SELECT p.*, s.owner_id FROM products p JOIN shops s ON s.id = p.shop_id WHERE p.id = ? AND p.is_active = 1', [(int)($_POST['product_id'] ?? 0)]) ?: abort(404);
        if ((int)$pr['owner_id'] === Auth::id()) { flash('Это товар из вашего магазина.', 'err'); back('/'); }
        $have = (int)DB::val('SELECT qty FROM cart_items WHERE user_id = ? AND product_id = ?', [Auth::id(), $pr['id']]);
        $qty = min((int)$pr['stock'], $have + max(1, (int)($_POST['qty'] ?? 1)));
        if ($qty < 1) { flash('Товара нет в наличии.', 'err'); back('/'); }
        DB::run('INSERT INTO cart_items (user_id, product_id, qty) VALUES (?,?,?) ON DUPLICATE KEY UPDATE qty = VALUES(qty)', [Auth::id(), $pr['id'], $qty]);
        flash('Добавлено в корзину: ' . $pr['title']);
        back('/cart');
    }

    function update(array $p): void {
        foreach ((array)($_POST['qty'] ?? []) as $pid => $q) {
            $pid = (int)$pid; $q = (int)$q;
            $stock = (int)DB::val('SELECT stock FROM products WHERE id = ?', [$pid]);
            if ($q < 1) DB::run('DELETE FROM cart_items WHERE user_id = ? AND product_id = ?', [Auth::id(), $pid]);
            else DB::run('UPDATE cart_items SET qty = ? WHERE user_id = ? AND product_id = ?', [min($q, max(1, $stock)), Auth::id(), $pid]);
        }
        redirect('/cart');
    }

    function remove(array $p): void {
        DB::run('DELETE FROM cart_items WHERE user_id = ? AND product_id = ?', [Auth::id(), (int)$p['id']]);
        redirect('/cart');
    }

    function checkout(array $p): void {
        try {
            $n = OrderService::checkout(Auth::id());
            flash($n > 1 ? "Оплачено. Создано заказов: $n — по одному на магазин." : 'Заказ оплачен. Деньги будут переданы продавцу после вашего подтверждения получения.');
            redirect('/account/orders');
        } catch (\RuntimeException $e) {
            flash($e->getMessage(), 'err'); redirect('/cart');
        }
    }
}
