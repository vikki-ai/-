<?php
session_start();
require_once '../config/init.php';


$title = 'Регистрация';
$pageCss = '/reg';
include '../partials/header.php';

// Генерация CSRF токена
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Проверка и вывод ошибок
if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
    unset($_SESSION['errors']);
} else {
    $errors = [];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="/css/reg.css">
</head>
<body>

<div class="auth">
    <form action="reg.php" method="post" class="auth__form" id="registerForm">
        <h1 class="auth__title">Регистрация</h1>

        <!-- Вывод ошибок -->
        <?php if (!empty($errors)): ?>
            <div class="auth__errors" id="errors">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- CSRF защита -->
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">

        <div class="auth__field">
            <label>Имя</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="auth__field">
            <label>Фамилия</label>
            <input type="text" id="surname" name="surname" required>
        </div>

        <div class="auth__field">
            <label>Отчество</label>
            <input type="text" id="patronymic" name="patronymic">
        </div>

        <div class="auth__field">
            <label>Логин</label>
            <input type="text" id="login" name="login" required>
        </div>

        <div class="auth__field">
            <label>Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="auth__field">
            <label>Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="auth__field">
            <label>Повторите пароль</label>
            <input type="password" id="password_repeat" name="confirm_password" required>
        </div>

        <div class="auth__checkbox">
            <input type="checkbox" id="rules" name="rules" required>
            <label for="rules">Я согласен с правилами регистрации</label>
        </div>

        <button class="auth__btn" type="submit">Зарегистрироваться</button>
    </form>
</div>

</body>
</html>
