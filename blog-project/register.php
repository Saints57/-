<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/User.php';
$error = '';
if(isset($_SESSION['user_id'])){
    header('Location: index.php');
    exit();
}
$users = loadData('users.json');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    if (empty($username) || empty($email) || empty($password) || empty($password_confirm)) {
        $error = 'Заполните все обязательные поля';
    } elseif (strlen($username) < 3) {
        $error = 'Имя пользователя должно содержать минимум 3 символа';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать минимум 6 символов';
    } elseif ($password !== $password_confirm) {
        $error = 'Пароли не совпадают';
    } else {
        $userExists = false;
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                $error = 'Пользователь с таким именем уже существует';
                $userExists = true;
                break;
            }
        }
        if (!$error && !$userExists) {
            $user = new User($username, $email, $password);
            $usersData[] = $user->toArray();
            if (saveData('users.json', $users)) {
                $_SESSION['user_id'] = $newUser->getId();
                $_SESSION['username'] = $newUser->getUsername();
                header('Location: index.php');
                exit();
            } else {
                $error = 'Ошибка при сохранении данных';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="stylesheet" href="style.css">
<title>Регистрация</title>
</head>
<body>
<header class="header">
<div class="container">
<h1>Регистрация</h1>
<nav class="nav">
<a href="index.php">Главная</a>
<a href="login.php">Войти</a>
</nav>
</div>
</header>
<h2>Создание нового аккаунта</h2>
<form action method = "POST">
    <div class="form-group">
        <label for="username">Имя пользователя:</label>
        <input type = "text" name = "username" required minlength = "3"></input><small>Минимум 3 символа</small><br>
        <label for="email">Email:</label>
        <input type = "text" name = "email" required></input><br>
        <label for="password">Пароль:</label>
        <input type = "text" name = "password" required minlength = "6"></input><small>Минимум 6 символов</small><br>
        <label for="password_confirm">Подтверждение пароля:</label>
        <input type = "text" name = "password_confirm" required></input><br>
        <input type = "submit" value = "Зарегистрироваться"></input><br>
    </div>
</form>
Уже есть аккаунт? <a href="login.php">Войдите</a>
<main class="container">
</main>
<footer class="footer">
<div class="container">
<p>Мой блог © 2025 - Практический проект на PHP</p>
</div>
</footer>
</body>
</html>
