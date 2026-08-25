<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle  = 'التصنيفات';
$categories = db()->query('SELECT c.*, (SELECT COUNT(*) FROM articles a WHERE a.category_id = c.id) AS articles_count FROM categories c ORDER BY c.created_at DESC')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
  <div class="admin-panel__head">
    <h2>كل التصنيفات (<?= count($categories) ?>)</h2>
    <a href="<?= e(base_url('admin/categories/create.php')) ?>" class="btn btn-primary btn-sm">إضافة تصنيف</a>
  </div>

  <?php if ($categories): ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>الاسم</th><th>الرابط</th><th>عدد المقالات</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $cat): ?>
          <tr>
            <td><?= e($cat['name']) ?></td>
            <td dir="ltr"><?= e($cat['slug']) ?></td>
            <td><?= (int) $cat['articles_count'] ?></td>
            <td><span class="status-pill status-pill--<?= $cat['status'] ?>"><?= $cat['status'] === 'active' ? 'نشط' : 'غير نشط' ?></span></td>
            <td class="table-actions">
              <a class="btn btn-outline btn-sm" href="<?= e(base_url('admin/categories/edit.php?id=' . $cat['id'])) ?>">تعديل</a>
              <form method="post" action="<?= e(base_url('admin/categories/delete.php')) ?>" data-confirm="هل تريد حذف هذا التصنيف؟">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">حذف</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="empty-state">لا توجد تصنيفات بعد.</div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
