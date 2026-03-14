<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса']);
    exit;
}

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Чтобы оставить комментарий, войдите']);
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(419);
    echo json_encode(['success' => false, 'message' => 'Сессия устарела, обнови страницу']);
    exit;
}

$postId = (int)($_POST['post_id'] ?? 0);
$content = trim((string)($_POST['content'] ?? ''));

if ($postId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Некорректный пост']);
    exit;
}

if ($content === '' || mb_strlen($content) < 2) {
    echo json_encode(['success' => false, 'message' => 'Комментарий должен быть не короче 2 символов']);
    exit;
}

if (mb_strlen($content) > 1000) {
    echo json_encode(['success' => false, 'message' => 'Комментарий слишком длинный']);
    exit;
}

$existsStmt = $pdo->prepare('SELECT id FROM posts WHERE id = ? LIMIT 1');
$existsStmt->execute([$postId]);
if (!$existsStmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Пост не найден']);
    exit;
}

$insertStmt = $pdo->prepare('INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)');
$insertStmt->execute([$postId, current_user_id(), $content]);
$commentId = (int)$pdo->lastInsertId();

$commentStmt = $pdo->prepare(
    'SELECT c.id, c.content, c.created_at, c.likes_count, u.name AS user_name
     FROM comments c
     JOIN users u ON u.id = c.user_id
     WHERE c.id = ?
     LIMIT 1'
);
$commentStmt->execute([$commentId]);
$comment = $commentStmt->fetch();

$response = [
    'success' => true,
    'message' => 'Комментарий добавлен',
    'comment' => [
        'id' => (int)$comment['id'],
        'user_name' => e($comment['user_name']),
        'content_html' => nl2br(e($comment['content'])),
        'created_at' => format_datetime($comment['created_at']),
        'likes_count' => (int)$comment['likes_count'],
        'liked' => false,
    ],
];

echo json_encode($response, JSON_UNESCAPED_UNICODE);
