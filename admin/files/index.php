<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle = 'الملفات';

$q      = trim($_GET['q'] ?? '');
$pg     = paginate_params(10);
$where  = '1=1';
$params = [];
if ($q !== '') {
    $where       .= ' AND title LIKE :q';
    $params['q']  = '%' . $q . '%';
}

$total = db()->prepare("SELECT COUNT(*) c FROM files WHERE {$where}");
$total->execute($params);
$total = (int) $total->fetch()['c'];

$stmt = db()->prepare("SELECT * FROM files WHERE {$where} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
foreach ($params as $k => $v) { $stmt->bindValue(':' . $k, $v); }
$stmt->bindValue(':limit', $pg['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$files = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
  <div class="admin-panel__head">
    <h2>كل الملفات (<?= $total ?>)</h2>
    <a href="<?= e(base_url('admin/files/upload.php')) ?>" class="btn btn-primary btn-sm">رفع ملف جديد</a>
  </div>

  <form method="get" style="margin-bottom:18px;max-width:320px">
    <input class="form-control" type="search" name="q" placeholder="بحث بالاسم..." value="<?= e($q) ?>">
  </form>

  <?php if ($files): ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>الاسم</th><th>النوع</th><th>الحجم</th><th>التصنيف</th><th>التحميلات</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
        <?php foreach ($files as $file): ?>
          <tr>
            <td><?= e($file['title']) ?></td>
            <td><?= e(strtoupper($file['file_type'])) ?></td>
            <td><?= e(format_file_size((int) $file['file_size'])) ?></td>
            <td><?= e(get_category_name($file['category_id'])) ?></td>
            <td><?= (int) $file['downloads'] ?></td>
            <td><span class="status-pill status-pill--<?= $file['status'] ?>"><?= $file['status'] === 'active' ? 'نشط' : 'غير نشط' ?></span></td>
            <td class="table-actions">
              <a class="btn btn-outline btn-sm" href="<?= e(base_url('admin/files/edit.php?id=' . $file['id'])) ?>">تعديل</a>
              <form method="post" action="<?= e(base_url('admin/files/delete.php')) ?>" data-confirm="هل تريد حذف هذا الملف؟">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $file['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">حذف</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?= render_pagination($total, $pg['per_page'], $pg['page'], 'index.php' . ($q !== '' ? '?q=' . urlencode($q) : '')) ?>
  <?php else: ?>
    <div class="empty-state">لا توجد ملفات مطابقة.</div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
