<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/csrf.php';

$adminsCount = (int) db()->query('SELECT COUNT(*) c FROM admins')->fetch()['c'];

$errors  = [];
$success = false;

if ($adminsCount > 0) {
    // التثبيت تم بالفعل - لا يسمح بإنشاء حسابات إضافية من هنا لأسباب أمنية
    http_response_code(403);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors[] = 'طلب غير صالح، يرجى إعادة تحميل الصفحة.';
    } else {
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['password_confirm'] ?? '');

        if ($name === '' || mb_strlen($name) > 120) {
            $errors[] = 'يرجى إدخال اسم صحيح.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'يرجى إدخال بريد إلكتروني صحيح.';
        }
        if (mb_strlen($password) < 8) {
            $errors[] = 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل.';
        }
        if ($password !== $confirm) {
            $errors[] = 'كلمتا المرور غير متطابقتين.';
        }

        if (!$errors) {
            $stmt = db()->prepare(
                'INSERT INTO admins (name, email, password, role, status) VALUES (:name, :email, :password, "super_admin", "active")'
            );
            $stmt->execute([
                'name'     => $name,
                'email'    => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            $success     = true;
            $adminsCount = 1;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تثبيت المنصة | <?= e(get_setting('site_name', 'هرتز Knowledge Base')) ?></title>
<meta name="robots" content="noindex, nofollow">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="login-shell">
  <div class="login-card">
    <div class="login-card__logo"><span class="brand__mark">هرتز</span></div>
    <h1 class="text-center" style="font-size:20px">تثبيت المنصة لأول مرة</h1>

    <?php if ($adminsCount > 0 && !$success): ?>
      <div class="alert alert-info">تم تثبيت المنصة مسبقًا ويوجد حساب مسؤول بالفعل. لأسباب أمنية يرجى حذف أو تعطيل هذا الملف.</div>
      <a class="btn btn-primary" style="width:100%" href="<?= e(base_url('admin/login.php')) ?>">الذهاب إلى تسجيل الدخول</a>
    <?php elseif ($success): ?>
      <div class="alert alert-success">تم إنشاء حساب المسؤول بنجاح.</div>
      <div class="alert alert-error">هام جدًا: يرجى حذف ملف install.php الآن من الخادم لمنع أي استخدام غير مصرح به لاحقًا.</div>
      <a class="btn btn-primary" style="width:100%" href="<?= e(base_url('admin/login.php')) ?>">الذهاب إلى تسجيل الدخول</a>
    <?php else: ?>
      <p class="text-center" style="margin-bottom:20px">أنشئ أول حساب مسؤول للوصول إلى لوحة التحكم.</p>

      <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
      <?php endforeach; ?>

      <form method="post" action="<?= e(base_url('install.php')) ?>">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="name">الاسم الكامل</label>
          <input class="form-control" type="text" id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="email">البريد الإلكتروني</label>
          <input class="form-control" type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="password">كلمة المرور</label>
          <input class="form-control" type="password" id="password" name="password" required minlength="8">
        </div>
        <div class="form-group">
          <label for="password_confirm">تأكيد كلمة المرور</label>
          <input class="form-control" type="password" id="password_confirm" name="password_confirm" required minlength="8">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">إنشاء الحساب</button>
      </form>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
