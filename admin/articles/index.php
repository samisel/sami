<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle = 'المقالات';

$q      = trim($_GET['q'] ?? '');
$pg     = paginate_params(10);
$where  = '1=1';
$params = [];
if ($q !== '') {
    $where            .= ' AND title LIKE :q';
    $params['q']       = '%' . $q . '%';
}

$total = db()->prepare("SELECT COUNT(*) c FROM articles WHERE {$where}");
$total->execute($params);
$total = (int) $total->fetch()['c'];

$stmt = db()->prepare("SELECT * FROM articles WHERE {$where} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
foreach ($params as $k => $v) { $stmt->bindValue(':' . $k, $v); }
$stmt->bindValue(':limit', $pg['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$articles = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
  <div class="admin-panel__head">
    <h2>كل المقالات (<?= $total ?>)</h2>
    <a href="<?= e(base_url('admin/articles/create.php')) ?>" class="btn btn-primary btn-sm">إضافة مقال</a>
  </div>

  <form method="get" style="margin-bottom:18px;max-width:320px">
    <input class="form-control" type="search" name="q" placeholder="بحث بالعنوان..." value="<?= e($q) ?>">
  </form>

  <?php if ($articles): ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>العنوان</th><th>التصنيف</th><th>مميز</th><th>الحالة</th><th>المشاهدات</th><th>التاريخ</th><th>إجراءات</th></tr></thead>
        <tbody>
        <?php foreach ($articles as $article): ?>
          <tr>
            <td><?= e($article['title']) ?></td>
            <td><?= e(get_category_name($article['category_id'])) ?></td>
            <td><?= $article['is_featured'] ? '⭐' : '—' ?></td>
            <td><span class="status-pill status-pill--<?= $article['status'] === 'published' ? 'active' : 'inactive' ?>"><?= $article['status'] === 'published' ? 'منشور' : 'مسودة' ?></span></td>
            <td><?= (int) $article['views'] ?></td>
            <td><?= e(format_date($article['created_at'])) ?></td>
            <td class="table-actions">
              <a class="btn btn-outline btn-sm" href="<?= e(base_url('article.php?id=' . $article['id'])) ?>" target="_blank">عرض</a>
              <a class="btn btn-outline btn-sm" href="<?= e(base_url('admin/articles/edit.php?id=' . $article['id'])) ?>">تعديل</a>
              <form method="post" action="<?= e(base_url('admin/articles/delete.php')) ?>" data-confirm="هل تريد حذف هذا المقال؟">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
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
    <div class="empty-state">لا توجد مقالات مطابقة.</div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
