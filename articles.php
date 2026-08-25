<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'قاعدة المعرفة - المقالات | ' . get_setting('site_name');
$pageDescription = 'تصفح جميع المقالات المتوفرة في قاعدة المعرفة.';

$categoryId = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$perPage    = 9;
$pg         = paginate_params($perPage);

$where  = ["status = 'published'"];
$params = [];
if ($categoryId > 0) {
    $where[]             = 'category_id = :category_id';
    $params['category_id'] = $categoryId;
}
$whereSql = implode(' AND ', $where);

$totalStmt = db()->prepare("SELECT COUNT(*) c FROM articles WHERE {$whereSql}");
$totalStmt->execute($params);
$total = (int) $totalStmt->fetch()['c'];

$sql  = "SELECT * FROM articles WHERE {$whereSql} ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = db()->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue(':' . $k, $v);
}
$stmt->bindValue(':limit', $pg['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pg['offset'], PDO::PARAM_INT);
$stmt->execute();
$articles = $stmt->fetchAll();

$categories = get_categories();

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero container">
  <nav class="breadcrumbs"><a href="<?= e(base_url('index.php')) ?>">الرئيسية</a><span aria-hidden="true">/</span><span>قاعدة المعرفة</span></nav>
  <h1>قاعدة المعرفة</h1>
  <p>مجموعة من المقالات المنظمة لمساعدتك في الوصول إلى المعلومة بسرعة.</p>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="chip-list" style="margin-bottom:36px">
      <a class="chip<?= $categoryId === 0 ? ' is-active' : '' ?>" href="<?= e(base_url('articles.php')) ?>">الكل</a>
      <?php foreach ($categories as $cat): ?>
        <a class="chip" href="<?= e(base_url('articles.php?category=' . $cat['id'])) ?>"><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if ($articles): ?>
      <div class="grid">
        <?php foreach ($articles as $article): ?>
          <article class="card">
            <?php if ($article['cover_image']): ?>
              <img class="cover" src="<?= e(base_url($article['cover_image'])) ?>" alt="<?= e($article['title']) ?>" loading="lazy">
            <?php endif; ?>
            <?php if ($article['is_featured']): ?><span class="badge">مميز</span><?php endif; ?>
            <h3 class="card__title" style="margin-top:10px"><a href="<?= e(base_url('article.php?id=' . $article['id'])) ?>"><?= e($article['title']) ?></a></h3>
            <p><?= e(excerpt_text($article['excerpt'] ?: $article['content'], 20)) ?></p>
            <div class="card__meta">
              <span class="badge badge--muted"><?= e(get_category_name($article['category_id'])) ?></span>
              <span><?= e(format_date($article['created_at'])) ?></span>
              <span><?= (int) $article['views'] ?> مشاهدة</span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?= render_pagination($total, $pg['per_page'], $pg['page'], 'articles.php' . ($categoryId ? '?category=' . $categoryId : '')) ?>
    <?php else: ?>
      <div class="empty-state"><p>لا توجد مقالات متاحة حاليًا ضمن هذا التصنيف.</p></div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
