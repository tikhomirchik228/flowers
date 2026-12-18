<?php
include 'conf.php';
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$productId = (int)($_POST['product_id'] ?? 0);
$quantity  = max(1, (int)($_POST['quantity'] ?? 1));
$userId    = (int)$_SESSION['user_id'];
if ($productId > 0) {
    mysqli_query($conn, "UPDATE cart SET quantity = $quantity WHERE user_id = $userId AND product_id = $productId");
}
header('Location: cart.php');
exit;
?>