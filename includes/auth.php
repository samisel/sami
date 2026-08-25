<?php
/**
 * المصادقة الخاصة بلوحة التحكم: تسجيل الدخول/الخروج وحماية الجلسات.
 */

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/csrf.php';

const AUTH_MAX_ATTEMPTS  = 5;
const AUTH_LOCK_SECONDS  = 300; // 5 دقائق

function is_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect(base_url('admin/login.php'));
    }
}

function current_admin(): ?array
{
    if (!is_logged_in()) {
        return null;
    }
    static $admin = null;
    if ($admin === null) {
        $stmt = db()->prepare('SELECT id, name, email, role FROM admins WHERE id = :id AND status = "active"');
        $stmt->execute(['id' => $_SESSION['admin_id']]);
        $admin = $stmt->fetch() ?: null;
        if ($admin === null) {
            logout_admin();
        }
    }
    return $admin;
}

/** التحقق من عدد محاولات الدخول الفاشلة (Rate Limiting بسيط عبر الجلسة) */
function login_is_locked(): bool
{
    $data = $_SESSION['login_attempts'] ?? null;
    if (!$data) {
        return false;
    }
    if ($data['count'] >= AUTH_MAX_ATTEMPTS && (time() - $data['last']) < AUTH_LOCK_SECONDS) {
        return true;
    }
    if ((time() - $data['last']) >= AUTH_LOCK_SECONDS) {
        unset($_SESSION['login_attempts']);
    }
    return false;
}

function login_register_failure(): void
{
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = ['count' => 0, 'last' => time()];
    }
    $_SESSION['login_attempts']['count']++;
    $_SESSION['login_attempts']['last'] = time();
}

function login_reset_attempts(): void
{
    unset($_SESSION['login_attempts']);
}

function attempt_login(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM admins WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();

    if (!$admin || $admin['status'] !== 'active' || !password_verify($password, $admin['password'])) {
        login_register_failure();
        return false;
    }

    login_reset_attempts();

    // منع Session Fixation
    session_regenerate_id(true);

    $_SESSION['admin_id']   = (int) $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];

    $update = db()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = :id');
    $update->execute(['id' => $admin['id']]);

    log_activity('login', 'تسجيل دخول ناجح');

    return true;
}

function logout_admin(): void
{
    if (is_logged_in()) {
        log_activity('logout', 'تسجيل خروج');
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
