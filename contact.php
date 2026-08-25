<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/csrf.php';

$pageTitle       = 'تواصل معنا | ' . get_setting('site_name');
$pageDescription = 'تواصل مع فريق ' . get_setting('site_name', 'هرتز') . ' لأي استفسار.';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors[] = 'انتهت صلاحية الجلسة، يرجى إعادة تحميل الصفحة والمحاولة مرة أخرى.';
    } elseif (!empty($_POST['website'])) {
        // Honeypot: حقل مخفي، إذا تمت تعبئته فهو على الأغلب بوت
        $success = true;
    } else {
        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || mb_strlen($name) > 120) {
            $errors[] = 'يرجى إدخال اسم صحيح.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'يرجى إدخال بريد إلكتروني صحيح.';
        }
        if ($message === '' || mb_strlen($message) > 3000) {
            $errors[] = 'يرجى إدخال رسالة صحيحة (حتى 3000 حرف).';
        }

        if (!$errors) {
            $to      = get_setting('site_email', '');
            $subject = 'رسالة تواصل جديدة من ' . get_setting('site_name', 'هرتز');
            $body    = "الاسم: {$name}\nالبريد: {$email}\n\nالرسالة:\n{$message}";
            $headers = "Content-Type: text/plain; charset=UTF-8\r\nFrom: no-reply@" . preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');

            if ($to) {
                @mail($to, $subject, $body, $headers);
            }

            log_activity('contact_message', 'رسالة تواصل من: ' . $email);
            $success = true;
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero container">
  <nav class="breadcrumbs"><a href="<?= e(base_url('index.php')) ?>">الرئيسية</a><span aria-hidden="true">/</span><span>تواصل معنا</span></nav>
  <h1>تواصل معنا</h1>
  <p>يسعدنا تواصلك معنا لأي استفسار أو ملاحظة.</p>
</section>

<section class="section" style="padding-top:0">
  <div class="container" style="max-width:640px">
    <?php if ($success): ?>
      <div class="alert alert-success">شكرًا لتواصلك معنا، تم إرسال رسالتك بنجاح.</div>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= e(base_url('contact.php')) ?>" novalidate>
      <?= csrf_field() ?>
      <input type="text" name="website" value="" style="position:absolute;right:-9999px" tabindex="-1" autocomplete="off">

      <div class="form-group">
        <label for="name">الاسم الكامل</label>
        <input class="form-control" type="text" id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="email">البريد الإلكتروني</label>
        <input class="form-control" type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="message">الرسالة</label>
        <textarea class="form-control" id="message" name="message" required><?= e($_POST['message'] ?? '') ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary">إرسال الرسالة</button>
    </form>

    <div class="card" style="margin-top:32px">
      <?php if (get_setting('site_email')): ?><p>البريد الإلكتروني: <a href="mailto:<?= e(get_setting('site_email')) ?>"><?= e(get_setting('site_email')) ?></a></p><?php endif; ?>
      <?php if (get_setting('site_phone')): ?><p dir="ltr">الهاتف: <?= e(get_setting('site_phone')) ?></p><?php endif; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
