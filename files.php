<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'مركز الملفات | ' . get_setting('site_name');
$pageDescription = 'تصفح وحمّل الملفات والموارد المتاحة في قاعدة المعرفة.';

$categoryId = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$perPage    = 10;
$pg         = paginate_params($perPage);

$where  = ["status = 'active'"];
$params = [];
if ($categoryId > 0) {
    $where[]                = 'category_id = :category_id';
    $params['category_id'] = $categoryId;
}
$whereSql = implode(' AND ', $where);

$totalStmt = db()->prepare("SELECT COUNT(*) c FROM files WHERE {$whereSql}");
$totalStmt->execute($params);
$total = (int) $totalStmt->fetch()['c'];

$stmt = db()->prepare("SELECT * FROM files WHERE {$whereSql} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
foreach ($params as $k => $v) {
    $stmt->bindValue(':' . $k, $v);
}
$stmt->bindValue(':limit', $pg['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$files = $stmt->fetchAll();

$categories = get_categories();

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero container">
  <nav class="breadcrumbs"><a href="<?= e(base_url('index.php')) ?>">الرئيسية</a><span aria-hidden="true">/</span><span>مركز الملفات</span></nav>
  <h1>مركز الملفات</h1>
  <p>مستندات وموارد قابلة للتحميل المباشر.</p>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="chip-list" style="margin-bottom:36px">
      <a class="chip<?= $categoryId === 0 ? ' is-active' : '' ?>" href="<?= e(base_url('files.php')) ?>">الكل</a>
      <?php foreach ($categories as $cat): ?>
        <a class="chip" href="<?= e(base_url('files.php?category=' . $cat['id'])) ?>"><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if ($files): ?>
      <div style="display:flex;flex-direction:column;gap:16px">
        <?php foreach ($files as $file): ?>
          <div class="file-row" id="file-<?= (int) $file['id'] ?>">
            <div class="file-row__icon"><?= e(strtoupper($file['file_type'])) ?></div>
            <div class="file-row__info">
              <div class="file-row__title"><?= e($file['title']) ?></div>
              <?php if ($file['description']): ?><p style="margin:4px 0"><?= e($file['description']) ?></p><?php endif; ?>
              <div class="file-row__meta">
                <span class="badge badge--muted"><?= e(get_category_name($file['category_id'])) ?></span>
                <span><?= e(format_file_size((int) $file['file_size'])) ?></span>
                <span><?= (int) $file['downloads'] ?> تحميل</span>
                <span><?= e(format_date($file['created_at'])) ?></span>
              </div>
            </div>
            <a class="btn btn-primary btn-sm" href="<?= e(base_url('download.php?id=' . $file['id'])) ?>">تحميل</a>
          </div>
        <?php endforeach; ?>
      </div>
      <?= render_pagination($total, $pg['per_page'], $pg['page'], 'files.php' . ($categoryId ? '?category=' . $categoryId : '')) ?>
    <?php else: ?>
      <div class="empty-state"><p>لا توجد ملفات متاحة حاليًا ضمن هذا التصنيف.</p></div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
