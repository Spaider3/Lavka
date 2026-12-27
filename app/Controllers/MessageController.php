<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, DB, View};

final class MessageController {
    function index(array $p): void {
        $dialogs = DB::all('SELECT u.id, u.username, m.body, m.created_at,
                              (SELECT COUNT(*) FROM messages WHERE sender_id = u.id AND recipient_id = :me AND read_at IS NULL) AS unread
                            FROM users u JOIN messages m ON m.id = (SELECT MAX(id) FROM messages
                              WHERE (sender_id = :me AND recipient_id = u.id) OR (sender_id = u.id AND recipient_id = :me))
                            ORDER BY m.id DESC', ['me' => Auth::id()]);
        View::render('messages/index', compact('dialogs') + ['title' => 'Сообщения', 'tab' => 'messages']);
    }

    private static function peer(string $username): array {
        $u = DB::one('SELECT id, username FROM users WHERE username = ?', [$username]) ?: abort(404);
        if ((int)$u['id'] === Auth::id()) { flash('Нельзя написать самому себе.', 'err'); redirect('/messages'); }
        return $u;
    }

    function thread(array $p): void {
        $peer = self::peer($p['username']); $me = Auth::id();
        DB::run('UPDATE messages SET read_at = NOW() WHERE sender_id = ? AND recipient_id = ? AND read_at IS NULL', [$peer['id'], $me]);
        $list = DB::all('SELECT * FROM messages WHERE (sender_id = :a AND recipient_id = :b) OR (sender_id = :b AND recipient_id = :a) ORDER BY id DESC LIMIT 100', ['a' => $me, 'b' => $peer['id']]);
        View::render('messages/thread', ['peer' => $peer, 'list' => array_reverse($list), 'title' => 'Диалог с ' . $peer['username'], 'tab' => 'messages']);
    }

    function send(array $p): void {
        $peer = self::peer($p['username']); $body = trim((string)($_POST['body'] ?? ''));
        if ($body === '' || mb_strlen($body) > 3000) flash('Сообщение должно содержать от 1 до 3000 символов.', 'err');
        else DB::run('INSERT INTO messages (sender_id, recipient_id, body) VALUES (?,?,?)', [Auth::id(), $peer['id'], $body]);
        redirect('/messages/' . $peer['username']);
    }
}
