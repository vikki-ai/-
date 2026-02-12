<?php
session_start();
include 'db.php';

// Проверяем отправку формы
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Простая проверка на пустоту
    if (empty($username) || empty($password)) {
        header('Location: index.php');
        exit();
    }

    // Получаем данные пользователя 
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($con, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Проверяем пароль
        if ($user['password'] == $password) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: /index.php');
            exit();
        } else {
            header('Location: autorisation.php?error=password');
            exit();
        }
    } else {
        header('Location: autorisation.php?error=user');
        exit();
    }
}
?>
