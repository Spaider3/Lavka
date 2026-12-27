<?php
// Локальные настройки переопределяйте в config/config.local.php — он подхватится автоматически.
$cfg = [
    'db' => [
        'host' => 'MySQL-8.4', 'port' => 3306, 'name' => 'lavka',
        'user' => 'root', 'pass' => '', 'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'       => 'Лавка',
        'base_url'   => '',        // '' если сайт в корне домена
        'debug'      => false,
        'per_page'   => 12,
        'commission' => 0.05,      // комиссия площадки с выплаты продавцу
        'demo_topup' => true,      // демо-пополнение баланса; в проде отключите и подключите платёжного провайдера
        'upload_dir' => dirname(__DIR__) . '/public/uploads',
        'max_upload' => 2 * 1024 * 1024,
    ],
];
// Защита от рекурсии: если config.local.php — полная копия этого файла, он не подключит сам себя.
if (!defined('LAVKA_LOCAL_CONFIG') && is_file(__DIR__ . '/config.local.php')) {
    define('LAVKA_LOCAL_CONFIG', true);
    $cfg = array_replace_recursive($cfg, require __DIR__ . '/config.local.php');
}
return $cfg;
