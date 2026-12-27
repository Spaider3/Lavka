<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\DB;

/** Вся денежная логика: оплата с баланса, удержание, выплата продавцу, возврат. Каждая операция — одна транзакция. */
final class OrderService {
    /** Создаёт по одному заказу на каждый магазин из корзины. Возвращает число заказов. */
    static function checkout(int $uid): int {
        return DB::tx(function () use ($uid) {
            $bal = (float)DB::val('SELECT balance FROM users WHERE id = ? FOR UPDATE', [$uid]);
            $items = DB::all('SELECT c.qty, p.id, p.shop_id, p.title, p.price, p.stock, p.is_active, s.owner_id
                              FROM cart_items c JOIN products p ON p.id = c.product_id JOIN shops s ON s.id = p.shop_id
                              WHERE c.user_id = ? FOR UPDATE', [$uid]);
            if (!$items) throw new \RuntimeException('Корзина пуста.');
            $byShop = []; $total = 0.0;
            foreach ($items as $i) {
                if (!$i['is_active'] || (int)$i['stock'] < (int)$i['qty']) throw new \RuntimeException('Товара «' . $i['title'] . '» недостаточно в наличии. Измените количество в корзине.');
                if ((int)$i['owner_id'] === $uid) throw new \RuntimeException('Нельзя купить товар из собственного магазина.');
                $byShop[$i['shop_id']][] = $i; $total += (float)$i['price'] * (int)$i['qty'];
            }
            $total = round($total, 2);
            if ($bal + 0.001 < $total) throw new \RuntimeException('Не хватает средств: нужно ' . money($total) . ', на балансе ' . money($bal) . '.');
            foreach ($byShop as $shopId => $rows) {
                $sum = round(array_sum(array_map(fn($r) => (float)$r['price'] * (int)$r['qty'], $rows)), 2);
                $oid = DB::insert('INSERT INTO orders (buyer_id, shop_id, total) VALUES (?,?,?)', [$uid, $shopId, $sum]);
                foreach ($rows as $r) {
                    DB::run('INSERT INTO order_items (order_id, product_id, title, price, qty) VALUES (?,?,?,?,?)', [$oid, $r['id'], $r['title'], $r['price'], $r['qty']]);
                    DB::run('UPDATE products SET stock = stock - ? WHERE id = ?', [$r['qty'], $r['id']]);
                }
                DB::run('UPDATE users SET balance = balance - ? WHERE id = ?', [$sum, $uid]);
                DB::run('INSERT INTO transactions (user_id, order_id, type, amount, note) VALUES (?,?,?,?,?)', [$uid, $oid, 'hold', -$sum, 'Оплата заказа №' . $oid . ' (средства удержаны до получения)']);
            }
            DB::run('DELETE FROM cart_items WHERE user_id = ?', [$uid]);
            return count($byShop);
        });
    }

    private static function lock(int $id): array {
        $o = DB::one('SELECT o.*, s.owner_id FROM orders o JOIN shops s ON s.id = o.shop_id WHERE o.id = ? FOR UPDATE', [$id]);
        if (!$o) throw new \RuntimeException('Заказ не найден.');
        return $o;
    }

    static function ship(int $orderId, int $uid): void {
        DB::tx(function () use ($orderId, $uid) {
            $o = self::lock($orderId);
            if ((int)$o['owner_id'] !== $uid || $o['status'] !== 'paid') throw new \RuntimeException('Это действие сейчас недоступно.');
            DB::run("UPDATE orders SET status = 'shipped' WHERE id = ?", [$orderId]);
        });
    }

    /** Покупатель подтвердил получение: продавец получает сумму за вычетом комиссии. */
    static function complete(int $orderId, int $uid): void {
        DB::tx(function () use ($orderId, $uid) {
            $o = self::lock($orderId);
            if ((int)$o['buyer_id'] !== $uid || $o['status'] !== 'shipped') throw new \RuntimeException('Это действие сейчас недоступно.');
            $rate = (float)config('app.commission', 0);
            $net = round((float)$o['total'] * (1 - $rate), 2);
            DB::run('UPDATE users SET balance = balance + ? WHERE id = ?', [$net, $o['owner_id']]);
            DB::run('INSERT INTO transactions (user_id, order_id, type, amount, note) VALUES (?,?,?,?,?)',
                [$o['owner_id'], $orderId, 'release', $net, 'Выплата по заказу №' . $orderId . ', комиссия ' . round($rate * 100) . '%']);
            DB::run("UPDATE orders SET status = 'completed' WHERE id = ?", [$orderId]);
        });
    }

    /** Отмена до отправки (покупателем или продавцом): деньги возвращаются, остатки восстанавливаются. */
    static function cancel(int $orderId, int $uid): void {
        DB::tx(function () use ($orderId, $uid) {
            $o = self::lock($orderId);
            if ($o['status'] !== 'paid' || !in_array($uid, [(int)$o['buyer_id'], (int)$o['owner_id']], true)) throw new \RuntimeException('Отменить заказ уже нельзя.');
            DB::run('UPDATE users SET balance = balance + ? WHERE id = ?', [$o['total'], $o['buyer_id']]);
            DB::run('INSERT INTO transactions (user_id, order_id, type, amount, note) VALUES (?,?,?,?,?)', [$o['buyer_id'], $orderId, 'refund', $o['total'], 'Возврат по заказу №' . $orderId]);
            foreach (DB::all('SELECT product_id, qty FROM order_items WHERE order_id = ?', [$orderId]) as $i)
                DB::run('UPDATE products SET stock = stock + ? WHERE id = ?', [$i['qty'], $i['product_id']]);
            DB::run("UPDATE orders SET status = 'cancelled' WHERE id = ?", [$orderId]);
        });
    }
}
