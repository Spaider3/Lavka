<?php
declare(strict_types=1);

function config(string $key, mixed $default = null): mixed {
    static $cfg = null;
    $cfg ??= require ROOT . '/config/config.php';
    $v = $cfg;
    foreach (explode('.', $key) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) return $default;
        $v = $v[$k];
    }
    return $v;
}
function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = ''): string { return rtrim((string)config('app.base_url', ''), '/') . '/' . ltrim($path, '/'); }
function asset(string $p): string { return url('assets/' . $p); }
function money(float|int|string $v): string { return number_format((float)$v, 2, ',', ' ') . ' ₽'; }
function dt(?string $s): string { return $s ? date('d.m.Y H:i', strtotime($s)) : '—'; }
function redirect(string $to): never { header('Location: ' . url($to)); exit; }
function flash(?string $msg = null, string $type = 'ok'): array {
    if ($msg !== null) { $_SESSION['flash'][] = [$type, $msg]; return []; }
    $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f;
}
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">'; }
function old(string $k, mixed $d = ''): string { return e($_POST[$k] ?? $d); }
function abort(int $code = 404): never {
    http_response_code($code);
    \App\Core\View::render('errors/error', ['code' => $code, 'title' => 'Ошибка ' . $code]);
    exit;
}
function back(string $fallback = '/'): never {
    $u = parse_url($_SERVER['HTTP_REFERER'] ?? '');
    $host = parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
    if ($u && ($u['host'] ?? null) === $host && isset($u['path'])) {
        header('Location: ' . $u['path'] . (isset($u['query']) ? '?' . $u['query'] : '')); exit;
    }
    redirect($fallback);
}
function partial(string $name, array $data = []): void { extract($data, EXTR_SKIP); require ROOT . '/app/Views/partials/' . $name . '.php'; }
function slugify(string $s): string {
    $map = ['а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'e','ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'c','ч'=>'ch','ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya'];
    $s = strtr(mb_strtolower($s), $map);
    $s = trim((string)preg_replace('/[^a-z0-9]+/', '-', $s), '-');
    return $s !== '' ? mb_substr($s, 0, 80) : 'item';
}
function unique_slug(string $table, string $base): string {
    if (!in_array($table, ['shops', 'products', 'categories'], true)) throw new InvalidArgumentException($table);
    $slug = slugify($base); $i = 1;
    while (\App\Core\DB::val("SELECT 1 FROM `$table` WHERE slug=?", [$slug])) $slug = slugify($base) . '-' . (++$i);
    return $slug;
}
function status_label(string $s): string {
    return ['paid' => 'Оплачен', 'shipped' => 'Отправлен', 'completed' => 'Завершён', 'cancelled' => 'Отменён'][$s] ?? $s;
}
function pager(int $page, int $pages): string {
    if ($pages < 2) return '';
    $q = $_GET; $out = '<nav class="pager" aria-label="Страницы">';
    for ($i = 1; $i <= $pages; $i++) {
        $q['page'] = $i;
        $out .= $i === $page ? '<span aria-current="page">' . $i . '</span>' : '<a href="?' . e(http_build_query($q)) . '">' . $i . '</a>';
    }
    return $out . '</nav>';
}
