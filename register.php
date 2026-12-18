<?php
include 'conf.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($login) < 3) $error = 'Логин минимум 3 символа';
    elseif (strlen($password) < 6) $error = 'Пароль минимум 6 символов';
    else {
        $loginSafe = mysqli_real_escape_string($conn, $login);
        $check = mysqli_query($conn, "SELECT id FROM users WHERE login = '$loginSafe'");

        if (mysqli_num_rows($check) > 0) {
            $error = 'Такой логин уже занят';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $hashSafe = mysqli_real_escape_string($conn, $hash);
            mysqli_query($conn, "INSERT INTO users (login, password_hash) VALUES ('$loginSafe', '$hashSafe')");
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — FLEUR</title>
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
<div class="container" style="padding:60px 20px;">
    <div class="auth-card">
        <h1>Регистрация</h1>
        <form method="post" class="auth-form">
            <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <input type="text" name="login" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Зарегистрироваться</button>
            <p class="auth-switch">Уже есть аккаунт? <a href="login.php">Войти</a></p>
        </form>
    </div>
</div>
</body>
</html>