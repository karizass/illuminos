<?php
// Убедимся, что ошибки не ломают CORS
error_reporting(E_ALL);
ini_set('display_errors', 0); // ← не выводим ошибки в браузер (иначе сломается JSON/CORS)
ini_set('log_errors', 1);

// Отправляем CORS-заголовки ДО ЛЮБОГО ВЫВОДА
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json; charset=utf-8");

// Обработка preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Подключаем config.php — КОРРЕКТНЫЙ ПУТЬ:
require_once __DIR__ . '/../config.php';

// Читаем JSON-тело
$input = json_decode(file_get_contents('php://input'), true);

// Проверяем, что JSON распарсился
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Некорректный JSON. Убедитесь, что отправляете application/json.'
    ]);
    exit;
}

$username = trim($input['username'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

// Валидация
if (empty($username) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Все поля обязательны: username, email, password.'
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Некорректный email.']);
    exit;
}

if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Пароль должен быть не короче 6 символов.']);
    exit;
}

try {
    $pdo = getPDO();

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Пользователь с таким именем или email уже существует.']);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
    $stmt->execute([$username, $email, $hash]);

    echo json_encode([
        'success' => true,
        'message' => '✅ Регистрация успешна!'
    ]);

} catch (Exception $e) {
    error_log("Register error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Внутренняя ошибка сервера. Подробности в логах.'
    ]);
}