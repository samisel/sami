<?php
$siteName   = get_setting('site_name', 'هرتز Knowledge Base');
$siteDesc   = get_setting('site_description', '');
$siteEmail  = get_setting('site_email', '');
$sitePhone  = get_setting('site_phone', '');
$footerText = get_setting('footer_text', 'جميع الحقوق محفوظة');
$socials    = [
    'facebook'  => get_setting('social_facebook', ''),
    'twitter'   => get_setting('social_twitter', ''),
    'linkedin'  => get_setting('social_linkedin', ''),
    'instagram' => get_setting('social_instagram', ''),
];
?>
</main>

<footer class="site-footer">
  <div class="container site-footer__grid">
    <div class="footer-col">
      <div class="brand brand--footer">
        <span class="brand__mark">هرتز</span>
        <span class="brand__name"><?= e($siteName) ?></span>
      </div>
      <p class="footer-col__text"><?= e($siteDesc) ?></p>
      <?php if (array_filter($socials)): ?>
      <div class="footer-social">
        <?php foreach ($socials as $network => $url): if (!$url) continue; ?>
          <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($network) ?>"><?= e(mb_substr($network, 0, 1)) ?></a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="footer-col">
      <h3 class="footer-col__title">روابط سريعة</h3>
      <ul class="footer-col__list">
        <li><a href="<?= e(base_url('articles.php')) ?>">قاعدة المعرفة</a></li>
        <li><a href="<?= e(base_url('files.php')) ?>">مركز الملفات</a></li>
        <li><a href="<?= e(base_url('faq.php')) ?>">الأسئلة الشائعة</a></li>
        <li><a href="<?= e(base_url('about.php')) ?>">عن المنصة</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3 class="footer-col__title">تواصل معنا</h3>
      <ul class="footer-col__list">
        <?php if ($siteEmail): ?><li><a href="mailto:<?= e($siteEmail) ?>"><?= e($siteEmail) ?></a></li><?php endif; ?>
        <?php if ($sitePhone): ?><li dir="ltr"><?= e($sitePhone) ?></li><?php endif; ?>
        <li><a href="<?= e(base_url('contact.php')) ?>">نموذج تواصل</a></li>
      </ul>
    </div>
  </div>

  <div class="container site-footer__bottom">
    <p>&copy; <?= date('Y') ?> <?= e($footerText) ?></p>
  </div>
</footer>

<script src="<?= e(base_url('js/main.js')) ?>" defer></script>
<script src="<?= e(base_url('js/parallax.js')) ?>" defer></script>
</body>
</html>
