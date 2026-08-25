<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle = 'إعدادات الموقع';

$fields = [
    'site_name'          => 'اسم الموقع',
    'site_description'   => 'وصف الموقع',
    'site_email'         => 'البريد الإلكتروني',
    'site_phone'         => 'رقم الهاتف',
    'social_facebook'    => 'رابط فيسبوك',
    'social_twitter'     => 'رابط تويتر (X)',
    'social_linkedin'    => 'رابط لينكدإن',
    'social_instagram'   => 'رابط إنستغرام',
    'footer_text'        => 'نص الفوتر',
    'seo_title'          => 'عنوان SEO',
    'seo_description'    => 'وصف SEO',
    'google_analytics_id' => 'معرّف Google Analytics',
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $upd = db()->prepare('UPDATE settings SET setting_value = :value WHERE setting_key = :key');
    foreach ($fields as $key => $label) {
        $value = trim($_POST[$key] ?? '');
        $upd->execute(['value' => $value, 'key' => $key]);
    }

    $logo = get_setting('site_logo', '');
    if (!empty($_FILES['site_logo']['name'])) {
        $validation = validate_uploaded_file($_FILES['site_logo']);
        if (!$validation['ok']) {
            $errors[] = $validation['error'];
        } elseif (!in_array($validation['ext'], ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $errors[] = 'الشعار يجب أن يكون بصيغة JPG أو PNG أو WEBP.';
        } else {
            $filename   = safe_filename($_FILES['site_logo']['name'], $validation['ext']);
            $targetPath = __DIR__ . '/../../uploads/images/' . $filename;
            if (move_uploaded_file($_FILES['site_logo']['tmp_name'], $targetPath)) {
                $oldPath = $logo ? __DIR__ . '/../../' . $logo : null;
                if ($oldPath && is_file($oldPath)) {
                    @unlink($oldPath);
                }
                $logo = 'uploads/images/' . $filename;
                $logoStmt = db()->prepare('UPDATE settings SET setting_value = :value WHERE setting_key = "site_logo"');
                $logoStmt->execute(['value' => $logo]);
            } else {
                $errors[] = 'تعذر رفع الشعار.';
            }
        }
    }

    if (!$errors) {
        log_activity('settings_update', 'تحديث إعدادات الموقع');
        set_flash('success', 'تم حفظ الإعدادات بنجاح.');
        redirect(base_url('admin/settings/index.php'));
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:820px">
  <div class="admin-panel__head"><h2>إعدادات الموقع العامة</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/settings/index.php')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="form-group">
      <label for="site_logo">شعار الموقع</label>
      <?php $logo = get_setting('site_logo', ''); if ($logo): ?>
        <img src="<?= e(base_url($logo)) ?>" alt="" style="max-width:120px;border-radius:8px;margin-bottom:10px">
      <?php endif; ?>
      <input class="form-control" type="file" id="site_logo" name="site_logo" accept=".jpg,.jpeg,.png,.webp" data-filename-target="logo-filename">
      <p class="form-hint" id="logo-filename">اترك الحقل فارغًا للإبقاء على الشعار الحالي</p>
    </div>

    <div class="form-row">
      <?php foreach ($fields as $key => $label): ?>
        <div class="form-group">
          <label for="<?= e($key) ?>"><?= e($label) ?></label>
          <?php if (in_array($key, ['site_description', 'seo_description'], true)): ?>
            <textarea class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>"><?= e(get_setting($key)) ?></textarea>
          <?php else: ?>
            <input class="form-control" type="text" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e(get_setting($key)) ?>">
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

    <button type="submit" class="btn btn-primary">حفظ الإعدادات</button>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
