<?php
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = db()->prepare("SELECT * FROM articles WHERE id = :id AND status = 'published' LIMIT 1");
$stmt->execute(['id' => $id]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    $pageTitle = 'المقال غير موجود | ' . get_setting('site_name');
    require __DIR__ . '/includes/header.php';
    echo '<div class="container section"><div class="empty-state"><h1>المقال غير موجود</h1><p>ربما تم حذف هذا المقال أو أن الرابط غير صحيح.</p><a class="btn btn-primary" href="' . e(base_url('articles.php')) . '">العودة إلى قاعدة المعرفة</a></div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// زيادة عداد المشاهدات (مرة واحدة لكل جلسة)
if (empty($_SESSION['viewed_articles'][$id])) {
    db()->prepare('UPDATE articles SET views = views + 1 WHERE id = :id')->execute(['id' => $id]);
    $article['views']++;
    $_SESSION['viewed_articles'][$id] = true;
}

$pageTitle       = $article['title'] . ' | ' . get_setting('site_name');
$pageDescription = excerpt_text($article['excerpt'] ?: $article['content'], 30);

$relatedStmt = db()->prepare(
    "SELECT * FROM articles WHERE category_id <=> :cat AND id != :id AND status = 'published' ORDER BY created_at DESC LIMIT 3"
);
$relatedStmt->execute(['cat' => $article['category_id'], 'id' => $id]);
$related = $relatedStmt->fetchAll();

$relatedFilesStmt = db()->prepare(
    "SELECT * FROM files WHERE category_id <=> :cat AND status = 'active' ORDER BY created_at DESC LIMIT 4"
);
$relatedFilesStmt->execute(['cat' => $article['category_id']]);
$relatedFiles = $relatedFilesStmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container article-body">
    <nav class="breadcrumbs">
      <a href="<?= e(base_url('index.php')) ?>">الرئيسية</a><span aria-hidden="true">/</span>
      <a href="<?= e(base_url('articles.php')) ?>">قاعدة المعرفة</a><span aria-hidden="true">/</span>
      <span><?= e($article['title']) ?></span>
    </nav>

    <h1><?= e($article['title']) ?></h1>
    <div class="article-meta">
      <span class="badge badge--muted"><?= e(get_category_name($article['category_id'])) ?></span>
      <?php if ($article['author']): ?><span>بواسطة <?= e($article['author']) ?></span><?php endif; ?>
      <span>نُشر في <?= e(format_date($article['created_at'])) ?></span>
      <span><?= (int) $article['views'] ?> مشاهدة</span>
    </div>

    <?php if ($article['cover_image']): ?>
      <img class="cover" style="aspect-ratio:21/9" src="<?= e(base_url($article['cover_image'])) ?>" alt="<?= e($article['title']) ?>">
    <?php endif; ?>

    <div class="article-body__content">
      <?= $article['content'] // محتوى منسّق يُدار من لوحة التحكم فقط ?>
    </div>

    <?php if ($relatedFiles): ?>
      <h3 style="margin-top:40px">ملفات ذات صلة</h3>
      <div class="grid grid--2">
        <?php foreach ($relatedFiles as $file): ?>
          <div class="file-row">
            <div class="file-row__icon"><?= e(strtoupper($file['file_type'])) ?></div>
            <div class="file-row__info">
              <div class="file-row__title"><?= e($file['title']) ?></div>
              <div class="file-row__meta"><span><?= e(format_file_size((int) $file['file_size'])) ?></span></div>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= e(base_url('files.php#file-' . $file['id'])) ?>">عرض</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php if ($related): ?>
<section class="section section--muted">
  <div class="container">
    <div class="section__head"><h2 class="section__title">مقالات ذات صلة</h2></div>
    <div class="grid">
      <?php foreach ($related as $r): ?>
        <article class="card">
          <h3 class="card__title"><a href="<?= e(base_url('article.php?id=' . $r['id'])) ?>"><?= e($r['title']) ?></a></h3>
          <p><?= e(excerpt_text($r['excerpt'] ?: $r['content'], 16)) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<script type="application/ld+json">
<?= json_encode([
    '@context'      => 'https://schema.org',
    '@type'         => 'Article',
    'headline'      => $article['title'],
    'datePublished' => date('c', strtotime($article['created_at'])),
    'dateModified'  => date('c', strtotime($article['updated_at'])),
    'author'        => ['@type' => 'Person', 'name' => $article['author'] ?: get_setting('site_name')],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
