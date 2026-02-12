<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Админ-панель</title>
    <link rel="stylesheet" href="css/admin.css"> <!-- Добавьте стили -->
</head>
<body>
    <h1>Админ-панель</h1>
    <a href="logout.php">Выйти</a>

    <!-- Форма добавления фильма -->
    <form method="POST" action="admin.php">
        <input type="text" name="title" placeholder="Название" required>
        <input type="number" step="0.01" name="price" placeholder="Цена" required>
        <textarea name="description" placeholder="Описание"></textarea>
        <input type="text" name="director" placeholder="Режиссёр">
        <input type="number" name="year" placeholder="Год">
        <button type="submit">Добавить фильм</button>
    </form>

    <!-- Список фильмов с возможностью редактирования -->
    <?php
    $stmt = $conn->prepare("SELECT * FROM movies");
    $stmt->execute();
    $movies = $stmt->fetchAll();

    foreach ($movies as $movie) {
        echo '<div>';
        echo '<h3>' . htmlspecialchars($movie['title']) . '</h3>';
        echo '<p>Цена: $' . $movie['price'] . '</p>';
        echo '<p>Режиссёр: ' . htmlspecialchars($movie['director']) . '</p>';
        echo '<p>Год: ' . $movie['year'] . '</p>';

        // Форма редактирования
        echo '<form method="POST">';
        echo '<input type="hidden" name="id" value="' . $movie['id'] . '">';
        echo '<input type="text" name="title" value="' . htmlspecialchars($movie['title']) . '" required>';
        echo '<input type="number" step="0.01" name="price" value="' . $movie['price'] . '" required>';
        echo '<button type="submit">Обновить</button>';
        echo '</form>';

        // Кнопка удаления
        echo '<form method="POST" style="display:inline;">';
        echo '<input type="hidden" name="delete_id" value="' . $movie['id'] . '">';
        echo '<button type="submit" style="background:red; color:white;">Удалить</button>';
        echo '</form>';
        echo '</div>';
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['title'])) { // Добавление фильма
        $stmt = $conn->prepare("INSERT INTO movies (title, price, description, director, year) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['title'],
            $_POST['price'],
            $_POST['description'],
            $_POST['director'],
            $_POST['year']
        ]);
    } elseif (isset($_POST['id'])) { // Обновление фильма
        $stmt = $conn->prepare("UPDATE movies SET title = ?, price = ?, description = ?, director = ?, year = ? WHERE id = ?");
        $stmt->execute([
            $_POST['title'],
            $_POST['price'],
            $_POST['description'],
            $_POST['director'],
            $_POST['year'],
            $_POST['id']
        ]);
    } elseif (isset($_POST['delete_id'])) { // Удаление фильма
        $stmt = $conn->prepare("DELETE FROM movies WHERE id = ?");
        $stmt->execute([$_POST['delete_id']]);
    }
}

    ?>
    
</body>
</html>
