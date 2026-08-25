<?php
require_once __DIR__ . '/../includes/guard.php';

$id   = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM files WHERE id = :id');
$stmt->execute(['id' => $id]);
$file = $stmt->fetch();

if (!$file) {
    set_flash('error', 'الملف غير موجود.');
    redirect(base_url('admin/files/index.php'));
}

$pageTitle  = 'تعديل ملف';
$errors     = [];
$categories = get_categories(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId  = (int) ($_POST['category_id'] ?? 0) ?: null;
    $status      = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

    $filepath   = $file['filepath'];
    $filename   = $file['filename'];
    $fileType   = $file['file_type'];
    $fileSize   = $file['file_size'];

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'يرجى إدخال اسم صحيح للملف.';
    }

    if (!empty($_FILES['file']['name'])) {
        $validation = validate_uploaded_file($_FILES['file']);
        if (!$validation['ok']) {
            $errors[] = $validation['error'];
        } else {
            $ext        = $validation['ext'];
            $subdir     = upload_subdir_for_ext($ext);
            $newName    = safe_filename($_FILES['file']['name'], $ext);
            $targetPath = __DIR__ . '/../../uploads/' . $subdir . '/' . $newName;

            if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
                $oldPath = __DIR__ . '/../../' . $filepath;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
                $filepath = 'uploads/' . $subdir . '/' . $newName;
                $filename = $_FILES['file']['name'];
                $fileType = $ext;
                $fileSize = $_FILES['file']['size'];
            } else {
                $errors[] = 'تعذر رفع الملف الجديد.';
            }
        }
    }

    if (!$errors) {
        $upd = db()->prepare(
            'UPDATE files SET category_id = :category_id, title = :title, description = :description,
             filename = :filename, filepath = :filepath, file_type = :file_type, file_size = :file_size, status = :status
             WHERE id = :id'
        );
        $upd->execute([
            'category_id' => $categoryId,
            'title'       => $title,
            'description' => $description,
            'filename'    => $filename,
            'filepath'    => $filepath,
            'file_type'   => $fileType,
            'file_size'   => $fileSize,
            'status'      => $status,
            'id'          => $id,
        ]);
        log_activity('file_update', $title);
        set_flash('success', 'تم تحديث الملف بنجاح.');
        redirect(base_url('admin/files/index.php'));
    }

    $file = array_merge($file, compact('title', 'description', 'categoryId', 'status'));
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:720px">
  <div class="admin-panel__head"><h2>تعديل الملف</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/files/edit.php?id=' . $id)) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <div class="form-group">
      <label for="title">اسم الملف</label>
      <input class="form-control" type="text" id="title" name="title" required value="<?= e($file['title']) ?>">
    </div>
    <div class="form-group">
      <label for="description">الوصف</label>
      <textarea class="form-control" id="description" name="description"><?= e($file['description']) ?></textarea>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label for="category_id">التصنيف</label>
        <select class="form-control" id="category_id" name="category_id">
          <option value="">بدون تصنيف</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= (int) $file['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="status">الحالة</label>
        <select class="form-control" id="status" name="status">
          <option value="active" <?= $file['status'] === 'active' ? 'selected' : '' ?>>نشط</option>
          <option value="inactive" <?= $file['status'] === 'inactive' ? 'selected' : '' ?>>غير نشط</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label>الملف الحالي</label>
      <p class="form-hint"><?= e($file['filename']) ?> — <?= e(format_file_size((int) $file['file_size'])) ?></p>
      <label for="file">استبدال الملف (اختياري)</label>
      <input class="form-control" type="file" id="file" name="file" data-filename-target="file-filename">
      <p class="form-hint" id="file-filename">اترك الحقل فارغًا للإبقاء على الملف الحالي</p>
    </div>
    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
    <a href="<?= e(base_url('admin/files/index.php')) ?>" class="btn btn-outline">إلغاء</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
