<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Site</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
        <link rel="stylesheet" href="/css/contact.css">
</head>

<body>
<header>
    <div class="header">
        <nav>
            <div class="logo">Movie</div>

            <ul class="nav-menu">
                <li><a href="/partials/index.php">Home</a></li>
                <li><a href="/partials/movie.php">Movie</a></li>
                <li><a href="/page/contact.php">Contact Us</a></li>
            </ul>

            <!-- 🔍 Поиск -->
            <div class="search-box">
                <form action="/partials/movie.php" method="GET">
                    <input type="text" 
                           name="search" 
                           placeholder="ПОИСК"
                           value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                    <button type="submit">🔍</button>
                </form>
            </div>

            <div class="header__spacer">
                <a href="/partials/autorisation.php" class="header__nav-btn">Войти</a>
            </div>
        </nav>
    </div>
</header>

<main>
