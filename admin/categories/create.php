<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle = 'إضافة تصنيف';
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
        $slug = unique_slug('categories', $name);
        $stmt = db()->prepare('INSERT INTO categories (name, slug, description, status) VALUES (:name, :slug, :description, :status)');
        $stmt->execute(['name' => $name, 'slug' => $slug, 'description' => $description, 'status' => $status]);
        log_activity('category_create', $name);
        set_flash('success', 'تمت إضافة التصنيف بنجاح.');
        redirect(base_url('admin/categories/index.php'));
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:640px">
  <div class="admin-panel__head"><h2>إضافة تصنيف جديد</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/categories/create.php')) ?>">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="name">اسم التصنيف</label>
      <input class="form-control" type="text" id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="description">الوصف</label>
      <textarea class="form-control" id="description" name="description"><?= e($_POST['description'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
      <label for="status">الحالة</label>
      <select class="form-control" id="status" name="status">
        <option value="active">نشط</option>
        <option value="inactive">غير نشط</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">حفظ التصنيف</button>
    <a href="<?= e(base_url('admin/categories/index.php')) ?>" class="btn btn-outline">إلغاء</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
