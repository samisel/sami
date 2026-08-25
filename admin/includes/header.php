<?php
/**
 * رأس لوحة التحكم. يتطلب تضمين admin/includes/guard.php قبل هذا الملف،
 * وتعريف $pageTitle قبل الاستدعاء.
 */
$siteName    = get_setting('site_name', 'هرتز Knowledge Base');
$currentPath = $_SERVER['SCRIPT_NAME'] ?? '';

function admin_nav_active(string $needle, string $currentPath): string
{
    return strpos($currentPath, $needle) !== false ? ' is-active' : '';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'لوحة التحكم') ?> | <?= e($siteName) ?></title>
<meta name="robots" content="noindex, nofollow">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/admin.css')) ?>">
<script>
(function(){try{var t=localStorage.getItem('hkb-theme');if(t)document.documentElement.setAttribute('data-theme',t);}catch(e){}})();
</script>
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="admin-sidebar" id="admin-sidebar">
    <div class="admin-brand">
      <span class="brand__mark">هرتز</span>
      <span><?= e($siteName) ?></span>
    </div>
    <ul class="admin-nav">
      <li><a href="<?= e(base_url('admin/index.php')) ?>" class="<?= admin_nav_active('/admin/index.php', $currentPath) ?>">لوحة المعلومات</a></li>
      <li class="nav-divider">المحتوى</li>
      <li><a href="<?= e(base_url('admin/articles/index.php')) ?>" class="<?= admin_nav_active('/admin/articles/', $currentPath) ?>">المقالات</a></li>
      <li><a href="<?= e(base_url('admin/information/index.php')) ?>" class="<?= admin_nav_active('/admin/information/', $currentPath) ?>">المعلومات</a></li>
      <li><a href="<?= e(base_url('admin/files/index.php')) ?>" class="<?= admin_nav_active('/admin/files/', $currentPath) ?>">الملفات</a></li>
      <li><a href="<?= e(base_url('admin/categories/index.php')) ?>" class="<?= admin_nav_active('/admin/categories/', $currentPath) ?>">التصنيفات</a></li>
      <li><a href="<?= e(base_url('admin/faq/index.php')) ?>" class="<?= admin_nav_active('/admin/faq/', $currentPath) ?>">الأسئلة الشائعة</a></li>
      <li class="nav-divider">الإدارة</li>
      <li><a href="<?= e(base_url('admin/settings/index.php')) ?>" class="<?= admin_nav_active('/admin/settings/', $currentPath) ?>">الإعدادات</a></li>
      <li><a href="<?= e(base_url('index.php')) ?>" target="_blank" rel="noopener">عرض الموقع ↗</a></li>
      <li><a href="<?= e(base_url('admin/logout.php')) ?>">تسجيل الخروج</a></li>
    </ul>
  </aside>

  <div class="admin-content">
    <div class="admin-topbar">
      <div style="display:flex;align-items:center;gap:12px">
        <button type="button" class="admin-drawer-toggle" id="admin-drawer-toggle" aria-label="فتح القائمة">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
        <h1><?= e($pageTitle ?? 'لوحة التحكم') ?></h1>
      </div>
      <div class="admin-user">
        <span><?= e($admin['name'] ?? '') ?></span>
        <span class="admin-user__avatar"><?= e(mb_substr($admin['name'] ?? 'أ', 0, 1)) ?></span>
      </div>
    </div>

    <?php $flash = get_flash(); ?>
    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
