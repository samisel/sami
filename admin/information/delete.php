<?php
require_once __DIR__ . '/../includes/guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/information/index.php'));
}

csrf_verify_or_die();
$id = (int) ($_POST['id'] ?? 0);

$stmt = db()->prepare('SELECT title, image FROM information WHERE id = :id');
$stmt->execute(['id' => $id]);
$info = $stmt->fetch();

if ($info) {
    db()->prepare('DELETE FROM information WHERE id = :id')->execute(['id' => $id]);
    if ($info['image']) {
        $path = __DIR__ . '/../../' . $info['image'];
        if (is_file($path)) {
            @unlink($path);
        }
    }
    log_activity('information_delete', $info['title']);
    set_flash('success', 'تم حذف المعلومة بنجاح.');
} else {
    set_flash('error', 'المعلومة غير موجودة.');
}

redirect(base_url('admin/information/index.php'));
