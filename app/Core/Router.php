<?php
declare(strict_types=1);
namespace App\Core;

final class Router {
    private array $routes = [];

    function get(string $p, array $h, array $mw = []): void { $this->add('GET', $p, $h, $mw); }
    function post(string $p, array $h, array $mw = []): void { $this->add('POST', $p, $h, $mw); }
    private function add(string $m, string $p, array $h, array $mw): void {
        $re = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $p) . '$#u';
        $this->routes[] = [$m, $re, $h, $mw];
    }

    function dispatch(string $method, string $path): void {
        $path = '/' . trim(rawurldecode($path), '/');
        foreach ($this->routes as [$m, $re, $h, $mw]) {
            if ($m !== $method || !preg_match($re, $path, $mt)) continue;
            $params = array_filter($mt, 'is_string', ARRAY_FILTER_USE_KEY);
            if ($method === 'POST' && !hash_equals(csrf_token(), (string)($_POST['_csrf'] ?? ''))) abort(419);
            foreach ($mw as $rule) $this->guard($rule);
            [$class, $fn] = $h;
            (new $class())->$fn($params);
            return;
        }
        abort(404);
    }

    private function guard(string $rule): void {
        if (!Auth::check()) {
            flash('Войдите, чтобы продолжить.', 'err');
            redirect('/login?next=' . urlencode($_SERVER['REQUEST_URI'] ?? '/'));
        }
        if ($rule === 'admin' && !Auth::is('admin')) abort(403);
        if ($rule === 'seller' && !Auth::shop()) { flash('Сначала создайте магазин.', 'err'); redirect('/seller'); }
    }
}
