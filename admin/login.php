<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/auth.php';

if (is_logged_in()) {
    redirect(base_url('admin/index.php'));
}

$adminsCount = (int) db()->query('SELECT COUNT(*) c FROM admins')->fetch()['c'];
if ($adminsCount === 0) {
    redirect(base_url('install.php'));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'انتهت صلاحية الجلسة، يرجى إعادة تحميل الصفحة.';
    } elseif (login_is_locked()) {
        $error = 'تم إيقاف تسجيل الدخول مؤقتًا بسبب عدة محاولات فاشلة. يرجى المحاولة بعد 5 دقائق.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        if (attempt_login($email, $password)) {
            redirect(base_url('admin/index.php'));
        }
        $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل الدخول | لوحة التحكم</title>
<meta name="robots" content="noindex, nofollow">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="login-shell">
  <div class="login-card">
    <div class="login-card__logo"><span class="brand__mark">هرتز</span></div>
    <h1 class="text-center" style="font-size:20px;margin-bottom:24px">تسجيل الدخول للوحة التحكم</h1>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <form method="post" action="<?= e(base_url('admin/login.php')) ?>">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="email">البريد الإلكتروني</label>
        <input class="form-control" type="email" id="email" name="email" required autofocus value="<?= e($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="password">كلمة المرور</label>
        <input class="form-control" type="password" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%">دخول</button>
    </form>
  </div>
</div>
</body>
</html>
