<?php
require_once __DIR__ . '/includes/bootstrap.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = db()->prepare("SELECT * FROM files WHERE id = :id AND status = 'active' LIMIT 1");
$stmt->execute(['id' => $id]);
$file = $stmt->fetch();

if (!$file) {
    http_response_code(404);
    die('الملف غير موجود.');
}

// حماية من Path Traversal: التأكد أن المسار الفعلي يقع داخل مجلد uploads
$uploadsRoot = realpath(__DIR__ . '/uploads');
$fullPath    = realpath(__DIR__ . '/' . ltrim($file['filepath'], '/'));

if (!$fullPath || !$uploadsRoot || strpos($fullPath, $uploadsRoot) !== 0 || !is_file($fullPath)) {
    http_response_code(404);
    die('تعذر العثور على الملف على الخادم.');
}

// تسجيل عملية التحميل
$log = db()->prepare(
    'INSERT INTO downloads (file_id, session_id, ip_address) VALUES (:file_id, :session_id, :ip)'
);
$log->execute([
    'file_id'    => $file['id'],
    'session_id' => session_id(),
    'ip'         => client_ip(),
]);

db()->prepare('UPDATE files SET downloads = downloads + 1 WHERE id = :id')->execute(['id' => $file['id']]);

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file['filename']) . '"');
header('Content-Length: ' . filesize($fullPath));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

readfile($fullPath);
exit;
