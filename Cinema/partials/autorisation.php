<?php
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
    <form class="auth__form" id="loginForm" action="aut.php" method="POST">
        <h1 class="auth__title">Вход в систему</h1>

        <div class="auth__errors" id="errors">
            <?php
            if (isset($_GET['error'])) {
                if ($_GET['error'] == 'password') {
                    echo '<p style="color:red;">Неверный пароль</p>';
                } elseif ($_GET['error'] == 'user') {
                    echo '<p style="color:red;">Пользователь не найден</p>';
                } elseif ($_GET['error'] == 'db') {
                    echo '<p style="color:red;">Ошибка базы данных</p>';
                }
            }
            ?>
        </div>

        <div class="auth__field">
            <label for="login">Логин</label>
            <input type="text" id="login" name="username" required>
        </div>

        <div class="auth__field">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button class="auth__btn" type="submit">Войти</button>
        <a href="registration.php" class="auth__link">Нет аккаунта?</a>
    </form>
</div>

</body>
</html>
