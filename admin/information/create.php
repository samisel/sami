<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle  = 'إضافة معلومة';
$errors     = [];
$categories = get_categories(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $content     = $_POST['content'] ?? '';
    $categoryId  = (int) ($_POST['category_id'] ?? 0) ?: null;
    $status      = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'يرجى إدخال عنوان صحيح.';
    }
    if (trim(strip_tags($content)) === '') {
        $errors[] = 'يرجى إدخال محتوى المعلومة.';
    }

    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $validation = validate_uploaded_file($_FILES['image']);
        if (!$validation['ok']) {
            $errors[] = $validation['error'];
        } elseif (!in_array($validation['ext'], ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $errors[] = 'الصورة يجب أن تكون بصيغة JPG أو PNG أو WEBP.';
        } else {
            $filename   = safe_filename($_FILES['image']['name'], $validation['ext']);
            $targetPath = __DIR__ . '/../../uploads/images/' . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $image = 'uploads/images/' . $filename;
            } else {
                $errors[] = 'تعذر رفع الصورة.';
            }
        }
    }

    if (!$errors) {
        $slug = unique_slug('information', $title);
        $stmt = db()->prepare(
            'INSERT INTO information (category_id, title, slug, description, content, image, status)
             VALUES (:category_id, :title, :slug, :description, :content, :image, :status)'
        );
        $stmt->execute([
            'category_id' => $categoryId,
            'title'       => $title,
            'slug'        => $slug,
            'description' => $description,
            'content'     => $content,
            'image'       => $image,
            'status'      => $status,
        ]);
        log_activity('information_create', $title);
        set_flash('success', 'تمت إضافة المعلومة بنجاح.');
        redirect(base_url('admin/information/index.php'));
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:860px">
  <div class="admin-panel__head"><h2>إضافة معلومة جديدة</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/information/create.php')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="title">العنوان</label>
      <input class="form-control" type="text" id="title" name="title" required value="<?= e($_POST['title'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="description">وصف مختصر</label>
      <textarea class="form-control" id="description" name="description"><?= e($_POST['description'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
      <label for="content">المحتوى</label>
      <textarea class="form-control" id="content" name="content" style="min-height:220px" required><?= e($_POST['content'] ?? '') ?></textarea>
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
          <option value="published">منشور</option>
          <option value="draft">مسودة</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label for="image">الصورة (اختياري)</label>
      <input class="form-control" type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" data-filename-target="img-filename">
      <p class="form-hint" id="img-filename">لم يتم اختيار ملف</p>
    </div>
    <button type="submit" class="btn btn-primary">حفظ المعلومة</button>
    <a href="<?= e(base_url('admin/information/index.php')) ?>" class="btn btn-outline">إلغاء</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
