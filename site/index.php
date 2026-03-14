<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Главная';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;
$offset = ($page - 1) * $perPage;

$totalStmt = $pdo->query('SELECT COUNT(*) AS cnt FROM posts');
$totalPosts = (int)$totalStmt->fetch()['cnt'];
$totalPages = max(1, (int)ceil($totalPosts / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$stmt = $pdo->prepare(
    'SELECT p.id, p.title, p.content, p.image_path, p.likes_count, p.created_at, u.name AS author_name
     FROM posts p
     JOIN users u ON u.id = p.user_id
     ORDER BY p.created_at DESC
     LIMIT :limit OFFSET :offset'
);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Лента постов</h1>
<p class="page-subtitle">Новые публикации пользователей блога.</p>

<?php $successMessage = flash('success'); ?>
<?php if ($successMessage): ?>
    <div class="alert alert-success"><?= e($successMessage) ?></div>
<?php endif; ?>

<?php if (!$posts): ?>
    <div class="card">
        <p>Постов пока нет. Добавь первую запись через админ-панель.</p>
    </div>
<?php endif; ?>

<?php foreach ($posts as $post): ?>
    <article class="card post-card">
        <h2 class="card-title">
            <a href="<?= e(url('post.php?id=' . (int)$post['id'])) ?>"><?= e($post['title']) ?></a>
        </h2>
        <div class="card-meta">
            Автор: <?= e($post['author_name']) ?> · <?= e(format_datetime($post['created_at'])) ?>
        </div>

        <?php if (!empty($post['image_path'])): ?>
            <div class="card-image">
                <img src="<?= e(url($post['image_path'])) ?>" alt="Изображение к посту">
            </div>
        <?php endif; ?>

        <p><?= e(excerpt($post['content'], 200)) ?></p>

        <div class="post-actions mt-2">
            <a class="btn btn-outline" href="<?= e(url('post.php?id=' . (int)$post['id'])) ?>">Читать полностью</a>
            <button
                type="button"
                class="like-btn <?= is_liked('post', (int)$post['id']) ? 'liked' : '' ?>"
                data-type="post"
                data-id="<?= (int)$post['id'] ?>"
            >
                ❤ <span class="like-count"><?= (int)$post['likes_count'] ?></span>
            </button>
        </div>
    </article>
<?php endforeach; ?>

<?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Навигация по страницам">
        <?php if ($page > 1): ?>
            <a href="<?= e(url('index.php?page=' . ($page - 1))) ?>">« Предыдущая</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i === $page): ?>
                <span class="active"><?= $i ?></span>
            <?php else: ?>
                <a href="<?= e(url('index.php?page=' . $i)) ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a href="<?= e(url('index.php?page=' . ($page + 1))) ?>">Следующая »</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
