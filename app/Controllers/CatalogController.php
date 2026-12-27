<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{DB, View};
use App\Models\Category;

final class CatalogController {
    function index(array $p): void {
        $cat = null; $where = ['p.is_active = 1']; $args = [];
        if (!empty($p['slug'])) {
            $cat = DB::one('SELECT * FROM categories WHERE slug = ?', [$p['slug']]) ?: abort(404);
            $where[] = 'p.category_id IN (' . implode(',', Category::descendantIds((int)$cat['id'])) . ')';
        }
        $q = trim((string)($_GET['q'] ?? ''));
        if ($q !== '') { $like = '%' . addcslashes($q, '%_\\') . '%'; $where[] = '(p.title LIKE ? OR p.description LIKE ?)'; array_push($args, $like, $like); }
        $min = trim((string)($_GET['min'] ?? '')); $max = trim((string)($_GET['max'] ?? ''));
        if (is_numeric($min)) { $where[] = 'p.price >= ?'; $args[] = $min; }
        if (is_numeric($max)) { $where[] = 'p.price <= ?'; $args[] = $max; }
        $sort = $_GET['sort'] ?? 'new';
        $order = ['new' => 'p.id DESC', 'cheap' => 'p.price ASC', 'expensive' => 'p.price DESC'][$sort] ?? 'p.id DESC';

        $per = (int)config('app.per_page', 12);
        $w = implode(' AND ', $where);
        $total = (int)DB::val("SELECT COUNT(*) FROM products p WHERE $w", $args);
        $pages = max(1, (int)ceil($total / $per));
        $page = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
        $items = DB::all("SELECT p.*, s.name AS shop_name FROM products p JOIN shops s ON s.id = p.shop_id WHERE $w ORDER BY $order LIMIT $per OFFSET " . (($page - 1) * $per), $args);

        $crumbs = $cat ? Category::path((int)$cat['id']) : [];
        $subs = $cat ? Category::children((int)$cat['id']) : Category::roots();
        View::render('catalog/index', compact('cat', 'items', 'total', 'page', 'pages', 'crumbs', 'subs', 'q', 'min', 'max', 'sort') + ['title' => $cat['name'] ?? 'Каталог']);
    }
}
