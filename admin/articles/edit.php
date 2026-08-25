<?php
require_once __DIR__ . '/../includes/guard.php';

$id   = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM articles WHERE id = :id');
$stmt->execute(['id' => $id]);
$article = $stmt->fetch();

if (!$article) {
    set_flash('error', 'المقال غير موجود.');
    redirect(base_url('admin/articles/index.php'));
}

$pageTitle  = 'تعديل مقال';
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
    $coverImage = $article['cover_image'];

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'يرجى إدخال عنوان صحيح للمقال.';
    }
    if (trim(strip_tags($content)) === '') {
        $errors[] = 'يرجى إدخال محتوى المقال.';
    }

    if (!empty($_FILES['cover_image']['name'])) {
        $validation = validate_uploaded_file($_FILES['cover_image']);
        if (!$validation['ok']) {
            $errors[] = $validation['error'];
        } elseif (!in_array($validation['ext'], ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $errors[] = 'صورة الغلاف يجب أن تكون بصيغة JPG أو PNG أو WEBP.';
        } else {
            $filename   = safe_filename($_FILES['cover_image']['name'], $validation['ext']);
            $targetPath = __DIR__ . '/../../uploads/images/' . $filename;
            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $targetPath)) {
                $oldPath = $coverImage ? __DIR__ . '/../../' . $coverImage : null;
                if ($oldPath && is_file($oldPath)) {
                    @unlink($oldPath);
                }
                $coverImage = 'uploads/images/' . $filename;
            } else {
                $errors[] = 'تعذر رفع صورة الغلاف.';
            }
        }
    }

    if (!$errors) {
        $slug = unique_slug('articles', $title, $id);
        $upd  = db()->prepare(
            'UPDATE articles SET category_id = :category_id, title = :title, slug = :slug, excerpt = :excerpt,
             content = :content, author = :author, cover_image = :cover_image, is_featured = :is_featured, status = :status
             WHERE id = :id'
        );
        $upd->execute([
            'category_id' => $categoryId,
            'title'       => $title,
            'slug'        => $slug,
            'excerpt'     => $excerpt,
            'content'     => $content,
            'author'      => $author,
            'cover_image' => $coverImage,
            'is_featured' => $isFeatured,
            'status'      => $status,
            'id'          => $id,
        ]);
        log_activity('article_update', $title);
        set_flash('success', 'تم تحديث المقال بنجاح.');
        redirect(base_url('admin/articles/index.php'));
    }

    $article = array_merge($article, compact('title', 'excerpt', 'content', 'author', 'categoryId', 'isFeatured', 'status', 'coverImage'));
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:860px">
  <div class="admin-panel__head"><h2>تعديل المقال</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/articles/edit.php?id=' . $id)) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $id ?>">

    <div class="form-group">
      <label for="title">عنوان المقال</label>
      <input class="form-control" type="text" id="title" name="title" required value="<?= e($article['title']) ?>">
    </div>
    <div class="form-group">
      <label for="excerpt">مقتطف مختصر</label>
      <textarea class="form-control" id="excerpt" name="excerpt"><?= e($article['excerpt']) ?></textarea>
    </div>
    <div class="form-group">
      <label for="content">المحتوى (يدعم HTML)</label>
      <textarea class="form-control" id="content" name="content" style="min-height:260px" required><?= e($article['content']) ?></textarea>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="author">الكاتب</label>
        <input class="form-control" type="text" id="author" name="author" value="<?= e($article['author']) ?>">
      </div>
      <div class="form-group">
        <label for="category_id">التصنيف</label>
        <select class="form-control" id="category_id" name="category_id">
          <option value="">بدون تصنيف</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= (int) $article['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="cover_image">صورة الغلاف</label>
        <?php if ($article['cover_image']): ?>
          <img src="<?= e(base_url($article['cover_image'])) ?>" alt="" style="max-width:180px;border-radius:8px;margin-bottom:10px">
        <?php endif; ?>
        <input class="form-control" type="file" id="cover_image" name="cover_image" accept=".jpg,.jpeg,.png,.webp" data-filename-target="cover-filename">
        <p class="form-hint" id="cover-filename">اترك الحقل فارغًا للإبقاء على الصورة الحالية</p>
      </div>
      <div class="form-group">
        <label for="status">الحالة</label>
        <select class="form-control" id="status" name="status">
          <option value="published" <?= $article['status'] === 'published' ? 'selected' : '' ?>>منشور</option>
          <option value="draft" <?= $article['status'] === 'draft' ? 'selected' : '' ?>>مسودة</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label><input type="checkbox" name="is_featured" value="1" <?= $article['is_featured'] ? 'checked' : '' ?>> تمييز هذا المقال</label>
    </div>

    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
    <a href="<?= e(base_url('admin/articles/index.php')) ?>" class="btn btn-outline">إلغاء</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
