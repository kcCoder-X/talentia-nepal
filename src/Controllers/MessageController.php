<?php
declare(strict_types=1);

namespace Talentia\Controllers;

use Talentia\Auth;
use Talentia\Csrf;
use Talentia\Models\Message;
use Talentia\Models\User;

final class MessageController
{
    public function inbox(): void
    {
        Auth::requireLogin();
        $threads = Message::inbox((int)Auth::id());
        view('messages/inbox', ['title' => 'Inbox', 'threads' => $threads]);
    }

    public function thread(string $id): void
    {
        Auth::requireLogin();
        $other = User::findById((int)$id);
        if (!$other) { http_response_code(404); view('errors/404', ['title' => 'Not found']); return; }
        Message::markRead((int)$id, (int)Auth::id());
        $messages = Message::thread((int)Auth::id(), (int)$id);
        view('messages/thread', [
            'title' => 'Chat with ' . $other['name'],
            'other' => $other,
            'messages' => $messages,
        ]);
    }

    public function send(string $id): void
    {
        Auth::requireLogin();
        Csrf::verify();
        $body = trim((string)($_POST['body'] ?? ''));
        if ($body !== '' && mb_strlen($body) <= 2000) {
            Message::send((int)Auth::id(), (int)$id, $body);
        }
        if (($_POST['ajax'] ?? '') === '1') {
            header('Content-Type: application/json');
            echo json_encode(['ok' => true]);
            return;
        }
        redirect('/messages/' . (int)$id);
    }

    /** JSON poll endpoint for "real-time" updates. */
    public function poll(string $id): void
    {
        Auth::requireLogin();
        $other = (int)$id;
        $since = isset($_GET['since']) ? (int)$_GET['since'] : 0;
        Message::markRead($other, (int)Auth::id());
        $msgs = Message::thread((int)Auth::id(), $other, $since);
        header('Content-Type: application/json');
        echo json_encode(['messages' => $msgs]);
    }
}
