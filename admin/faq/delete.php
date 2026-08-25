<?php
require_once __DIR__ . '/../includes/guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/faq/index.php'));
}

csrf_verify_or_die();
$id = (int) ($_POST['id'] ?? 0);

$stmt = db()->prepare('SELECT question FROM faq WHERE id = :id');
$stmt->execute(['id' => $id]);
$faq = $stmt->fetch();

if ($faq) {
    db()->prepare('DELETE FROM faq WHERE id = :id')->execute(['id' => $id]);
    log_activity('faq_delete', $faq['question']);
    set_flash('success', 'تم حذف السؤال بنجاح.');
} else {
    set_flash('error', 'السؤال غير موجود.');
}

redirect(base_url('admin/faq/index.php'));
