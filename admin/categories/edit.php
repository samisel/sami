<?php
require_once __DIR__ . '/../includes/guard.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

$stmt = db()->prepare('SELECT * FROM categories WHERE id = :id');
$stmt->execute(['id' => $id]);
$category = $stmt->fetch();

if (!$category) {
    set_flash('error', 'التصنيف غير موجود.');
    redirect(base_url('admin/categories/index.php'));
}

$pageTitle = 'تعديل تصنيف';
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status      = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

    if ($name === '' || mb_strlen($name) > 120) {
        $errors[] = 'يرجى إدخال اسم صحيح للتصنيف.';
    }

    if (!$errors) {
        $slug = unique_slug('categories', $name, $id);
        $upd  = db()->prepare('UPDATE categories SET name = :name, slug = :slug, description = :description, status = :status WHERE id = :id');
        $upd->execute(['name' => $name, 'slug' => $slug, 'description' => $description, 'status' => $status, 'id' => $id]);
        log_activity('category_update', $name);
        set_flash('success', 'تم تحديث التصنيف بنجاح.');
        redirect(base_url('admin/categories/index.php'));
    }
    $category = array_merge($category, compact('name', 'description', 'status'));
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:640px">
  <div class="admin-panel__head"><h2>تعديل التصنيف</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/categories/edit.php?id=' . $id)) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <div class="form-group">
      <label for="name">اسم التصنيف</label>
      <input class="form-control" type="text" id="name" name="name" required value="<?= e($category['name']) ?>">
    </div>
    <div class="form-group">
      <label for="description">الوصف</label>
      <textarea class="form-control" id="description" name="description"><?= e($category['description']) ?></textarea>
    </div>
    <div class="form-group">
      <label for="status">الحالة</label>
      <select class="form-control" id="status" name="status">
        <option value="active" <?= $category['status'] === 'active' ? 'selected' : '' ?>>نشط</option>
        <option value="inactive" <?= $category['status'] === 'inactive' ? 'selected' : '' ?>>غير نشط</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
    <a href="<?= e(base_url('admin/categories/index.php')) ?>" class="btn btn-outline">إلغاء</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
