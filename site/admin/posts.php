<?php
require_once __DIR__ . '/_auth.php';

$pageTitle = 'Управление постами';
$postsStmt = $pdo->query(
    'SELECT p.id, p.title, p.created_at, p.image_path, u.name AS author_name,
            (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comments_count
     FROM posts p
     JOIN users u ON u.id = p.user_id
     ORDER BY p.created_at DESC'
);
$posts = $postsStmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="section-head">
    <div>
        <h1 class="page-title">Управление постами</h1>
        <p class="page-subtitle">Добавление, редактирование и удаление публикаций.</p>
    </div>
    <a class="btn" href="<?= e(url('admin/post_form.php')) ?>">Добавить пост</a>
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
                    <th>Заголовок</th>
                    <th>Автор</th>
                    <th>Дата</th>
                    <th>Комментарии</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$posts): ?>
                    <tr><td colspan="6">Постов пока нет.</td></tr>
                <?php endif; ?>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?= (int)$post['id'] ?></td>
                        <td>
                            <strong><?= e($post['title']) ?></strong>
                            <?php if (!empty($post['image_path'])): ?>
                                <div class="table-note">С картинкой</div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($post['author_name']) ?></td>
                        <td><?= e(format_datetime($post['created_at'])) ?></td>
                        <td><?= (int)$post['comments_count'] ?></td>
                        <td>
                            <div class="table-actions">
                                <a class="btn btn-outline btn-small" href="<?= e(url('admin/post_form.php?id=' . (int)$post['id'])) ?>">Редактировать</a>
                                <form method="post" action="<?= e(url('admin/delete_post.php')) ?>" onsubmit="return confirm('Удалить пост?');">
                                    <?= csrf_input() ?>
                                    <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-small">Удалить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
