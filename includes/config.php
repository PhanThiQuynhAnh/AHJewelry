<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

define('APP_NAME', 'AH Jewelry');
define('BASE_URL', '/AH');

$dbHost = getenv('AH_DB_HOST') ?: '127.0.0.1';
$dbName = getenv('AH_DB_NAME') ?: 'ah_db';
$dbUser = getenv('AH_DB_USER') ?: 'root';
$dbPass = getenv('AH_DB_PASS') ?: '123456';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    exit('Không thể kết nối cơ sở dữ liệu. Hãy kiểm tra MySQL và thông tin kết nối trong includes/config.php.');
}

require_once __DIR__ . '/functions.php';
