<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/bootstrap.php';
$error = '';
if(isset($_SESSION['user_id'])){
    header('Location: index.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $usersData = loadData('users.json');
    $foundUser = null;

    foreach ($usersData as $user) {
        if ($user['username'] === $username) {
            $foundUser = $user;
            break;
        }
    }
    if ($foundUser && password_verify($password, $foundUser['password_hash'])) {
        $_SESSION['user_id'] = $foundUser['id'];
        $_SESSION['username'] = $foundUser['username'];
        header('Location: index.php');
        exit();
    } else {
        $error = 'Неверное имя пользователя или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="stylesheet" href="style.css">
<title>Вход</title>
</head>
<body>
<header class="header">
<div class="container">
<h1>Вход в аккаунт</h1>
<nav class="nav">
<a href="index.php">Главная</a>
<a href="register.php">Регистрация</a>
<a href="create.php">Создать пост</a>
</nav>
</div>
</header>
<div class = "form-group">
<main class="container">
    <form action method = "POST">
        <label for username>Имя пользователя:</label>
        <input type = "text" name = "username" required></input><br>
        <label for password>Пароль:</label>
        <input type = "password" name = "password" reaquired></input><br>
        <input type = "submit" value = "Войти"></input>
    </form>
</main>
</div>
<footer class="footer">
    <p>Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
<div class="container">
<p>Мой блог © 2025 - Практический проект на PHP</p>
</div>
</footer>
</body>
</html>