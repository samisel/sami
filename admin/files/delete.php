<?php
require_once __DIR__ . '/../includes/guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/files/index.php'));
}

csrf_verify_or_die();
$id = (int) ($_POST['id'] ?? 0);

$stmt = db()->prepare('SELECT title, filepath FROM files WHERE id = :id');
$stmt->execute(['id' => $id]);
$file = $stmt->fetch();

if ($file) {
    db()->prepare('DELETE FROM files WHERE id = :id')->execute(['id' => $id]);
    $path = __DIR__ . '/../../' . $file['filepath'];
    if (is_file($path)) {
        @unlink($path);
    }
    log_activity('file_delete', $file['title']);
    set_flash('success', 'تم حذف الملف بنجاح.');
} else {
    set_flash('error', 'الملف غير موجود.');
}

redirect(base_url('admin/files/index.php'));
