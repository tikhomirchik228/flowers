<?php
include 'conf.php';
$user = currentUser();
if (!$user) { header('Location: login.php'); exit; }

$userId = (int)$user['id'];
$result = mysqli_query($conn,
    "SELECT c.product_id, c.quantity, p.name, p.price
     FROM cart c JOIN products p ON p.id = c.product_id
     WHERE c.user_id = $userId"
);

$items = [];
while ($row = mysqli_fetch_assoc($result)) $items[] = $row;

$total = 0;
foreach ($items as $it) $total += $it['price'] * $it['quantity'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина — FLEUR</title>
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
                <li><span class="user-greet"><?= htmlspecialchars($user['login']) ?></span></li>
                <li><a href="cart.php" class="cart-link"><span class="cart-icon">🛒</span><span class="cart-count"><?= cartCount() ?></span></a></li>
                <li><a href="logout.php" class="button">Выйти</a></li>
            </ul>
        </div>
    </div>
</header>

<div class="container" style="padding: 60px 20px;">
    <h1 class="section-title" style="text-align:center;">Корзина</h1>

    <?php if (count($items) == 0): ?>
        <p class="empty" style="text-align:center;">Корзина пуста. <a href="dishes.php">Перейти в каталог</a></p>
    <?php else: ?>
        <div class="cart-box">
            <?php foreach ($items as $it): ?>
                <div class="cart-row">
                    <div class="cart-name"><?= htmlspecialchars($it['name']) ?></div>
                    <div class="cart-price"><?= number_format($it['price'], 0, '', ' ') ?> ₽</div>
                    <form method="post" action="update_cart.php" class="cart-qty">
                        <input type="hidden" name="product_id" value="<?= $it['product_id'] ?>">
                        <input type="number" name="quantity" value="<?= $it['quantity'] ?>" min="1" max="10">
                        <button type="submit">Обновить</button>
                    </form>
                    <div class="cart-sum"><?= number_format($it['price'] * $it['quantity'], 0, '', ' ') ?> ₽</div>
                    <form method="post" action="remove_from_cart.php">
                        <input type="hidden" name="product_id" value="<?= $it['product_id'] ?>">
                        <button type="submit" class="danger">Удалить</button>
                    </form>
                </div>
            <?php endforeach; ?>
            <div class="cart-total">Итого: <strong><?= number_format($total, 0, '', ' ') ?> ₽</strong></div>
            <form method="post" action="checkout.php" class="checkout">
                <button type="submit">Оформить заказ</button>
            </form>
        </div>
    <?php endif; ?>
</div>
</body>
</html>