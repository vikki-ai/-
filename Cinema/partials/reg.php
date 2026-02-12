<?php
session_start();
include '../config/db.php';

// Проверка на POST запрос
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: registration.php");
    exit();
}

// Получение данных
$name = mysqli_real_escape_string($con, trim($_POST['name']));
$surname = mysqli_real_escape_string($con, trim($_POST['surname']));
$patronymic = mysqli_real_escape_string($con, trim($_POST['patronymic']));
$login = mysqli_real_escape_string($con, trim($_POST['login']));
$email = mysqli_real_escape_string($con, trim($_POST['email']));
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$rules = isset($_POST['rules']);

// Валидация данных
$errors = [];
if (empty($name)) {
    $errors[] = "Имя не может быть пустым";
}
if (empty($surname)) {
    $errors[] = "Фамилия не может быть пустой";
}
if (empty($login)) {
    $errors[] = "Логин не может быть пустым";
}
if (empty($email)) {
    $errors[] = "Email не может быть пустым";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Неверный формат email";
}
if (empty($password)) {
    $errors[] = "Пароль не может быть пустым";
}
if ($password != $confirm_password) {
    $errors[] = "Пароли не совпадают";
}
if (strlen($password) < 6) {
    $errors[] = "Пароль должен быть минимум 6 символов";
}
if (!$rules) {
    $errors[] = "Необходимо согласиться с правилами";
}

// Проверка на существование пользователя
if (empty($errors)) {
    $check_query = "SELECT * FROM users WHERE login = '$login' OR email = '$email'";
    $result = mysqli_query($con, $check_query);
    if (mysqli_num_rows($result) > 0) {
        $errors[] = "Пользователь с таким логином или email уже существует";
    }
}

// Если есть ошибки, выводим их
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: registration.php");
    exit();
}

// Хеширование пароля
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Вставка нового пользователя
$insert_query = "INSERT INTO users (name, surname, patronymic, login, email, password) 
                VALUES ('$name', '$surname', '$patronymic', '$login', '$email', '$confirm_password')";

if (mysqli_query($con, $insert_query)) {
    // Получение ID нового пользователя
    $user_id = mysqli_insert_id($con);
    
    // Сохранение в сессию
    $_SESSION['user_id'] = $user_id;
    $_SESSION['login'] = $login;
    header("Location: index.php");
    exit();
} else {
    echo "Ошибка при регистрации: " . mysqli_error($con);
}

mysqli_close($con);
?>
