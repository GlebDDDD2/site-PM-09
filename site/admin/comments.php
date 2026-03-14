<?php
require_once __DIR__ . '/_auth.php';

$pageTitle = 'Комментарии';
$commentsStmt = $pdo->query(
    'SELECT c.id, c.content, c.created_at, u.name AS user_name, p.title AS post_title, p.id AS post_id
     FROM comments c
     JOIN users u ON u.id = c.user_id
     JOIN posts p ON p.id = c.post_id
     ORDER BY c.created_at DESC
     LIMIT 100'
);
$comments = $commentsStmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="section-head">
    <div>
        <h1 class="page-title">Последние комментарии</h1>
        <p class="page-subtitle">Здесь можно удалять спам и нежелательные записи.</p>
    </div>
    <a class="btn btn-outline" href="<?= e(url('admin/index.php')) ?>">Назад</a>
</div>

<?php if ($msg = flash('success')): ?>
    <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>

<div class="card table-card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Пост</th>
                    <th>Комментарий</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$comments): ?>
                    <tr><td colspan="6">Комментариев пока нет.</td></tr>
                <?php endif; ?>
                <?php foreach ($comments as $comment): ?>
                    <tr>
                        <td><?= (int)$comment['id'] ?></td>
                        <td><?= e($comment['user_name']) ?></td>
                        <td>
                            <a href="<?= e(url('post.php?id=' . (int)$comment['post_id'])) ?>" target="_blank" rel="noopener noreferrer">
                                <?= e($comment['post_title']) ?>
                            </a>
                        </td>
                        <td><?= e(excerpt($comment['content'], 100)) ?></td>
                        <td><?= e(format_datetime($comment['created_at'])) ?></td>
                        <td>
                            <form method="post" action="<?= e(url('admin/delete_comment.php')) ?>" onsubmit="return confirm('Удалить комментарий?');">
                                <?= csrf_input() ?>
                                <input type="hidden" name="id" value="<?= (int)$comment['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-small">Удалить</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
