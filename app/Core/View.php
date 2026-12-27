<?php
declare(strict_types=1);
namespace App\Core;

final class View {
    static function render(string $view, array $data = [], string $layout = 'layout'): void {
        extract($data, EXTR_SKIP);
        ob_start();
        require ROOT . '/app/Views/' . $view . '.php';
        $content = ob_get_clean();
        require ROOT . '/app/Views/' . $layout . '.php';
    }
}
