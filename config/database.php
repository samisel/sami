<?php
/**
 * الاتصال بقاعدة البيانات عبر PDO (Singleton).
 */

function hkb_config(): array
{
    static $config = null;
    if ($config === null) {
        $path = __DIR__ . '/config.php';
        if (!file_exists($path)) {
            $path = __DIR__ . '/config.example.php';
        }
        $config = require $path;
    }
    return $config;
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = hkb_config();
    $db     = $config['db'];

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        $db['host'],
        $db['name'],
        $db['charset'] ?? 'utf8mb4'
    );

    try {
        $pdo = new PDO($dsn, $db['user'], $db['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        $debug = $config['app']['debug'] ?? false;
        http_response_code(500);
        if ($debug) {
            die('خطأ في الاتصال بقاعدة البيانات: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
        die('تعذر الاتصال بقاعدة البيانات حاليًا. يرجى المحاولة لاحقًا.');
    }

    return $pdo;
}
