<?php
require_once __DIR__ . '/../includes/guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/categories/index.php'));
}

csrf_verify_or_die();

$id = (int) ($_POST['id'] ?? 0);

$stmt = db()->prepare('SELECT name FROM categories WHERE id = :id');
$stmt->execute(['id' => $id]);
$category = $stmt->fetch();

if ($category) {
    db()->prepare('DELETE FROM categories WHERE id = :id')->execute(['id' => $id]);
    log_activity('category_delete', $category['name']);
    set_flash('success', 'تم حذف التصنيف بنجاح.');
} else {
    set_flash('error', 'التصنيف غير موجود.');
}

redirect(base_url('admin/categories/index.php'));
