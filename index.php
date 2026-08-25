<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = get_setting('seo_title', get_setting('site_name', 'هرتز Knowledge Base'));
$pageDescription = get_setting('seo_description', '');

$categories = get_categories();

$latestArticles = db()->query(
    "SELECT * FROM articles WHERE status = 'published' ORDER BY created_at DESC LIMIT 3"
)->fetchAll();

$featuredArticles = db()->query(
    "SELECT * FROM articles WHERE status = 'published' AND is_featured = 1 ORDER BY created_at DESC LIMIT 3"
)->fetchAll();

$latestInformation = db()->query(
    "SELECT * FROM information WHERE status = 'published' ORDER BY created_at DESC LIMIT 3"
)->fetchAll();

$latestFiles = db()->query(
    "SELECT * FROM files WHERE status = 'active' ORDER BY created_at DESC LIMIT 4"
)->fetchAll();

$faqs = db()->query(
    "SELECT * FROM faq WHERE status = 'active' ORDER BY sort_order ASC LIMIT 6"
)->fetchAll();

$stats = [
    'articles'    => (int) db()->query("SELECT COUNT(*) c FROM articles WHERE status='published'")->fetch()['c'],
    'information' => (int) db()->query("SELECT COUNT(*) c FROM information WHERE status='published'")->fetch()['c'],
    'files'       => (int) db()->query("SELECT COUNT(*) c FROM files WHERE status='active'")->fetch()['c'],
    'downloads'   => (int) db()->query("SELECT COUNT(*) c FROM downloads")->fetch()['c'],
];

require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="hero">
  <span class="hero__shape hero__shape--1"></span>
  <span class="hero__shape hero__shape--2"></span>
  <span class="hero__shape hero__shape--3"></span>
  <div class="container hero__content">
    <span class="hero__eyebrow">هرتز Knowledge Base</span>
    <h1 class="hero__title">معرفتك في مكان واحد</h1>
    <p class="hero__desc">قاعدة معرفة منظمة للوصول إلى المعلومات والموارد والملفات بسهولة.</p>
    <div class="hero__actions">
      <a href="<?= e(base_url('articles.php')) ?>" class="btn btn-primary">استكشف قاعدة المعرفة</a>
      <a href="<?= e(base_url('files.php')) ?>" class="btn btn-outline">تصفح الملفات</a>
    </div>
  </div>
</section>

<!-- نبذة -->
<section class="section reveal">
  <div class="container section__head">
    <span class="section__eyebrow">من نحن</span>
    <h2 class="section__title">نبذة عن قاعدة المعرفة</h2>
    <p><?= e(get_setting('site_description', 'منصة عربية حديثة تجمع المقالات والمعلومات والملفات في مكان واحد لتسهيل الوصول إلى المعرفة.')) ?></p>
  </div>
</section>

<!-- التصنيفات -->
<?php if ($categories): ?>
<section class="section section--muted reveal">
  <div class="container">
    <div class="section__head">
      <span class="section__eyebrow">تصفح حسب الموضوع</span>
      <h2 class="section__title">التصنيفات</h2>
    </div>
    <div class="chip-list" style="justify-content:center">
      <?php foreach ($categories as $cat): ?>
        <a class="chip" href="<?= e(base_url('articles.php?category=' . $cat['id'])) ?>"><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- أحدث المقالات -->
<?php if ($latestArticles): ?>
<section class="section reveal">
  <div class="container">
    <div class="section__head">
      <span class="section__eyebrow">جديدنا</span>
      <h2 class="section__title">أحدث المقالات</h2>
    </div>
    <div class="grid">
      <?php foreach ($latestArticles as $article): ?>
        <article class="card">
          <span class="card__icon">مقال</span>
          <h3 class="card__title"><a href="<?= e(base_url('article.php?id=' . $article['id'])) ?>"><?= e($article['title']) ?></a></h3>
          <p><?= e(excerpt_text($article['excerpt'] ?: $article['content'], 18)) ?></p>
          <div class="card__meta">
            <span class="badge badge--muted"><?= e(get_category_name($article['category_id'])) ?></span>
            <span><?= e(format_date($article['created_at'])) ?></span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- أحدث المعلومات -->
