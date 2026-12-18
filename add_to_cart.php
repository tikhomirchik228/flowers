<?php
include 'conf.php';
header('Content-Type: application/json');
if (empty($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Требуется авторизация']);
    exit;
}
$productId = (int)($_POST['product_id'] ?? 0);
if ($productId > 0) {
    $userId = (int)$_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT quantity FROM cart WHERE user_id = $userId AND product_id = $productId");
    if (mysqli_num_rows($result) > 0) {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $userId AND product_id = $productId");
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($userId, $productId, 1)");
    }
    echo json_encode(['status' => 'success', 'cart_count' => cartCount()]);
    exit;
}
echo json_encode(['status' => 'error']);
exit;
?>