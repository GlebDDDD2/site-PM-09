<?php
require_once __DIR__ . '/_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    flash('success', 'Не удалось удалить комментарий');
    redirect('admin/comments.php');
}

$commentId = (int)($_POST['id'] ?? 0);
if ($commentId <= 0) {
    flash('success', 'Некорректный ID комментария');
    redirect('admin/comments.php');
}

$deleteStmt = $pdo->prepare('DELETE FROM comments WHERE id = ?');
$deleteStmt->execute([$commentId]);
flash('success', 'Комментарий удалён');
redirect('admin/comments.php');
