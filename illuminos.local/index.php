<?php
require_once 'config.php';

if (!isAuth()) {
    redirect('login.php');
}

$user = getAuthUser();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная — Illuminos</title>
    <style>body{font-family:sans-serif;max-width:600px;margin:40px auto;padding:20px;}</style>
</head>
<body>
    <h1>🎉 Добро пожаловать, <?= htmlspecialchars($user['username']) ?>!</h1>

    <p>Вы успешно авторизованы.</p>
    <p>Ваш email: <code><?= htmlspecialchars($user['email']) ?></code></p>

    <hr>
    <a href="logout.php">🚪 Выйти</a>
</body>
</html>