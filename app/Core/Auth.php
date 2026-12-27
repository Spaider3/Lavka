<?php
declare(strict_types=1);
namespace App\Core;

/** Серверные сессии: каждая запись user_sessions — одно устройство, которое можно завершить. */
final class Auth {
    private static ?array $user = null;
    private static bool $loaded = false;
    private static ?array $shop = null;

    static function user(): ?array {
        if (self::$loaded) return self::$user;
        self::$loaded = true;
        $uid = $_SESSION['uid'] ?? null; $tok = $_SESSION['tok'] ?? null;
        if ($uid && $tok) {
            $row = DB::one('SELECT u.*, s.id AS sid, s.last_seen_at FROM user_sessions s JOIN users u ON u.id = s.user_id
                            WHERE s.token_hash = ? AND s.user_id = ? AND s.revoked_at IS NULL', [hash('sha256', $tok), $uid]);
            if ($row) {
                if (strtotime($row['last_seen_at']) < time() - 60) DB::run('UPDATE user_sessions SET last_seen_at = NOW() WHERE id = ?', [$row['sid']]);
                self::$user = $row;
            } else { unset($_SESSION['uid'], $_SESSION['tok']); }
        }
        return self::$user;
    }
    static function check(): bool { return self::user() !== null; }
    static function id(): int { return (int)(self::user()['id'] ?? 0); }
    static function is(string $role): bool { return (self::user()['role'] ?? '') === $role; }
    static function shop(): ?array {
        if (self::$shop === null && self::check()) self::$shop = DB::one('SELECT * FROM shops WHERE owner_id = ?', [self::id()]) ?: [];
        return self::$shop ?: null;
    }
    static function login(int $uid): void {
        session_regenerate_id(true);
        $tok = bin2hex(random_bytes(32));
        DB::run('INSERT INTO user_sessions (user_id, token_hash, ip, user_agent) VALUES (?,?,?,?)',
            [$uid, hash('sha256', $tok), $_SERVER['REMOTE_ADDR'] ?? '', mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)]);
        $_SESSION['uid'] = $uid; $_SESSION['tok'] = $tok;
        self::$loaded = false; self::$user = null; self::$shop = null;
    }
    static function logout(): void {
        if ($u = self::user()) DB::run('UPDATE user_sessions SET revoked_at = NOW() WHERE id = ?', [$u['sid']]);
        $_SESSION = []; session_regenerate_id(true);
        self::$loaded = true; self::$user = null; self::$shop = null;
    }
}
