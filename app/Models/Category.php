<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\DB;

final class Category {
    static function all(): array { static $c; return $c ??= DB::all('SELECT * FROM categories ORDER BY sort, name'); }
    static function roots(): array { return array_values(array_filter(self::all(), fn($c) => empty($c['parent_id']))); }
    static function children(int $id): array { return array_values(array_filter(self::all(), fn($c) => (int)$c['parent_id'] === $id)); }
    /** id категории и всех вложенных. */
    static function descendantIds(int $id): array {
        $ids = [$id];
        do {
            $added = false;
            foreach (self::all() as $c) {
                if (!empty($c['parent_id']) && in_array((int)$c['parent_id'], $ids, true) && !in_array((int)$c['id'], $ids, true)) { $ids[] = (int)$c['id']; $added = true; }
            }
        } while ($added);
        return $ids;
    }
    /** Цепочка от корня до категории (для хлебных крошек). */
    static function path(int $id): array {
        $by = array_column(self::all(), null, 'id'); $out = [];
        while ($id && isset($by[$id])) { array_unshift($out, $by[$id]); $id = (int)$by[$id]['parent_id']; }
        return $out;
    }
    /** Плоский список для <select> с отступами по уровню. */
    static function options(?int $parent = null, int $depth = 0): array {
        $out = [];
        foreach (self::all() as $c) {
            if ((empty($c['parent_id']) ? null : (int)$c['parent_id']) === $parent) {
                $out[] = ['id' => (int)$c['id'], 'name' => str_repeat('— ', $depth) . $c['name']];
                $out = array_merge($out, self::options((int)$c['id'], $depth + 1));
            }
        }
        return $out;
    }
}
