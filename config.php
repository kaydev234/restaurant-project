<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Lax']);
    session_start();
}
$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) require $localConfig;
$dbHost = getenv('DB_HOST') ?: ($DB_HOST ?? '127.0.0.1');
$dbName = getenv('DB_NAME') ?: ($DB_NAME ?? 'restaurant');
$dbUser = getenv('DB_USER') ?: ($DB_USER ?? 'root');
$dbPass = getenv('DB_PASS') ?: ($DB_PASS ?? '');
try {
    $pdo = new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES=>false
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check the database settings in your hosting control panel.');
}
