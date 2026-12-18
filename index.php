<?php
include 'conf.php';
$user = currentUser();

$products = [];
$result = mysqli_query($conn, "SELECT id, name, price, description, image FROM products ORDER BY id LIMIT 3");
while ($row = mysqli_fetch_assoc($result)) $products[] = $row;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLEUR — Цветочная мастерская</title>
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

<main>
    <section class="main">
        <div class="container">
            <div class="main-flex">
                <div class="main-content">
                    <h1 class="main-title">Цветы, которые <span>говорят</span> за вас</h1>
                    <p class="main-description">Букеты ручной сборки из свежайших цветов. Доставка по городу за 2 часа. Каждый букет — маленькое произведение искусства.</p>
                    <a href="dishes.php" class="main-button">Выбрать букет</a>
                </div>
                <div class="main-image">
                    <img src="./image/hero_flowers.jpg" alt="Букет">
                </div>
            </div>
        </div>
    </section>

    <section class="dishes">
        <div class="container">
            <div class="dishes-header">
                <h2 class="section-title">Популярное</h2>
                <p class="section-subtitle">То, что чаще всего заказывают</p>
            </div>

            <div class="dishes-grid">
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
            </div>

            <div style="text-align:center; margin-top:50px;">
                <a href="dishes.php" class="learn-more">Весь каталог</a>
            </div>
        </div>
    </section>
</main>

<script src="script.js"></script>
</body>
</html>