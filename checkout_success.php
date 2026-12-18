<?php
include 'conf.php';
$user = currentUser();
if (!$user) { header('Location: login.php'); exit; }
$orderId = (int)($_GET['order_id'] ?? 0);
if ($orderId <= 0) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ оформлен — FLEUR</title>
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
<div class="container" style="padding:100px 20px; text-align:center;">
    <div class="success-card">
        <div class="success-icon">🌷</div>
        <h1>Заказ №<?= $orderId ?> оформлен!</h1>
        <p>Спасибо! Мы уже собираем ваш букет. Курьер свяжется с вами для уточнения деталей.</p>
        <a href="index.php" class="main-button">На главную</a>
    </div>
</div>
</body>
</html>