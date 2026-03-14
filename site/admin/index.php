<?php
require_once __DIR__ . '/_auth.php';

$pageTitle = 'Админ-панель';

$stats = [
    'posts' => (int)$pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn(),
    'comments' => (int)$pdo->query('SELECT COUNT(*) FROM comments')->fetchColumn(),
    'users' => (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
];

include __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Админ-панель</h1>
<p class="page-subtitle">Управление постами и модерация комментариев.</p>

<div class="stats-grid">
    <div class="stat-card"><strong><?= $stats['posts'] ?></strong><span>Постов</span></div>
    <div class="stat-card"><strong><?= $stats['comments'] ?></strong><span>Комментариев</span></div>
    <div class="stat-card"><strong><?= $stats['users'] ?></strong><span>Пользователей</span></div>
</div>

<div class="card mt-3">
    <div class="admin-links">
        <a class="btn" href="<?= e(url('admin/post_form.php')) ?>">Добавить пост</a>
        <a class="btn btn-outline" href="<?= e(url('admin/posts.php')) ?>">Все посты</a>
        <a class="btn btn-outline" href="<?= e(url('admin/comments.php')) ?>">Комментарии</a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
