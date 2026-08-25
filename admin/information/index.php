<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle = 'المعلومات';

$q      = trim($_GET['q'] ?? '');
$pg     = paginate_params(10);
$where  = '1=1';
$params = [];
if ($q !== '') {
    $where       .= ' AND title LIKE :q';
    $params['q']  = '%' . $q . '%';
}

$total = db()->prepare("SELECT COUNT(*) c FROM information WHERE {$where}");
$total->execute($params);
$total = (int) $total->fetch()['c'];

$stmt = db()->prepare("SELECT * FROM information WHERE {$where} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
foreach ($params as $k => $v) { $stmt->bindValue(':' . $k, $v); }
$stmt->bindValue(':limit', $pg['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
  <div class="admin-panel__head">
    <h2>كل المعلومات (<?= $total ?>)</h2>
    <a href="<?= e(base_url('admin/information/create.php')) ?>" class="btn btn-primary btn-sm">إضافة معلومة</a>
  </div>

  <form method="get" style="margin-bottom:18px;max-width:320px">
    <input class="form-control" type="search" name="q" placeholder="بحث بالعنوان..." value="<?= e($q) ?>">
  </form>

  <?php if ($items): ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>العنوان</th><th>التصنيف</th><th>الحالة</th><th>التاريخ</th><th>إجراءات</th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= e($item['title']) ?></td>
            <td><?= e(get_category_name($item['category_id'])) ?></td>
            <td><span class="status-pill status-pill--<?= $item['status'] === 'published' ? 'active' : 'inactive' ?>"><?= $item['status'] === 'published' ? 'منشور' : 'مسودة' ?></span></td>
            <td><?= e(format_date($item['created_at'])) ?></td>
            <td class="table-actions">
              <a class="btn btn-outline btn-sm" href="<?= e(base_url('information.php?id=' . $item['id'])) ?>" target="_blank">عرض</a>
              <a class="btn btn-outline btn-sm" href="<?= e(base_url('admin/information/edit.php?id=' . $item['id'])) ?>">تعديل</a>
              <form method="post" action="<?= e(base_url('admin/information/delete.php')) ?>" data-confirm="هل تريد حذف هذه المعلومة؟">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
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
    <div class="empty-state">لا توجد معلومات مطابقة.</div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
