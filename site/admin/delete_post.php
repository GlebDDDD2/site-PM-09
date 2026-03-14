<?php
require_once __DIR__ . '/_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    flash('success', 'Не удалось удалить пост');
    redirect('admin/posts.php');
}

$postId = (int)($_POST['id'] ?? 0);
if ($postId <= 0) {
    flash('success', 'Некорректный ID поста');
    redirect('admin/posts.php');
}

$stmt = $pdo->prepare('SELECT image_path FROM posts WHERE id = ? LIMIT 1');
$stmt->execute([$postId]);
$post = $stmt->fetch();

if ($post) {
    delete_uploaded_file($post['image_path']);
    $deleteStmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
    $deleteStmt->execute([$postId]);
    flash('success', 'Пост и его комментарии удалены');
} else {
    flash('success', 'Пост не найден');
}

redirect('admin/posts.php');
