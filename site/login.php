<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Вход';
$errors = [];
$identifier = '';
$successMessage = flash('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = post_value('identifier');
    $password = (string)($_POST['password'] ?? '');

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Сессия устарела, обнови страницу';
    }
    if ($identifier === '') {
        $errors[] = 'Введите email';
    }
    if ($password === '') {
        $errors[] = 'Введите пароль';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? OR name = ? LIMIT 1');
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Неверный логин/email или пароль';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            flash('success', 'Вы успешно вошли в аккаунт');
            redirect('index.php');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="auth-card card">
    <h1 class="card-title">Вход</h1>

    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= e($successMessage) ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <?= csrf_input() ?>
        <div class="form-group">
            <label for="identifier">Email или имя</label>
            <input type="text" id="identifier" name="identifier" value="<?= e($identifier) ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn">Войти</button>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
