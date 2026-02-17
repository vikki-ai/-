<?php
session_start();
require '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: registration.php");
    exit();
}

// Получение данных
$login = trim($_POST['login'] ?? '');
$name = trim($_POST['name'] ?? '');
$surname = trim($_POST['surname'] ?? '');
$patronymic = trim($_POST['patronymic'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$rules = isset($_POST['rules']);

// Валидация
$errors = [];

if (empty($login)) $errors[] = "Логин не может быть пустым";
if (empty($name)) $errors[] = "Имя не может быть пустым";
if (empty($surname)) $errors[] = "Фамилия не может быть пустой";
if (empty($email)) $errors[] = "Email не может быть пустым";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Неверный формат email";
if (empty($password)) $errors[] = "Пароль не может быть пустым";
if ($password !== $confirm_password) $errors[] = "Пароли не совпадают";
if (strlen($password) < 6) $errors[] = "Пароль минимум 6 символов";
if (!$rules) $errors[] = "Необходимо согласиться с правилами";

// Проверка существования пользователя
if (empty($errors)) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE login = :login OR email = :email LIMIT 1");
    $stmt->execute([
        'login' => $login,
        'email' => $email
    ]);

    if ($stmt->fetch()) {
        $errors[] = "Пользователь с таким логином или email уже существует";
    }
}

// Если есть ошибки
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: registration.php");
    exit();
}

// Хеширование пароля
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Вставка пользователя
$stmt = $pdo->prepare("
    INSERT INTO users (login, name, surname, patronymic, email, password)
    VALUES (:login, :name, :surname, :patronymic, :email, :password)
");

$success = $stmt->execute([
    'login' => $login,
    'name' => $name,
    'surname' => $surname,
    'patronymic' => $patronymic,
    'email' => $email,
    'password' => $hashed_password
]);

if ($success) {

    $_SESSION['user_id'] = $pdo->lastInsertId();
    $_SESSION['login'] = $login;

    header("Location: index.php");
    exit();

} else {
    echo "Ошибка при регистрации";
}
?>
