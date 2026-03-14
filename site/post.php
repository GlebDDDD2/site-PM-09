<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$postId = (int)($_GET['id'] ?? 0);
if ($postId <= 0) {
    redirect('index.php');
}

$postStmt = $pdo->prepare(
    'SELECT p.id, p.title, p.content, p.image_path, p.likes_count, p.created_at, u.name AS author_name
     FROM posts p
     JOIN users u ON u.id = p.user_id
     WHERE p.id = ?
     LIMIT 1'
);
$postStmt->execute([$postId]);
$post = $postStmt->fetch();

if (!$post) {
    flash('success', 'Пост не найден');
    redirect('index.php');
}

$pageTitle = $post['title'];

$commentsStmt = $pdo->prepare(
    'SELECT c.id, c.content, c.likes_count, c.created_at, u.name AS user_name
     FROM comments c
     JOIN users u ON u.id = c.user_id
     WHERE c.post_id = ?
     ORDER BY c.created_at DESC'
);
$commentsStmt->execute([$postId]);
$comments = $commentsStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<article class="card post-single">
    <h1 class="card-title"><?= e($post['title']) ?></h1>
    <div class="card-meta">Автор: <?= e($post['author_name']) ?> · <?= e(format_datetime($post['created_at'])) ?></div>

    <?php if (!empty($post['image_path'])): ?>
        <div class="card-image mt-2">
            <img src="<?= e(url($post['image_path'])) ?>" alt="Изображение к посту">
        </div>
    <?php endif; ?>

    <div class="post-content mt-2"><?= nl2br(e($post['content'])) ?></div>

    <button
        type="button"
        class="like-btn mt-3 <?= is_liked('post', (int)$post['id']) ? 'liked' : '' ?>"
        data-type="post"
        data-id="<?= (int)$post['id'] ?>"
    >
        ❤ <span class="like-count"><?= (int)$post['likes_count'] ?></span>
    </button>
</article>

<section class="comments-section">
    <div class="section-head">
        <h2 class="card-title">Комментарии</h2>
        <span class="comments-counter">Всего: <span id="commentsCount"><?= count($comments) ?></span></span>
    </div>

    <div id="commentMessage" class="alert hidden"></div>

    <div id="commentsList" class="comments-list mt-2">
        <?php if (!$comments): ?>
            <div id="emptyComments" class="comment-empty">Комментариев пока нет. Будь первым.</div>
        <?php endif; ?>

        <?php foreach ($comments as $comment): ?>
            <div class="comment" data-comment-id="<?= (int)$comment['id'] ?>">
                <div class="comment-meta"><?= e($comment['user_name']) ?> · <?= e(format_datetime($comment['created_at'])) ?></div>
                <div class="comment-text"><?= nl2br(e($comment['content'])) ?></div>
                <button
                    type="button"
                    class="like-btn mt-1 <?= is_liked('comment', (int)$comment['id']) ? 'liked' : '' ?>"
                    data-type="comment"
                    data-id="<?= (int)$comment['id'] ?>"
                >
                    ❤ <span class="like-count"><?= (int)$comment['likes_count'] ?></span>
                </button>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (is_logged_in()): ?>
        <div class="card mt-3">
            <h3 class="card-title">Оставить комментарий</h3>
            <form id="commentForm" action="<?= e(url('add_comment.php')) ?>" method="post">
                <?= csrf_input() ?>
                <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
                <div class="form-group">
                    <label for="content">Текст комментария</label>
                    <textarea id="content" name="content" maxlength="1000" required placeholder="Напишите комментарий..."></textarea>
                </div>
                <button type="submit" class="btn">Отправить</button>
            </form>
        </div>
    <?php else: ?>
        <div class="card mt-3">
            <p>Чтобы оставить комментарий, <a href="<?= e(url('login.php')) ?>">войдите</a> в систему.</p>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
