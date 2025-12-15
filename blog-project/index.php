<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/functions.php';
$posts = getPosts();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Мой блог</title>
</head>
<body>
<header class="header">
<div class="container">
<h1>Мой интернет-блог</h1>
<nav class="nav">
<a href="login.php">Войти</a>
<a href="register.php">Регистрация</a>
<a href="create.php">Создать пост</a>
<a href="logout.php">Выход</a>
</nav>
</div>
</header>
<main class="container">
    <?php if (empty($posts)) { ?>
    <div class="empty-state">
        <p>Пока здесь нет ни одной записи.</p>
    </div>
    <?php } else { ?>
    <div class="posts-list">
    <?php foreach ($posts as $post) { ?>
    <article class="post-card">
    <h2>
    <a href="post.php?id=<?= $post['id'] ?>">
    <?= $post['title'] ?>
    </a>
    </h2>
    <div class="post-meta">
    Автор ID: <?= $post['author_id'] ?? 'Неизвестен' ?> |
    <?= $post['created_at'] ?? date('Y-md') ?>
    </div>
    <p class="post-preview">
    <?php 
    if (!empty($content)) {
    echo substr($post['content'], 0, 150) . "...";
    } else {
        echo 'Нет содержимого...';
    }?>
    </p>
    </article>
    <?php } ?>
    </div>
    <?php } ?>
</main>
<footer class="footer">
<div class="container">
<p>Мой блог © 2025 - Практический проект на PHP</p>
</div>
</footer>
</body>
</html>