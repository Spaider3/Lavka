<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{DB, View};

final class HomeController {
    function index(array $p): void {
        $new = DB::all('SELECT p.*, s.name AS shop_name FROM products p JOIN shops s ON s.id = p.shop_id WHERE p.is_active = 1 AND p.stock > 0 ORDER BY p.id DESC LIMIT 8');
        $shops = DB::all('SELECT s.*, (SELECT COUNT(*) FROM products WHERE shop_id = s.id AND is_active = 1) AS cnt FROM shops s ORDER BY s.id DESC LIMIT 4');
        View::render('home', compact('new', 'shops'));
    }
}
