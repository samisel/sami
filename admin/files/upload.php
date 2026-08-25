<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle  = 'رفع ملف جديد';
$errors     = [];
$categories = get_categories(false);
$allowedExt = implode(', ', array_map('strtoupper', array_keys(allowed_file_types())));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId  = (int) ($_POST['category_id'] ?? 0) ?: null;
    $status      = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'يرجى إدخال اسم صحيح للملف.';
    }

    if (empty($_FILES['file']['name'])) {
        $errors[] = 'يرجى اختيار ملف لرفعه.';
    } else {
        $validation = validate_uploaded_file($_FILES['file']);
        if (!$validation['ok']) {
            $errors[] = $validation['error'];
        }
    }

    if (!$errors) {
        $ext        = $validation['ext'];
        $subdir     = upload_subdir_for_ext($ext);
        $filename   = safe_filename($_FILES['file']['name'], $ext);
        $targetPath = __DIR__ . '/../../uploads/' . $subdir . '/' . $filename;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
            $stmt = db()->prepare(
                'INSERT INTO files (category_id, title, description, filename, filepath, file_type, file_size, status)
                 VALUES (:category_id, :title, :description, :filename, :filepath, :file_type, :file_size, :status)'
            );
            $stmt->execute([
                'category_id' => $categoryId,
                'title'       => $title,
                'description' => $description,
                'filename'    => $_FILES['file']['name'],
                'filepath'    => 'uploads/' . $subdir . '/' . $filename,
                'file_type'   => $ext,
                'file_size'   => $_FILES['file']['size'],
                'status'      => $status,
            ]);
            log_activity('file_upload', $title);
            set_flash('success', 'تم رفع الملف بنجاح.');
            redirect(base_url('admin/files/index.php'));
        }
        $errors[] = 'تعذر رفع الملف إلى الخادم.';
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:720px">
  <div class="admin-panel__head"><h2>رفع ملف جديد</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/files/upload.php')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="title">اسم الملف</label>
      <input class="form-control" type="text" id="title" name="title" required value="<?= e($_POST['title'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="description">الوصف</label>
      <textarea class="form-control" id="description" name="description"><?= e($_POST['description'] ?? '') ?></textarea>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label for="category_id">التصنيف</label>
        <select class="form-control" id="category_id" name="category_id">
          <option value="">بدون تصنيف</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="status">الحالة</label>
        <select class="form-control" id="status" name="status">
          <option value="active">نشط</option>
          <option value="inactive">غير نشط</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label for="file">الملف</label>
      <input class="form-control" type="file" id="file" name="file" required data-filename-target="file-filename">
      <p class="form-hint" id="file-filename">الصيغ المسموحة: <?= e($allowedExt) ?> — بحد أقصى 20 ميجابايت</p>
    </div>
    <button type="submit" class="btn btn-primary">رفع الملف</button>
    <a href="<?= e(base_url('admin/files/index.php')) ?>" class="btn btn-outline">إلغاء</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
