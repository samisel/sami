<?php
require_once __DIR__ . '/includes/functions.php';

$q               = trim($_GET['q'] ?? '');
$pageTitle       = ($q !== '' ? 'نتائج البحث عن: ' . $q : 'البحث') . ' | ' . get_setting('site_name');
$pageDescription = 'ابحث في المقالات والمعلومات والملفات داخل قاعدة المعرفة.';

$results = [];

if ($q !== '') {
    $like = '%' . $q . '%';

    $articlesStmt = db()->prepare(
        "SELECT id, title, excerpt, content, category_id, updated_at, 'article' AS type
         FROM articles WHERE status = 'published' AND (title LIKE :q1 OR excerpt LIKE :q2 OR content LIKE :q3)
         ORDER BY created_at DESC LIMIT 20"
    );
    $articlesStmt->execute(['q1' => $like, 'q2' => $like, 'q3' => $like]);
    $results = array_merge($results, $articlesStmt->fetchAll());

    $infoStmt = db()->prepare(
        "SELECT id, title, description AS excerpt, content, category_id, updated_at, 'information' AS type
         FROM information WHERE status = 'published' AND (title LIKE :q1 OR description LIKE :q2 OR content LIKE :q3)
         ORDER BY created_at DESC LIMIT 20"
    );
    $infoStmt->execute(['q1' => $like, 'q2' => $like, 'q3' => $like]);
    $results = array_merge($results, $infoStmt->fetchAll());

    $filesStmt = db()->prepare(
        "SELECT id, title, description AS excerpt, description AS content, category_id, created_at AS updated_at, 'file' AS type
         FROM files WHERE status = 'active' AND (title LIKE :q1 OR description LIKE :q2)
         ORDER BY created_at DESC LIMIT 20"
    );
    $filesStmt->execute(['q1' => $like, 'q2' => $like]);
    $results = array_merge($results, $filesStmt->fetchAll());

    usort($results, fn($a, $b) => strtotime($b['updated_at']) <=> strtotime($a['updated_at']));
}

$typeLabels = ['article' => 'مقال', 'information' => 'معلومة', 'file' => 'ملف'];
$typeUrls   = ['article' => 'article.php?id=', 'information' => 'information.php?id=', 'file' => 'files.php#file-'];

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero container">
  <h1>البحث في قاعدة المعرفة</h1>
  <form action="<?= e(base_url('search.php')) ?>" method="get" class="search-page__form" style="max-width:600px;margin:24px auto 0" role="search">
    <div style="display:flex;gap:10px">
      <input type="search" name="q" class="form-control" placeholder="ابحث في قاعدة المعرفة..." value="<?= e($q) ?>" autofocus>
      <button type="submit" class="btn btn-primary">بحث</button>
    </div>
  </form>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <?php if ($q === ''): ?>
      <div class="empty-state" data-search-empty><p>اكتب كلمة للبحث في المقالات والمعلومات والملفات.</p></div>
    <?php elseif ($results): ?>
      <p class="text-center" style="margin-bottom:24px">تم العثور على <?= count($results) ?> نتيجة لـ "<?= e($q) ?>"</p>
      <div class="grid">
        <?php foreach ($results as $r): ?>
          <article class="card">
            <span class="badge"><?= e($typeLabels[$r['type']]) ?></span>
            <h3 class="card__title" style="margin-top:10px"><a href="<?= e(base_url($typeUrls[$r['type']] . $r['id'])) ?>"><?= e($r['title']) ?></a></h3>
            <p><?= e(excerpt_text($r['excerpt'] ?: $r['content'], 20)) ?></p>
            <div class="card__meta">
              <span class="badge badge--muted"><?= e(get_category_name($r['category_id'])) ?></span>
              <span><?= e(format_date($r['updated_at'])) ?></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state" data-search-empty><p>لم يتم العثور على نتائج مطابقة لـ "<?= e($q) ?>".</p></div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