<?php if ($latestInformation): ?>
<section class="section section--muted reveal">
  <div class="container">
    <div class="section__head">
      <span class="section__eyebrow">تحديثات</span>
      <h2 class="section__title">أحدث المعلومات</h2>
    </div>
    <div class="grid">
      <?php foreach ($latestInformation as $info): ?>
        <article class="card">
          <span class="card__icon">معلومة</span>
          <h3 class="card__title"><a href="<?= e(base_url('information.php?id=' . $info['id'])) ?>"><?= e($info['title']) ?></a></h3>
          <p><?= e(excerpt_text($info['description'] ?: $info['content'], 18)) ?></p>
          <div class="card__meta">
            <span class="badge badge--muted"><?= e(get_category_name($info['category_id'])) ?></span>
            <span><?= e(format_date($info['created_at'])) ?></span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- مركز الملفات -->
<?php if ($latestFiles): ?>
<section class="section reveal">
  <div class="container">
    <div class="section__head">
      <span class="section__eyebrow">تنزيلات</span>
      <h2 class="section__title">مركز الملفات</h2>
    </div>
    <div class="grid grid--2">
      <?php foreach ($latestFiles as $file): ?>
        <div class="file-row">
          <div class="file-row__icon"><?= e(strtoupper($file['file_type'])) ?></div>
          <div class="file-row__info">
            <div class="file-row__title"><?= e($file['title']) ?></div>
            <div class="file-row__meta">
              <span><?= e(format_file_size((int) $file['file_size'])) ?></span>
              <span><?= (int) $file['downloads'] ?> تحميل</span>
            </div>
          </div>
          <a class="btn btn-outline btn-sm" href="<?= e(base_url('files.php#file-' . $file['id'])) ?>">عرض</a>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:32px">
      <a href="<?= e(base_url('files.php')) ?>" class="btn btn-primary">كل الملفات</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- الإحصائيات -->
<section class="section section--muted reveal">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-card"><div class="stat-card__value"><?= $stats['articles'] ?></div><div class="stat-card__label">مقال</div></div>
      <div class="stat-card"><div class="stat-card__value"><?= $stats['information'] ?></div><div class="stat-card__label">معلومة</div></div>
      <div class="stat-card"><div class="stat-card__value"><?= $stats['files'] ?></div><div class="stat-card__label">ملف</div></div>
      <div class="stat-card"><div class="stat-card__value"><?= $stats['downloads'] ?></div><div class="stat-card__label">تحميل</div></div>
    </div>
  </div>
</section>

<!-- المقالات المميزة -->
<?php if ($featuredArticles): ?>
<section class="section reveal">
  <div class="container">
    <div class="section__head">
      <span class="section__eyebrow">مختارات</span>
      <h2 class="section__title">المقالات المميزة</h2>
    </div>
    <div class="grid">
      <?php foreach ($featuredArticles as $article): ?>
        <article class="card">
          <span class="badge">مميز</span>
          <h3 class="card__title" style="margin-top:12px"><a href="<?= e(base_url('article.php?id=' . $article['id'])) ?>"><?= e($article['title']) ?></a></h3>
          <p><?= e(excerpt_text($article['excerpt'] ?: $article['content'], 18)) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FAQ -->
<?php if ($faqs): ?>
<section class="section section--muted reveal">
  <div class="container">
    <div class="section__head">
      <span class="section__eyebrow">مساعدة</span>
      <h2 class="section__title">الأسئلة الشائعة</h2>
    </div>
    <div class="accordion">
      <?php foreach ($faqs as $i => $faq): ?>
        <div class="accordion-item<?= $i === 0 ? ' is-open' : '' ?>">
          <button type="button" class="accordion-item__q" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($faq['question']) ?></button>
          <div class="accordion-item__a"<?= $i === 0 ? ' style="max-height:400px"' : '' ?>><p><?= e($faq['answer']) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:28px">
      <a href="<?= e(base_url('faq.php')) ?>" class="btn btn-outline">كل الأسئلة</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="section reveal">
  <div class="container">
    <div class="cta">
      <h2>ابدأ استكشاف قاعدة المعرفة الآن</h2>
      <p>كل المعلومات والموارد التي تحتاجها في مكان واحد منظم وسهل الوصول.</p>
      <div class="hero__actions">
        <a href="<?= e(base_url('articles.php')) ?>" class="btn" style="background:#fff;color:var(--primary)">استكشف الآن</a>
        <a href="<?= e(base_url('contact.php')) ?>" class="btn btn-outline">تواصل معنا</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
