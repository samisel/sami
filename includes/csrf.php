<?php
/**
 * حماية CSRF بسيطة عبر رمز جلسة.
 */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_verify_or_die(): void
{
    if (!csrf_verify()) {
        http_response_code(403);
        die('طلب غير صالح (CSRF). يرجى إعادة تحميل الصفحة والمحاولة مرة أخرى.');
    }
}
