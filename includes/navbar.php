<?php
$siteName    = get_setting('site_name', 'هرتز Knowledge Base');
$siteLogo    = get_setting('site_logo', '');
$currentFile = basename($_SERVER['SCRIPT_NAME'] ?? '');

$navLinks = [
    'index.php'       => 'الرئيسية',
    'articles.php'    => 'قاعدة المعرفة',
    'information.php' => 'المعلومات',
    'files.php'       => 'الملفات',
    'faq.php'         => 'الأسئلة الشائعة',
    'about.php'       => 'عن المنصة',
    'contact.php'     => 'تواصل معنا',
];
?>
<header class="site-header">
  <div class="container site-header__inner">
    <a href="<?= e(base_url('index.php')) ?>" class="brand">
      <?php if ($siteLogo): ?>
        <img src="<?= e(base_url($siteLogo)) ?>" alt="<?= e($siteName) ?>" class="brand__logo">
      <?php else: ?>
        <span class="brand__mark">هرتز</span>
      <?php endif; ?>
      <span class="brand__name"><?= e($siteName) ?></span>
    </a>

    <nav class="main-nav" id="main-nav" aria-label="التنقل الرئيسي">
      <ul class="main-nav__list">
        <?php foreach ($navLinks as $href => $label): ?>
          <li>
            <a href="<?= e(base_url($href)) ?>" class="main-nav__link<?= $currentFile === $href ? ' is-active' : '' ?>">
              <?= e($label) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="site-header__actions">
      <form action="<?= e(base_url('search.php')) ?>" method="get" class="nav-search" role="search">
        <label class="sr-only" for="nav-search-input">ابحث في قاعدة المعرفة</label>
        <input type="search" id="nav-search-input" name="q" placeholder="ابحث في قاعدة المعرفة..." value="<?= e($_GET['q'] ?? '') ?>">
        <button type="submit" aria-label="بحث">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.3-4.3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
      </form>

      <button type="button" class="theme-toggle" id="theme-toggle" aria-label="تبديل الوضع الليلي/النهاري">
        <svg class="icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        <svg class="icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 12.8A9 9 0 1111.2 3 7 7 0 0021 12.8z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
      </button>

      <button type="button" class="hamburger" id="hamburger-toggle" aria-label="فتح القائمة" aria-expanded="false" aria-controls="main-nav">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
