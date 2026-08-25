<?php
require_once __DIR__ . '/includes/guard.php';

$pageTitle = 'لوحة المعلومات';

$counts = [
    'articles'    => (int) db()->query('SELECT COUNT(*) c FROM articles')->fetch()['c'],
    'information' => (int) db()->query('SELECT COUNT(*) c FROM information')->fetch()['c'],
    'files'       => (int) db()->query('SELECT COUNT(*) c FROM files')->fetch()['c'],
    'categories'  => (int) db()->query('SELECT COUNT(*) c FROM categories')->fetch()['c'],
    'downloads'   => (int) db()->query('SELECT COUNT(*) c FROM downloads')->fetch()['c'],
    'views'       => (int) db()->query('SELECT COALESCE(SUM(views),0) c FROM articles')->fetch()['c'],
];

$recentArticles = db()->query('SELECT id, title, status, created_at FROM articles ORDER BY created_at DESC LIMIT 5')->fetchAll();

$topArticles = db()->query('SELECT title, views FROM articles ORDER BY views DESC LIMIT 5')->fetchAll();
$maxViews    = $topArticles ? max(array_column($topArticles, 'views')) : 1;
$maxViews    = $maxViews ?: 1;

require __DIR__ . '/includes/header.php';
?>
<div class="stat-cards">
  <div class="card"><div class="card__value"><?= $counts['articles'] ?></div><div class="card__label">المقالات</div></div>
  <div class="card"><div class="card__value"><?= $counts['information'] ?></div><div class="card__label">المعلومات</div></div>
  <div class="card"><div class="card__value"><?= $counts['files'] ?></div><div class="card__label">الملفات</div></div>
  <div class="card"><div class="card__value"><?= $counts['categories'] ?></div><div class="card__label">التصنيفات</div></div>
  <div class="card"><div class="card__value"><?= $counts['downloads'] ?></div><div class="card__label">التحميلات</div></div>
  <div class="card"><div class="card__value"><?= $counts['views'] ?></div><div class="card__label">المشاهدات</div></div>
</div>

<div class="admin-panel">
  <div class="admin-panel__head"><h2>أكثر المقالات مشاهدة</h2></div>
  <?php if ($topArticles): ?>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($topArticles as $ta): ?>
        <div>
          <div style="display:flex;justify-content:space-between;font-size:14px;margin-bottom:6px">
            <span><?= e($ta['title']) ?></span><span><?= (int) $ta['views'] ?></span>
          </div>
          <div style="background:var(--background);border-radius:999px;height:8px;overflow:hidden">
            <div style="background:var(--primary);height:100%;width:<?= round(($ta['views'] / $maxViews) * 100) ?>%"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">لا توجد بيانات كافية بعد.</div>
  <?php endif; ?>
</div>

<div class="admin-panel">
  <div class="admin-panel__head">
    <h2>أحدث المقالات</h2>
    <a href="<?= e(base_url('admin/articles/index.php')) ?>" class="btn btn-outline btn-sm">إدارة المقالات</a>
  </div>
  <?php if ($recentArticles): ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>العنوان</th><th>الحالة</th><th>التاريخ</th></tr></thead>
        <tbody>
        <?php foreach ($recentArticles as $a): ?>
          <tr>
            <td><?= e($a['title']) ?></td>
            <td><span class="status-pill status-pill--<?= $a['status'] === 'published' ? 'active' : 'inactive' ?>"><?= $a['status'] === 'published' ? 'منشور' : 'مسودة' ?></span></td>
            <td><?= e(format_date($a['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="empty-state">لا توجد مقالات بعد. <a href="<?= e(base_url('admin/articles/create.php')) ?>">أضف أول مقال</a></div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
