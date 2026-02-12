<?php
session_start();
include 'db.php';

// Проверка метода запроса
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING));
    $password = trim(filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING));

    try {
        $stmt = $con->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {
                // Сохраняем данные в сессию
                $_SESSION['username'] = $username;
                $_SESSION['id'] = $row['id'];
                $_SESSION['role'] = $row['role']; // Добавляем роль пользователя

                // Проверяем роль и перенаправляем
                if ($row['role'] === 'admin') {
                    // Для админа — перенаправление на админ-панель
                    header('Location: admin.php');
                    exit();
                } else {
                    // Для обычного пользователя — перенаправление на главную
                    header('Location: index.php');
                    exit();
                }
            } else {
                // Если пароль не совпадает
                header('Location: login.php?error=password');
                exit();
            }
        } else {
            // Если пользователь не найден
            header('Location: login.php?error=user');
            exit();
        }
    } catch (Exception $e) {
        error_log("Ошибка: " . $e->getMessage());
        header('Location: login.php?error=db');
        exit();
    } finally {
        $stmt->close();
        $con->close();
    }
} else {
    // Если метод запроса не POST — перенаправляем на форму входа
    header('Location: login.php');
    exit();
}
?>
