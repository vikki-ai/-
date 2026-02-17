<?php
session_start();
require '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: autorisation.php");
    exit();
}

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

// Проверка на пустые поля
if (empty($login) || empty($password)) {
    header('Location: autorisation.php?error=empty');
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT id, login, password FROM users WHERE login = :login LIMIT 1");
    $stmt->execute(['login' => $login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];

        // 🔥 Главный редирект
        header('Location: index.php');
        exit();

    } else {
        header('Location: autorisation.php?error=invalid');
        exit();
    }

} catch (PDOException $e) {
    die("Ошибка БД: " . $e->getMessage());
}
