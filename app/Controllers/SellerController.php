<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, DB, Upload, View};
use App\Models\Category;

final class SellerController {
    function dashboard(array $p): void {
        $shop = Auth::shop(); $stats = null;
        if ($shop) $stats = [
            'products' => (int)DB::val('SELECT COUNT(*) FROM products WHERE shop_id = ?', [$shop['id']]),
            'new'      => (int)DB::val("SELECT COUNT(*) FROM orders WHERE shop_id = ? AND status = 'paid'", [$shop['id']]),
            'shipped'  => (int)DB::val("SELECT COUNT(*) FROM orders WHERE shop_id = ? AND status = 'shipped'", [$shop['id']]),
        ];
        View::render('seller/dashboard', compact('shop', 'stats') + ['title' => 'Мой магазин', 'tab' => 'seller']);
    }

    function saveShop(array $p): void {
        $name = trim((string)($_POST['name'] ?? '')); $desc = trim((string)($_POST['description'] ?? '')); $shop = Auth::shop();
        if (mb_strlen($name) < 3 || mb_strlen($name) > 100 || mb_strlen($desc) > 3000) { flash('Название — от 3 до 100 символов, описание — до 3000.', 'err'); redirect('/seller'); }
        if ($shop) DB::run('UPDATE shops SET name = ?, description = ? WHERE id = ?', [$name, $desc, $shop['id']]);
        else DB::tx(function () use ($name, $desc) {
            DB::insert('INSERT INTO shops (owner_id, name, slug, description) VALUES (?,?,?,?)', [Auth::id(), $name, unique_slug('shops', $name), $desc]);
            DB::run("UPDATE users SET role = 'seller' WHERE id = ? AND role = 'buyer'", [Auth::id()]);
        });
        flash($shop ? 'Магазин обновлён.' : 'Магазин создан. Добавьте первый товар.');
        redirect($shop ? '/seller' : '/seller/products/new');
    }

    function products(array $p): void {
        $items = DB::all('SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id = p.category_id WHERE p.shop_id = ? ORDER BY p.id DESC', [Auth::shop()['id']]);
        View::render('seller/products', compact('items') + ['title' => 'Мои товары', 'tab' => 'seller']);
    }

    private static function mine(int $id): array {
        return DB::one('SELECT * FROM products WHERE id = ? AND shop_id = ?', [$id, Auth::shop()['id']]) ?: abort(404);
    }

    function productForm(array $p): void {
        $pr = isset($p['id']) ? self::mine((int)$p['id']) : null;
        View::render('seller/product_form', ['pr' => $pr, 'cats' => Category::options(), 'title' => $pr ? 'Редактирование товара' : 'Новый товар', 'tab' => 'seller']);
    }

    function productSave(array $p): void {
        $pr = isset($p['id']) ? self::mine((int)$p['id']) : null;
        $title = trim((string)($_POST['title'] ?? '')); $desc = trim((string)($_POST['description'] ?? ''));
        $price = (float)str_replace(',', '.', (string)($_POST['price'] ?? 0)); $stock = (int)($_POST['stock'] ?? 0); $cat = (int)($_POST['category_id'] ?? 0);
        $back = $pr ? '/seller/products/' . $pr['id'] . '/edit' : '/seller/products/new';
        if (mb_strlen($title) < 3 || mb_strlen($title) > 160 || $desc === '' || $price <= 0 || $price > 9999999 || $stock < 0 || !DB::val('SELECT 1 FROM categories WHERE id = ?', [$cat])) {
            flash('Проверьте поля: название (от 3 символов), описание, категория, цена больше нуля, количество не меньше нуля.', 'err'); redirect($back);
        }
        try { $img = Upload::image('image'); } catch (\RuntimeException $e) { flash($e->getMessage(), 'err'); redirect($back); }
        $active = isset($_POST['is_active']) ? 1 : 0;
        if ($pr) {
            DB::run('UPDATE products SET title=?, description=?, price=?, stock=?, category_id=?, is_active=?, image=COALESCE(?, image) WHERE id=?',
                [$title, $desc, round($price, 2), $stock, $cat, $active, $img, $pr['id']]);
            flash('Товар сохранён.');
        } else {
            DB::insert('INSERT INTO products (shop_id, category_id, title, slug, description, price, stock, image, is_active) VALUES (?,?,?,?,?,?,?,?,?)',
                [Auth::shop()['id'], $cat, $title, unique_slug('products', $title), $desc, round($price, 2), $stock, $img, $active]);
            flash('Товар добавлен.');
        }
        redirect('/seller/products');
    }

    function toggle(array $p): void {
        $pr = self::mine((int)$p['id']);
        DB::run('UPDATE products SET is_active = 1 - is_active WHERE id = ?', [$pr['id']]);
        redirect('/seller/products');
    }

    function orders(array $p): void {
        $orders = DB::all('SELECT o.*, u.username AS buyer, (SELECT GROUP_CONCAT(CONCAT(title, " × ", qty) SEPARATOR ", ") FROM order_items WHERE order_id = o.id) AS titles
                           FROM orders o JOIN users u ON u.id = o.buyer_id WHERE o.shop_id = ? ORDER BY FIELD(o.status, "paid", "shipped", "completed", "cancelled"), o.id DESC', [Auth::shop()['id']]);
        View::render('seller/orders', compact('orders') + ['title' => 'Заказы магазина', 'tab' => 'seller']);
    }
}
