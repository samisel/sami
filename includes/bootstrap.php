<?php
/**
 * تهيئة عامة: جلسة آمنة + منطقة زمنية + دوال أساسية.
 * يجب تضمين هذا الملف في بداية كل صفحة قبل أي إخراج.
 */

require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('hkb_session');
    session_start();
}

$hkbConfig = hkb_config();
date_default_timezone_set($hkbConfig['app']['timezone'] ?? 'UTC');

if (!empty($hkbConfig['app']['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
}
