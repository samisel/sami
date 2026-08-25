<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle = 'الأسئلة الشائعة';
$faqs      = db()->query('SELECT * FROM faq ORDER BY sort_order ASC, id ASC')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
  <div class="admin-panel__head">
    <h2>كل الأسئلة (<?= count($faqs) ?>)</h2>
    <a href="<?= e(base_url('admin/faq/create.php')) ?>" class="btn btn-primary btn-sm">إضافة سؤال</a>
  </div>

  <?php if ($faqs): ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>السؤال</th><th>الترتيب</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
        <?php foreach ($faqs as $faq): ?>
          <tr>
            <td><?= e(mb_substr($faq['question'], 0, 60)) ?></td>
            <td><?= (int) $faq['sort_order'] ?></td>
            <td><span class="status-pill status-pill--<?= $faq['status'] ?>"><?= $faq['status'] === 'active' ? 'نشط' : 'غير نشط' ?></span></td>
            <td class="table-actions">
              <a class="btn btn-outline btn-sm" href="<?= e(base_url('admin/faq/edit.php?id=' . $faq['id'])) ?>">تعديل</a>
              <form method="post" action="<?= e(base_url('admin/faq/delete.php')) ?>" data-confirm="هل تريد حذف هذا السؤال؟">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $faq['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">حذف</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="empty-state">لا توجد أسئلة بعد.</div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
