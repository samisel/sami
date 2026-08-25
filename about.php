<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'عن المنصة | ' . get_setting('site_name');
$pageDescription = get_setting('site_description', '');

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero container">
  <nav class="breadcrumbs"><a href="<?= e(base_url('index.php')) ?>">الرئيسية</a><span aria-hidden="true">/</span><span>عن المنصة</span></nav>
  <h1>عن هرتز Knowledge Base</h1>
  <p><?= e(get_setting('site_description', '')) ?></p>
</section>

<section class="section" style="padding-top:0">
  <div class="container article-body">
    <p>
      تأسست منصة <?= e(get_setting('site_name', 'هرتز')) ?> بهدف تجميع المعرفة والمعلومات والملفات المهمة في مكان واحد
      يسهل الوصول إليه، مع تصميم حديث وتجربة استخدام مريحة تدعم اللغة العربية بالكامل.
    </p>
    <p>
      تضم المنصة مقالات متخصصة، معلومات محدثة باستمرار، مركز ملفات للتنزيل المباشر، وقسم أسئلة شائعة يجيب
      عن أكثر الاستفسارات تكرارًا، إلى جانب خاصية بحث شاملة تغطي جميع أقسام المحتوى.
    </p>
  </div>
</section>

<section class="section section--muted">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-card"><div class="stat-card__value">100%</div><div class="stat-card__label">عربي RTL</div></div>
      <div class="stat-card"><div class="stat-card__value">24/7</div><div class="stat-card__label">متاح دائمًا</div></div>
      <div class="stat-card"><div class="stat-card__value">آمن</div><div class="stat-card__label">حماية بيانات</div></div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
