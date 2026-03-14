<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Неверный метод']);
    exit;
}

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Для лайка нужно войти']);
    exit;
}

$csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
if (!verify_csrf($csrfHeader)) {
    http_response_code(419);
    echo json_encode(['success' => false, 'message' => 'Сессия устарела, обнови страницу']);
    exit;
}

$type = $_POST['type'] ?? '';
$id = (int)($_POST['id'] ?? 0);

$allowedTables = [
    'post' => 'posts',
    'comment' => 'comments',
];

if (!isset($allowedTables[$type]) || $id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Неверные данные']);
    exit;
}

$table = $allowedTables[$type];
$selectStmt = $pdo->prepare("SELECT id, likes_count FROM {$table} WHERE id = ? LIMIT 1");
$selectStmt->execute([$id]);
$row = $selectStmt->fetch();

if (!$row) {
    echo json_encode(['success' => false, 'message' => 'Объект не найден']);
    exit;
}

$sessionKey = $type . '_likes';
if (!isset($_SESSION[$sessionKey]) || !is_array($_SESSION[$sessionKey])) {
    $_SESSION[$sessionKey] = [];
}

$liked = in_array($id, $_SESSION[$sessionKey], true);
$newLikes = (int)$row['likes_count'];

if ($liked) {
    $_SESSION[$sessionKey] = array_values(array_diff($_SESSION[$sessionKey], [$id]));
    $newLikes = max(0, $newLikes - 1);
    $liked = false;
} else {
    $_SESSION[$sessionKey][] = $id;
    $_SESSION[$sessionKey] = array_values(array_unique($_SESSION[$sessionKey]));
    $newLikes++;
    $liked = true;
}

$updateStmt = $pdo->prepare("UPDATE {$table} SET likes_count = ? WHERE id = ?");
$updateStmt->execute([$newLikes, $id]);

echo json_encode([
    'success' => true,
    'likes' => $newLikes,
    'liked' => $liked,
], JSON_UNESCAPED_UNICODE);
