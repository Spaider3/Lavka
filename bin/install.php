<?php
declare(strict_types=1);
/**
 * Установка: php bin/install.php [--no-demo]
 * Создаёт таблицы, дерево категорий, администратора и (по умолчанию) демо-данные.
 * База данных должна уже существовать и быть указана в config/config.php.
 */
require __DIR__ . '/../app/bootstrap.php';

use App\Core\DB;

DB::pdo()->exec(file_get_contents(ROOT . '/database/schema.sql'));
echo "Таблицы созданы.\n";

$tree = [
    'Керамика' => ['Посуда', 'Вазы и кашпо', 'Фигурки'],
    'Текстиль' => ['Одежда', 'Пледы и подушки', 'Сумки'],
    'Печать и постеры' => ['Постеры', 'Открытки', 'Стикеры'],
    'Украшения' => ['Серьги', 'Кольца', 'Подвески'],
    'Дерево' => ['Кухонные принадлежности', 'Декор', 'Игрушки'],
    'Цифровые товары' => ['Шаблоны', 'Шрифты', 'Иконки и графика', 'Фото и текстуры'],
];
if (!DB::val('SELECT 1 FROM categories LIMIT 1')) {
    $sort = 0;
    foreach ($tree as $root => $kids) {
        $rid = DB::insert('INSERT INTO categories (name, slug, sort) VALUES (?,?,?)', [$root, unique_slug('categories', $root), $sort += 10]);
        foreach ($kids as $k) DB::insert('INSERT INTO categories (parent_id, name, slug) VALUES (?,?,?)', [$rid, $k, unique_slug('categories', $k)]);
    }
    echo "Категории созданы.\n";
}

$mkUser = function (string $name, string $role, float $balance = 0): array {
    $pw = bin2hex(random_bytes(5));
    $id = DB::insert('INSERT INTO users (username, email, password_hash, role, balance) VALUES (?,?,?,?,?)',
        [$name, $name . '@example.com', password_hash($pw, PASSWORD_DEFAULT), $role, $balance]);
    echo sprintf("  %-12s пароль: %s\n", $name, $pw);
    return [$id, $pw];
};

if (!DB::val("SELECT 1 FROM users WHERE role = 'admin' LIMIT 1")) {
    echo "Созданы пользователи (запишите пароли, повторно они не показываются):\n";
    $mkUser('admin', 'admin');

    if (!in_array('--no-demo', $argv, true)) {
        [$sid] = $mkUser('demo_seller', 'seller');
        $mkUser('demo_buyer', 'buyer', 5000);
        $shop = DB::insert('INSERT INTO shops (owner_id, name, slug, description) VALUES (?,?,?,?)',
            [$sid, 'Мастерская Лена', 'masterskaya-lena', 'Небольшая студия: керамика ручной работы и цифровые шаблоны для оформления.']);
        $cat = fn(string $n) => (int)DB::val('SELECT id FROM categories WHERE name = ?', [$n]);
        $items = [
            ['Кружка «Утренний туман»', 'Посуда', 1450, 12, 'Керамическая кружка 300 мл, глазурь вручную, можно мыть в посудомойке.'],
            ['Набор из четырёх пиал', 'Посуда', 3200, 5, 'Пиалы диаметром 12 см, подходят для супа и десертов.'],
            ['Ваза «Колос»', 'Вазы и кашпо', 2600, 7, 'Высота 24 см, подходит для сухоцветов.'],
            ['Постер «Карта звёздного неба» A3', 'Постеры', 890, 40, 'Печать на плотной бумаге 200 г/м², без рамки.'],
            ['Набор из 30 иконок для сайта', 'Иконки и графика', 490, 999, 'SVG-файлы в одном стиле, можно использовать в коммерческих проектах.'],
            ['Шаблон резюме (Word)', 'Шаблоны', 350, 999, 'Два варианта оформления, инструкция в комплекте.'],
        ];
        foreach ($items as [$t, $c, $price, $stock, $d]) {
            DB::insert('INSERT INTO products (shop_id, category_id, title, slug, description, price, stock) VALUES (?,?,?,?,?,?,?)',
                [$shop, $cat($c), $t, unique_slug('products', $t), $d, $price, $stock]);
        }
        echo "Демо-магазин и товары созданы.\n";
    }
}
echo "Готово.\n";
