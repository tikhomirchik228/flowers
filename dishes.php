<?php
include 'conf.php';
$user = currentUser();

$categories = [];
$catResult = mysqli_query($conn, "SELECT id, name FROM category ORDER BY id");
while ($c = mysqli_fetch_assoc($catResult)) $categories[] = $c;

$category_id = $_GET['category_id'] ?? '';
$sort = $_GET['sort'] ?? '';

$sql = "SELECT id, name, price, description, image FROM products";
if ($category_id !== '') {
    $catSafe = (int)$category_id;
    $sql .= " WHERE category_id = $catSafe";
}
if ($sort === 'price_asc') $sql .= " ORDER BY price ASC";
elseif ($sort === 'price_desc') $sql .= " ORDER BY price DESC";
else $sql .= " ORDER BY id ASC";

$products = [];
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) $products[] = $row;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог — FLEUR</title>
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
<header class="header">
    <div class="container">
        <div class="header-flex">
            <a href="index.php" class="logo">FLEUR<span>.</span></a>
            <ul class="header-links">
                <li><a class="link" href="dishes.php?category_id=1">Свежие букеты</a></li>
                <li><a class="link" href="dishes.php?category_id=2">Комнатные растения</a></li>
                <li><a class="link" href="dishes.php?category_id=3">Цветы поштучно</a></li>
            </ul>
            <ul class="cart">
                <?php if ($user): ?>
                    <li><span class="user-greet"><?= htmlspecialchars($user['login']) ?></span></li>
                    <li><a href="cart.php" class="cart-link"><span class="cart-icon">🛒</span><span class="cart-count"><?= cartCount() ?></span></a></li>
                    <li><a href="logout.php" class="button">Выйти</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="link">Вход</a></li>
                    <li><a href="register.php" class="button">Регистрация</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</header>

<div class="container" style="padding: 60px 20px;">
    <h1 class="section-title" style="text-align:center;">Каталог</h1>

    <form method="get" action="dishes.php" class="shop-filters">
        <select name="category_id">
            <option value="">Все категории</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($category_id == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="sort">
            <option value="">По умолчанию</option>
            <option value="price_asc" <?= ($sort === 'price_asc') ? 'selected' : '' ?>>Цена: по возрастанию</option>
            <option value="price_desc" <?= ($sort === 'price_desc') ? 'selected' : '' ?>>Цена: по убыванию</option>
        </select>
        <button type="submit">Применить</button>
    </form>

    <div class="dishes-grid">
        <?php if (count($products) == 0): ?>
            <p style="text-align:center; width:100%;">Ничего не найдено.</p>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
                <div class="dish-item">
                    <?php if (!empty($p['image'])): ?>
                        <img src="./image/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <p><?= htmlspecialchars($p['description']) ?></p>
                    <p class="dish-price"><?= number_format($p['price'], 0, '', ' ') ?> ₽</p>
                    <?php if ($user): ?>
                        <form method="post" action="add_to_cart.php" class="add-form">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <button type="submit" class="main-button">В корзину</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="main-button" style="display:block;text-align:center;">Войти</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>