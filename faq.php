<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'الأسئلة الشائعة | ' . get_setting('site_name');
$pageDescription = 'إجابات على أكثر الأسئلة شيوعًا حول قاعدة المعرفة.';

$faqs = db()->query("SELECT * FROM faq WHERE status = 'active' ORDER BY sort_order ASC, id ASC")->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero container">
  <nav class="breadcrumbs"><a href="<?= e(base_url('index.php')) ?>">الرئيسية</a><span aria-hidden="true">/</span><span>الأسئلة الشائعة</span></nav>
  <h1>الأسئلة الشائعة</h1>
  <p>إجابات سريعة على أكثر الاستفسارات تكرارًا.</p>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <?php if ($faqs): ?>
      <div class="accordion">
        <?php foreach ($faqs as $i => $faq): ?>
          <div class="accordion-item<?= $i === 0 ? ' is-open' : '' ?>">
            <button type="button" class="accordion-item__q" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($faq['question']) ?></button>
            <div class="accordion-item__a"<?= $i === 0 ? ' style="max-height:600px"' : '' ?>><p><?= e($faq['answer']) ?></p></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state"><p>لا توجد أسئلة شائعة حاليًا.</p></div>
    <?php endif; ?>
  </div>
</section>

<script type="application/ld+json">
<?= json_encode([
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(function ($f) {
        return [
            '@type'          => 'Question',
            'name'           => $f['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
        ];
    }, $faqs),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
