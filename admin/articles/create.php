<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle  = 'إضافة مقال';
$errors     = [];
$categories = get_categories(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $title      = trim($_POST['title'] ?? '');
    $excerpt    = trim($_POST['excerpt'] ?? '');
    $content    = $_POST['content'] ?? '';
    $author     = trim($_POST['author'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0) ?: null;
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $status     = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'يرجى إدخال عنوان صحيح للمقال.';
    }
    if (trim(strip_tags($content)) === '') {
        $errors[] = 'يرجى إدخال محتوى المقال.';
    }

    $coverImage = null;
    if (!empty($_FILES['cover_image']['name'])) {
        $validation = validate_uploaded_file($_FILES['cover_image']);
        if (!$validation['ok']) {
            $errors[] = $validation['error'];
        } elseif (!in_array($validation['ext'], ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $errors[] = 'صورة الغلاف يجب أن تكون بصيغة JPG أو PNG أو WEBP.';
        } else {
            $filename   = safe_filename($_FILES['cover_image']['name'], $validation['ext']);
            $targetDir  = __DIR__ . '/../../uploads/images/';
            $targetPath = $targetDir . $filename;
            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $targetPath)) {
                $coverImage = 'uploads/images/' . $filename;
            } else {
                $errors[] = 'تعذر رفع صورة الغلاف.';
            }
        }
    }

    if (!$errors) {
        $slug = unique_slug('articles', $title);
        $stmt = db()->prepare(
            'INSERT INTO articles (category_id, title, slug, excerpt, content, author, cover_image, is_featured, status)
             VALUES (:category_id, :title, :slug, :excerpt, :content, :author, :cover_image, :is_featured, :status)'
        );
        $stmt->execute([
            'category_id' => $categoryId,
            'title'       => $title,
            'slug'        => $slug,
            'excerpt'     => $excerpt,
            'content'     => $content,
            'author'      => $author,
            'cover_image' => $coverImage,
            'is_featured' => $isFeatured,
            'status'      => $status,
        ]);
        log_activity('article_create', $title);
        set_flash('success', 'تمت إضافة المقال بنجاح.');
        redirect(base_url('admin/articles/index.php'));
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:860px">
  <div class="admin-panel__head"><h2>إضافة مقال جديد</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/articles/create.php')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="title">عنوان المقال</label>
      <input class="form-control" type="text" id="title" name="title" required value="<?= e($_POST['title'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="excerpt">مقتطف مختصر</label>
      <textarea class="form-control" id="excerpt" name="excerpt"><?= e($_POST['excerpt'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
      <label for="content">المحتوى (يدعم HTML)</label>
      <textarea class="form-control" id="content" name="content" style="min-height:260px" required><?= e($_POST['content'] ?? '') ?></textarea>
      <p class="form-hint">يمكنك استخدام وسوم HTML بسيطة مثل &lt;p&gt; و &lt;strong&gt; و &lt;img&gt;.</p>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="author">الكاتب</label>
        <input class="form-control" type="text" id="author" name="author" value="<?= e($_POST['author'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="category_id">التصنيف</label>
        <select class="form-control" id="category_id" name="category_id">
          <option value="">بدون تصنيف</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="cover_image">صورة الغلاف (JPG, PNG, WEBP)</label>
        <input class="form-control" type="file" id="cover_image" name="cover_image" accept=".jpg,.jpeg,.png,.webp" data-filename-target="cover-filename">
        <p class="form-hint" id="cover-filename">لم يتم اختيار ملف</p>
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
      <label><input type="checkbox" name="is_featured" value="1"> تمييز هذا المقال</label>
    </div>

    <button type="submit" class="btn btn-primary">حفظ المقال</button>
    <a href="<?= e(base_url('admin/articles/index.php')) ?>" class="btn btn-outline">إلغاء</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
