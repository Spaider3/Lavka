<?php
declare(strict_types=1);
define('ROOT', dirname(__DIR__));

spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $file = ROOT . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($file)) require $file;
    }
});
require __DIR__ . '/helpers.php';

date_default_timezone_set('Europe/Moscow');
error_reporting(E_ALL);
ini_set('display_errors', config('app.debug') ? '1' : '0');

set_exception_handler(function (Throwable $e): void {
    error_log((string)$e);
    if (PHP_SAPI === 'cli') { fwrite(STDERR, $e->getMessage() . PHP_EOL); exit(1); }
    http_response_code(500);
    echo config('app.debug') ? '<pre>' . e((string)$e) . '</pre>' : 'Внутренняя ошибка. Попробуйте позже.';
});

if (PHP_SAPI !== 'cli') {
    session_name('lavka_sid');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_start();
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
}
