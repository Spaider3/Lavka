<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, DB, View};
use App\Models\Category;

final class ProductController {
    private static function canReview(int $productId): bool {
        return Auth::check() && (bool)DB::val("SELECT 1 FROM orders o JOIN order_items i ON i.order_id = o.id
            WHERE o.buyer_id = ? AND o.status = 'completed' AND i.product_id = ? LIMIT 1", [Auth::id(), $productId]);
    }

    function show(array $p): void {
        $pr = DB::one('SELECT p.*, s.name AS shop_name, s.slug AS shop_slug, u.username AS seller FROM products p
                       JOIN shops s ON s.id = p.shop_id JOIN users u ON u.id = s.owner_id WHERE p.slug = ?', [$p['slug']]) ?: abort(404);
        $own = Auth::shop() && (int)Auth::shop()['id'] === (int)$pr['shop_id'];
        if (!$pr['is_active'] && !$own) abort(404);
        $crumbs = Category::path((int)$pr['category_id']);
        $reviews = DB::all('SELECT r.*, u.username FROM reviews r JOIN users u ON u.id = r.user_id WHERE r.product_id = ? ORDER BY r.id DESC', [$pr['id']]);
        $avg = $reviews ? array_sum(array_column($reviews, 'rating')) / count($reviews) : null;
        $fav = Auth::check() && DB::val('SELECT 1 FROM favorites WHERE user_id = ? AND product_id = ?', [Auth::id(), $pr['id']]);
        $canReview = self::canReview((int)$pr['id']);
        $related = DB::all('SELECT p.*, s.name AS shop_name FROM products p JOIN shops s ON s.id = p.shop_id
                            WHERE p.category_id = ? AND p.id <> ? AND p.is_active = 1 ORDER BY p.id DESC LIMIT 4', [$pr['category_id'], $pr['id']]);
        View::render('catalog/product', compact('pr', 'own', 'crumbs', 'reviews', 'avg', 'fav', 'canReview', 'related') + ['title' => $pr['title']]);
    }

    function review(array $p): void {
        $pr = DB::one('SELECT id, slug FROM products WHERE slug = ?', [$p['slug']]) ?: abort(404);
        $rating = (int)($_POST['rating'] ?? 0); $body = trim((string)($_POST['body'] ?? ''));
        if (!self::canReview((int)$pr['id'])) flash('Отзыв можно оставить после получения товара.', 'err');
        elseif ($rating < 1 || $rating > 5 || $body === '' || mb_strlen($body) > 2000) flash('Поставьте оценку от 1 до 5 и напишите текст отзыва (до 2000 символов).', 'err');
        else {
            DB::run('INSERT INTO reviews (product_id, user_id, rating, body) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE rating = VALUES(rating), body = VALUES(body)',
                [$pr['id'], Auth::id(), $rating, $body]);
            flash('Отзыв сохранён.');
        }
        redirect('/product/' . $pr['slug']);
    }

    function favorite(array $p): void {
        $id = (int)$p['id'];
        if (!DB::val('SELECT 1 FROM products WHERE id = ?', [$id])) abort(404);
        if (DB::val('SELECT 1 FROM favorites WHERE user_id = ? AND product_id = ?', [Auth::id(), $id])) DB::run('DELETE FROM favorites WHERE user_id = ? AND product_id = ?', [Auth::id(), $id]);
        else DB::run('INSERT INTO favorites (user_id, product_id) VALUES (?,?)', [Auth::id(), $id]);
        back('/account/favorites');
    }
}
