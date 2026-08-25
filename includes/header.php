<?php
/**
 * رأس الصفحة العام للموقع. يتوقع أن تُعرَّف قبل تضمينه المتغيرات:
 * $pageTitle, $pageDescription (اختياري), $bodyClass (اختياري)
 */
require_once __DIR__ . '/bootstrap.php';

$siteName   = get_setting('site_name', 'هرتز Knowledge Base');
$seoTitle   = $pageTitle ?? get_setting('seo_title', $siteName);
$seoDesc    = $pageDescription ?? get_setting('seo_description', '');
$gaId       = get_setting('google_analytics_id', '');
$bodyClass  = $bodyClass ?? '';
$currentUrl = base_url(ltrim($_SERVER['REQUEST_URI'] ?? '', '/'));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($seoTitle) ?></title>
<meta name="description" content="<?= e($seoDesc) ?>">
<link rel="canonical" href="<?= e($currentUrl) ?>">

<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($seoTitle) ?>">
<meta property="og:description" content="<?= e($seoDesc) ?>">
<meta property="og:url" content="<?= e($currentUrl) ?>">
<meta property="og:locale" content="ar_AR">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($seoTitle) ?>">
<meta name="twitter:description" content="<?= e($seoDesc) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/responsive.css')) ?>">

<script>
(function () {
  try {
    var saved = localStorage.getItem('hkb-theme');
    var systemDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    var theme = saved || (systemDark ? 'dark' : 'light');
    document.documentElement.setAttribute('data-theme', theme);
  } catch (e) {}
})();
</script>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'WebSite',
    'name'     => $siteName,
    'url'      => base_url('/'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'Organization',
    'name'     => $siteName,
    'url'      => base_url('/'),
    'email'    => get_setting('site_email', ''),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>

<?php if ($gaId): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($gaId) ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= e($gaId) ?>');
</script>
<?php endif; ?>
</head>
<body class="<?= e($bodyClass) ?>">
<a href="#main-content" class="skip-link">تخطي إلى المحتوى</a>
<?php require __DIR__ . '/navbar.php'; ?>
<main id="main-content">
