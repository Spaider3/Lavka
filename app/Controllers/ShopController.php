<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{DB, View};

final class ShopController {
    function index(array $p): void {
        $shops = DB::all('SELECT s.*, u.username, (SELECT COUNT(*) FROM products WHERE shop_id = s.id AND is_active = 1) AS cnt
                          FROM shops s JOIN users u ON u.id = s.owner_id ORDER BY cnt DESC, s.id DESC');
        View::render('shops/index', compact('shops') + ['title' => 'Магазины']);
    }
    function show(array $p): void {
        $shop = DB::one('SELECT s.*, u.username FROM shops s JOIN users u ON u.id = s.owner_id WHERE s.slug = ?', [$p['slug']]) ?: abort(404);
        $items = DB::all('SELECT p.*, ? AS shop_name FROM products p WHERE p.shop_id = ? AND p.is_active = 1 ORDER BY p.id DESC LIMIT 60', [$shop['name'], $shop['id']]);
        $done = (int)DB::val("SELECT COUNT(*) FROM orders WHERE shop_id = ? AND status = 'completed'", [$shop['id']]);
        View::render('shops/show', compact('shop', 'items', 'done') + ['title' => $shop['name']]);
    }
}
