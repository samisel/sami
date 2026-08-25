<?php
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $stmt = db()->prepare("SELECT * FROM information WHERE id = :id AND status = 'published' LIMIT 1");
    $stmt->execute(['id' => $id]);
    $info = $stmt->fetch();

    if (!$info) {
        http_response_code(404);
    }

    $pageTitle       = $info ? $info['title'] . ' | ' . get_setting('site_name') : 'غير موجود | ' . get_setting('site_name');
    $pageDescription = $info ? excerpt_text($info['description'] ?: $info['content'], 30) : '';

    require __DIR__ . '/includes/header.php';

    if (!$info) {
        echo '<div class="container section"><div class="empty-state"><h1>المعلومة غير موجودة</h1><a class="btn btn-primary" href="' . e(base_url('information.php')) . '">العودة</a></div></div>';
        require __DIR__ . '/includes/footer.php';
        exit;
    }
    ?>
    <section class="section">
      <div class="container article-body">
        <nav class="breadcrumbs">
          <a href="<?= e(base_url('index.php')) ?>">الرئيسية</a><span aria-hidden="true">/</span>
          <a href="<?= e(base_url('information.php')) ?>">المعلومات</a><span aria-hidden="true">/</span>
          <span><?= e($info['title']) ?></span>
        </nav>
        <h1><?= e($info['title']) ?></h1>
        <div class="article-meta">
          <span class="badge badge--muted"><?= e(get_category_name($info['category_id'])) ?></span>
          <span><?= e(format_date($info['created_at'])) ?></span>
        </div>
        <?php if ($info['image']): ?>
          <img class="cover" style="aspect-ratio:21/9" src="<?= e(base_url($info['image'])) ?>" alt="<?= e($info['title']) ?>">
        <?php endif; ?>
        <div class="article-body__content"><?= $info['content'] ?></div>
      </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle       = 'المعلومات | ' . get_setting('site_name');
$pageDescription = 'تصفح المعلومات المتوفرة في قاعدة المعرفة.';

$categoryId = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$perPage    = 9;
$pg         = paginate_params($perPage);

$where  = ["status = 'published'"];
$params = [];
if ($categoryId > 0) {
    $where[]                = 'category_id = :category_id';
    $params['category_id'] = $categoryId;
}
$whereSql = implode(' AND ', $where);

$totalStmt = db()->prepare("SELECT COUNT(*) c FROM information WHERE {$whereSql}");
$totalStmt->execute($params);
$total = (int) $totalStmt->fetch()['c'];

$stmt = db()->prepare("SELECT * FROM information WHERE {$whereSql} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
foreach ($params as $k => $v) {
    $stmt->bindValue(':' . $k, $v);
}
$stmt->bindValue(':limit', $pg['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();

$categories = get_categories();

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero container">
  <nav class="breadcrumbs"><a href="<?= e(base_url('index.php')) ?>">الرئيسية</a><span aria-hidden="true">/</span><span>المعلومات</span></nav>
  <h1>المعلومات</h1>
  <p>معلومات منظمة ومحدّثة حول مختلف الجوانب التي تهمك.</p>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="chip-list" style="margin-bottom:36px">
      <a class="chip<?= $categoryId === 0 ? ' is-active' : '' ?>" href="<?= e(base_url('information.php')) ?>">الكل</a>
      <?php foreach ($categories as $cat): ?>
        <a class="chip" href="<?= e(base_url('information.php?category=' . $cat['id'])) ?>"><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if ($items): ?>
      <div class="grid">
        <?php foreach ($items as $item): ?>
          <article class="card">
            <?php if ($item['image']): ?>
              <img class="cover" src="<?= e(base_url($item['image'])) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
            <?php endif; ?>
            <h3 class="card__title"><a href="<?= e(base_url('information.php?id=' . $item['id'])) ?>"><?= e($item['title']) ?></a></h3>
            <p><?= e(excerpt_text($item['description'] ?: $item['content'], 20)) ?></p>
            <div class="card__meta">
              <span class="badge badge--muted"><?= e(get_category_name($item['category_id'])) ?></span>
              <span><?= e(format_date($item['created_at'])) ?></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?= render_pagination($total, $pg['per_page'], $pg['page'], 'information.php' . ($categoryId ? '?category=' . $categoryId : '')) ?>
    <?php else: ?>
      <div class="empty-state"><p>لا توجد معلومات متاحة حاليًا ضمن هذا التصنيف.</p></div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
