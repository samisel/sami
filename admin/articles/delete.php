<?php
require_once __DIR__ . '/../includes/guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/articles/index.php'));
}

csrf_verify_or_die();
$id = (int) ($_POST['id'] ?? 0);

$stmt = db()->prepare('SELECT title, cover_image FROM articles WHERE id = :id');
$stmt->execute(['id' => $id]);
$article = $stmt->fetch();

if ($article) {
    db()->prepare('DELETE FROM articles WHERE id = :id')->execute(['id' => $id]);
    if ($article['cover_image']) {
        $path = __DIR__ . '/../../' . $article['cover_image'];
        if (is_file($path)) {
            @unlink($path);
        }
    }
    log_activity('article_delete', $article['title']);
    set_flash('success', 'تم حذف المقال بنجاح.');
} else {
    set_flash('error', 'المقال غير موجود.');
}

redirect(base_url('admin/articles/index.php'));
