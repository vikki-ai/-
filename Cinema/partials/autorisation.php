<?php
session_start();
require_once '../config/init.php';

$title = 'Вход';
$pageCss = '/auth';
include '../partials/header.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link rel="stylesheet" href="/css/reg.css">
</head>
<body>

<div class="auth">
    <!-- 🔥 ВАЖНО: абсолютный путь -->
    <form class="auth__form" id="loginForm" action="aut.php" method="POST" autocomplete="off">
        <h1 class="auth__title">Вход в систему</h1>

        <div class="auth__errors">
            <?php
            if (isset($_GET['error'])) {
                $error = htmlspecialchars($_GET['error']);

                switch ($error) {
                    case 'invalid':
                        echo '<p style="color:red;">Неверный логин или пароль</p>';
                        break;
                    case 'empty':
                        echo '<p style="color:red;">Заполните все поля</p>';
                        break;
                    case 'server':
                        echo '<p style="color:red;">Ошибка сервера. Попробуйте позже</p>';
                        break;
                }
            }
            ?>
        </div>

        <div class="auth__field">
            <label for="login">Логин</label>
            <input type="text" id="login" name="login" required>
        </div>

        <div class="auth__field">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button class="auth__btn" type="submit">Войти</button>

        <!-- 🔥 тоже абсолютный путь -->
        <a href="registration.php" class="auth__link">Нет аккаунта?</a>
    </form>
</div>

</body>
</html>

