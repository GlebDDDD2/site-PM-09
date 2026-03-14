<?php
require_once __DIR__ . '/_auth.php';

$postId = (int)($_GET['id'] ?? 0);
$isEdit = $postId > 0;
$pageTitle = $isEdit ? 'Редактирование поста' : 'Добавление поста';
$errors = [];

$formData = [
    'title' => '',
    'content' => '',
    'image_path' => null,
];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT id, title, content, image_path FROM posts WHERE id = ? LIMIT 1');
    $stmt->execute([$postId]);
    $post = $stmt->fetch();

    if (!$post) {
        flash('success', 'Пост не найден');
        redirect('admin/posts.php');
    }

    $formData = $post;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['title'] = post_value('title');
    $formData['content'] = post_value('content');
    $removeImage = isset($_POST['remove_image']) && $_POST['remove_image'] === '1';

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Сессия устарела, обнови страницу';
    }
    if ($formData['title'] === '' || mb_strlen($formData['title']) < 3) {
        $errors[] = 'Заголовок должен быть не короче 3 символов';
    }
    if ($formData['content'] === '' || mb_strlen($formData['content']) < 20) {
        $errors[] = 'Текст поста должен быть не короче 20 символов';
    }

    $uploadResult = handle_image_upload($_FILES['image'] ?? []);
    if ($uploadResult['error']) {
        $errors[] = $uploadResult['error'];
    }

    if (!$errors) {
        $newImagePath = $formData['image_path'];

        if ($removeImage && $newImagePath) {
            delete_uploaded_file($newImagePath);
            $newImagePath = null;
        }

        if ($uploadResult['path']) {
            if ($newImagePath) {
                delete_uploaded_file($newImagePath);
            }
            $newImagePath = $uploadResult['path'];
        }

        if ($isEdit) {
            $updateStmt = $pdo->prepare(
                'UPDATE posts SET title = ?, content = ?, image_path = ?, updated_at = NOW() WHERE id = ?'
            );
            $updateStmt->execute([
                $formData['title'],
                $formData['content'],
                $newImagePath,
                $postId,
            ]);
            flash('success', 'Пост обновлён');
        } else {
            $insertStmt = $pdo->prepare('INSERT INTO posts (user_id, title, content, image_path) VALUES (?, ?, ?, ?)');
            $insertStmt->execute([
                current_user_id(),
                $formData['title'],
                $formData['content'],
                $newImagePath,
            ]);
            flash('success', 'Пост добавлен');
        }

        redirect('admin/posts.php');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="section-head">
    <div>
        <h1 class="page-title"><?= e($pageTitle) ?></h1>
        <p class="page-subtitle">Заполни форму и сохрани публикацию.</p>
    </div>
    <a class="btn btn-outline" href="<?= e(url('admin/posts.php')) ?>">Назад</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $error): ?>
            <div><?= e($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card">
    <form method="post" action="" enctype="multipart/form-data">
        <?= csrf_input() ?>
        <div class="form-group">
            <label for="title">Заголовок</label>
            <input type="text" id="title" name="title" value="<?= e($formData['title']) ?>" maxlength="255" required>
        </div>
        <div class="form-group">
            <label for="content">Текст</label>
            <textarea id="content" name="content" required><?= e($formData['content']) ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Картинка</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
            <div class="help-text">Максимум 2 МБ. Форматы: JPG, PNG, GIF, WEBP.</div>
        </div>

        <?php if (!empty($formData['image_path'])): ?>
            <div class="admin-image-preview">
                <img src="<?= e(url($formData['image_path'])) ?>" alt="Текущее изображение">
            </div>
            <label class="checkbox mt-2">
                <input type="checkbox" name="remove_image" value="1">
                Удалить текущее изображение
            </label>
        <?php endif; ?>

        <div class="form-actions mt-3">
            <button type="submit" class="btn"><?= $isEdit ? 'Сохранить изменения' : 'Добавить пост' ?></button>
            <a class="btn btn-outline" href="<?= e(url('admin/posts.php')) ?>">Отмена</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
