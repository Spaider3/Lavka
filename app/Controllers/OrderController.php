<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, DB, View};
use App\Services\OrderService;

final class OrderController {
    function show(array $p): void {
        $o = DB::one('SELECT o.*, s.name AS shop_name, s.slug AS shop_slug, s.owner_id, b.username AS buyer, ow.username AS seller
                      FROM orders o JOIN shops s ON s.id = o.shop_id JOIN users b ON b.id = o.buyer_id JOIN users ow ON ow.id = s.owner_id WHERE o.id = ?', [(int)$p['id']]) ?: abort(404);
        $uid = Auth::id();
        if ($uid !== (int)$o['buyer_id'] && $uid !== (int)$o['owner_id']) abort(404);
        $items = DB::all('SELECT i.*, p.slug FROM order_items i JOIN products p ON p.id = i.product_id WHERE i.order_id = ?', [$o['id']]);
        View::render('account/order', ['o' => $o, 'items' => $items, 'isBuyer' => $uid === (int)$o['buyer_id'], 'title' => 'Заказ №' . $o['id'], 'tab' => 'orders']);
    }

    function act(array $p): void {
        $id = (int)$p['id'];
        try {
            match ($p['action']) {
                'ship'     => OrderService::ship($id, Auth::id()),
                'complete' => OrderService::complete($id, Auth::id()),
                'cancel'   => OrderService::cancel($id, Auth::id()),
                default    => abort(404),
            };
            flash(['ship' => 'Заказ отмечен как отправленный.', 'complete' => 'Получение подтверждено — спасибо!', 'cancel' => 'Заказ отменён, деньги возвращены покупателю.'][$p['action']]);
        } catch (\RuntimeException $e) { flash($e->getMessage(), 'err'); }
        redirect('/orders/' . $id);
    }
}
