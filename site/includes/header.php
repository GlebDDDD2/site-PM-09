<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>Многопользовательский блог</title>
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= e(url('index.php')) ?>" class="logo">MultiBlog</a>
        <nav class="main-nav" id="mainNav">
            <a href="<?= e(url('index.php')) ?>">Главная</a>
            <?php if (is_logged_in()): ?>
                <?php if (is_admin()): ?>
                    <a href="<?= e(url('admin/index.php')) ?>">Админка</a>
                <?php endif; ?>
                <span class="nav-user">Привет, <?= e($_SESSION['user_name'] ?? 'пользователь') ?></span>
                <a href="<?= e(url('logout.php')) ?>">Выйти</a>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>">Вход</a>
                <a href="<?= e(url('register.php')) ?>">Регистрация</a>
            <?php endif; ?>
        </nav>
        <button class="burger" id="burgerBtn" type="button" aria-label="Открыть меню">☰</button>
    </div>
</header>
<main class="site-main container">
