<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'flowers'; // <-- имя базы

$conn = mysqli_connect($host, $user, $password, $database);
if (!$conn) die('Ошибка подключения: ' . mysqli_connect_error());
mysqli_set_charset($conn, 'utf8mb4');

function currentUser() {
    global $conn;
    if (empty($_SESSION['user_id'])) return null;
    $id = (int)$_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT id, login FROM users WHERE id = $id");
    return $result ? mysqli_fetch_assoc($result) : null;
}

function cartCount() {
    global $conn;
    if (empty($_SESSION['user_id'])) return 0;
    $id = (int)$_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT SUM(quantity) AS c FROM cart WHERE user_id = $id");
    if (!$result) return 0;
    $row = mysqli_fetch_assoc($result);
    return (int)$row['c'];
}
?>