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
if (count($items) == 0) { header('Location: cart.php'); exit; }

$total = 0;
foreach ($items as $it) $total += $it['price'] * $it['quantity'];

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $payment = $_POST['payment_method'] ?? 'cash';

    if (strlen($address) < 5) $error = 'Укажите корректный адрес';
    elseif (strlen($phone) < 5) $error = 'Укажите корректный телефон';
    else {
        $addressSafe = mysqli_real_escape_string($conn, $address);
        $phoneSafe   = mysqli_real_escape_string($conn, $phone);
        $paymentSafe = mysqli_real_escape_string($conn, $payment);

        mysqli_query($conn,
            "INSERT INTO orders (user_id, total, address, phone, payment_method, status)
             VALUES ($userId, $total, '$addressSafe', '$phoneSafe', '$paymentSafe', 'Новый')"
        );
        $orderId = mysqli_insert_id($conn);

        foreach ($items as $it) {
            $nameSafe  = mysqli_real_escape_string($conn, $it['name']);
            $productId = (int)$it['product_id'];
            $price     = (float)$it['price'];
            $qty       = (int)$it['quantity'];

            mysqli_query($conn,
                "INSERT INTO order_items (order_id, product_id, name, price, quantity)
                 VALUES ($orderId, $productId, '$nameSafe', $price, $qty)"
            );
        }

        mysqli_query($conn, "DELETE FROM cart WHERE user_id = $userId");
        header("Location: checkout_success.php?order_id=" . $orderId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оформление — FLEUR</title>
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
<div class="container" style="padding:60px 20px;">
    <div class="checkout-card">
        <h1 class="section-title" style="text-align:center;">Оформление</h1>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <label>Адрес доставки</label>
            <input type="text" name="address" required value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">

            <label>Телефон</label>
            <input type="tel" name="phone" required value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">

            <label>Способ оплаты</label>
            <div class="pay-options">
                <label><input type="radio" name="payment_method" value="cash" checked> Наличными курьеру</label>
                <label><input type="radio" name="payment_method" value="card"> Картой онлайн</label>
            </div>

            <div class="checkout-total">Итого: <strong><?= number_format($total, 0, '', ' ') ?> ₽</strong></div>
            <button type="submit" class="main-button" style="width:100%;">Подтвердить заказ</button>
        </form>
    </div>
</div>
</body>
</html>