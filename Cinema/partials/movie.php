<?php
require __DIR__ . '/../config/db.php';
include 'header.php';

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT * FROM products WHERE 1";
$params = [];

// Фильтр по категории
if ($category_id > 0) {
    $sql .= " AND category_id = :category_id";
    $params['category_id'] = $category_id;
}

// Поиск по названию
if (!empty($search)) {
    $sql .= " AND name LIKE :search";
    $params['search'] = "$search%";
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="header_movie">
    <h1>Ваш кинотеатр онлайн</h1>
</div>

<div class="movies-container">

    <!-- 🎬 Категории -->
    <div class="categories">
        <a href="movie.php" class="<?= $category_id == 0 ? 'active' : '' ?>">Все</a>
        <a href="movie.php?category=1" class="<?= $category_id == 1 ? 'active' : '' ?>">Ужасы</a>
        <a href="movie.php?category=2" class="<?= $category_id == 2 ? 'active' : '' ?>">Фантастика</a>
        <a href="movie.php?category=3" class="<?= $category_id == 3 ? 'active' : '' ?>">Семейные</a>
        <a href="movie.php?category=4" class="<?= $category_id == 4 ? 'active' : '' ?>">Романтика</a>
    </div>

    <div class="movies-grid">

        <?php if ($products): ?>
            <?php foreach ($products as $product): ?>
                <div class="movie-card">
                    <img src="<?= htmlspecialchars($product['img']) ?>"
                         alt="<?= htmlspecialchars($product['name']) ?>">

                    <div class="movie-info">
                        <h3 class="movie-title">
                            <?= htmlspecialchars($product['name']) ?>
                        </h3>

                        <p class="movie-description">
                            <?= htmlspecialchars($product['descr']) ?>
                        </p>

                        <p class="movie-price">
                            <?= htmlspecialchars($product['price']) ?> ₽
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; color:white;">Фильмы не найдены</p>
        <?php endif; ?>

    </div>
</div>

</main>
</body>
</html>

<?php include 'footer.php'; ?>