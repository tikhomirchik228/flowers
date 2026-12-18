<?php
include 'conf.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $loginSafe = mysqli_real_escape_string($conn, $login);

    $result = mysqli_query($conn, "SELECT id, password_hash FROM users WHERE login = '$loginSafe'");
    $u = mysqli_fetch_assoc($result);

    if ($u && password_verify($password, $u['password_hash'])) {
        $_SESSION['user_id'] = $u['id'];
        header('Location: index.php');
        exit;
    }
    $error = 'Неверный логин или пароль';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — FLEUR</title>
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
<div class="container" style="padding:60px 20px;">
    <div class="auth-card">
        <h1>Вход</h1>
        <form method="post" class="auth-form">
            <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <input type="text" name="login" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Войти</button>
            <p class="auth-switch">Нет аккаунта? <a href="register.php">Регистрация</a></p>
        </form>
    </div>
</div>
</body>
</html>