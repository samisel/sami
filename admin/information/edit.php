<?php
require_once __DIR__ . '/../includes/guard.php';

$id   = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM information WHERE id = :id');
$stmt->execute(['id' => $id]);
$info = $stmt->fetch();

if (!$info) {
    set_flash('error', 'المعلومة غير موجودة.');
    redirect(base_url('admin/information/index.php'));
}

$pageTitle  = 'تعديل معلومة';
$errors     = [];
$categories = get_categories(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $content     = $_POST['content'] ?? '';
    $categoryId  = (int) ($_POST['category_id'] ?? 0) ?: null;
    $status      = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
    $image       = $info['image'];

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'يرجى إدخال عنوان صحيح.';
    }
    if (trim(strip_tags($content)) === '') {
        $errors[] = 'يرجى إدخال محتوى المعلومة.';
    }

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
                $oldPath = $image ? __DIR__ . '/../../' . $image : null;
                if ($oldPath && is_file($oldPath)) {
                    @unlink($oldPath);
                }
                $image = 'uploads/images/' . $filename;
            } else {
                $errors[] = 'تعذر رفع الصورة.';
            }
        }
    }

    if (!$errors) {
        $slug = unique_slug('information', $title, $id);
        $upd  = db()->prepare(
            'UPDATE information SET category_id = :category_id, title = :title, slug = :slug, description = :description,
             content = :content, image = :image, status = :status WHERE id = :id'
        );
        $upd->execute([
            'category_id' => $categoryId,
            'title'       => $title,
            'slug'        => $slug,
            'description' => $description,
            'content'     => $content,
            'image'       => $image,
            'status'      => $status,
            'id'          => $id,
        ]);
        log_activity('information_update', $title);
        set_flash('success', 'تم تحديث المعلومة بنجاح.');
        redirect(base_url('admin/information/index.php'));
    }

    $info = array_merge($info, compact('title', 'description', 'content', 'categoryId', 'status', 'image'));
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:860px">
  <div class="admin-panel__head"><h2>تعديل المعلومة</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/information/edit.php?id=' . $id)) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <div class="form-group">
      <label for="title">العنوان</label>
      <input class="form-control" type="text" id="title" name="title" required value="<?= e($info['title']) ?>">
    </div>
    <div class="form-group">
      <label for="description">وصف مختصر</label>
      <textarea class="form-control" id="description" name="description"><?= e($info['description']) ?></textarea>
    </div>
    <div class="form-group">
      <label for="content">المحتوى</label>
      <textarea class="form-control" id="content" name="content" style="min-height:220px" required><?= e($info['content']) ?></textarea>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label for="category_id">التصنيف</label>
        <select class="form-control" id="category_id" name="category_id">
          <option value="">بدون تصنيف</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= (int) $info['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="status">الحالة</label>
        <select class="form-control" id="status" name="status">
          <option value="published" <?= $info['status'] === 'published' ? 'selected' : '' ?>>منشور</option>
          <option value="draft" <?= $info['status'] === 'draft' ? 'selected' : '' ?>>مسودة</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label for="image">الصورة</label>
      <?php if ($info['image']): ?>
        <img src="<?= e(base_url($info['image'])) ?>" alt="" style="max-width:180px;border-radius:8px;margin-bottom:10px">
      <?php endif; ?>
      <input class="form-control" type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" data-filename-target="img-filename">
      <p class="form-hint" id="img-filename">اترك الحقل فارغًا للإبقاء على الصورة الحالية</p>
    </div>
    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
    <a href="<?= e(base_url('admin/information/index.php')) ?>" class="btn btn-outline">إلغاء</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
