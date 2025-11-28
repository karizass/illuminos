<?php
// config.php — ТОЛЬКО настройки и функции. Никакой логики запросов!
session_start();

// Настройки БД
define('DB_HOST', 'localhost');
define('DB_NAME', 'illuminos_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // для OpenServer/XAMPP обычно пусто

// Подключение к БД
function getPDO() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            // Логгируем, но НЕ выводим в браузер
            error_log("DB Error: " . $e->getMessage());
            http_response_code(500);
            die(); // или exit — но без echo!
        }
    }
    return $pdo;
}

// Проверка авторизации
function isAuth(): bool {
    return isset($_SESSION['user_id']);
}

// Получение данных пользователя
function getAuthUser() {
    if (!isAuth()) return null;
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT id, username, email FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Редирект (для HTML-страниц, не API)
function redirect(string $url): void {
    header("Location: $url");
    exit;
}
