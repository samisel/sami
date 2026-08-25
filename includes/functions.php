<?php
/**
 * دوال مساعدة عامة يستخدمها الموقع العام ولوحة التحكم.
 */

require_once __DIR__ . '/../config/database.php';

/** تنظيف/تهريب النصوص عند الإخراج داخل HTML */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** تحويل نص عربي/إنجليزي إلى slug صالح للروابط */
function slugify(string $text): string
{
    $text = trim($text);
    $text = preg_replace('/[\s_]+/u', '-', $text);
    $text = preg_replace('/[^\p{L}\p{N}\-]+/u', '', $text);
    $text = preg_replace('/-+/', '-', $text);
    $text = trim($text, '-');

    if ($text === '') {
        $text = 'item-' . substr(bin2hex(random_bytes(4)), 0, 8);
    }

    return mb_strtolower($text, 'UTF-8');
}

/** توليد slug فريد لجدول معين */
function unique_slug(string $table, string $baseText, ?int $ignoreId = null): string
{
    $slug     = slugify($baseText);
    $original = $slug;
    $i        = 1;

    while (true) {
        $sql    = "SELECT id FROM `{$table}` WHERE slug = :slug" . ($ignoreId ? ' AND id != :id' : '');
        $stmt   = db()->prepare($sql);
        $params = ['slug' => $slug];
        if ($ignoreId) {
            $params['id'] = $ignoreId;
        }
        $stmt->execute($params);
        if (!$stmt->fetch()) {
            break;
        }
        $i++;
        $slug = $original . '-' . $i;
    }

    return $slug;
}

/** إعادة توجيه HTTP آمنة */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** رابط أساسي للموقع */
function base_url(string $path = ''): string
{
    $config = hkb_config();
    $base   = rtrim($config['app']['base_url'] ?? '', '/');
    return $base . '/' . ltrim($path, '/');
}

/** جلب إعداد من جدول settings مع قيمة افتراضية */
function get_setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        $stmt  = db()->query('SELECT setting_key, setting_value FROM settings');
        foreach ($stmt->fetchAll() as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $cache[$key] ?? $default;
}

/** تنسيق التاريخ بالعربية المبسطة */
function format_date(?string $datetime, string $format = 'Y/m/d'): string
{
    if (!$datetime) {
        return '';
    }
    return date($format, strtotime($datetime));
}

/** اقتطاف نص لعدد كلمات محدد */
function excerpt_text(string $text, int $limit = 25): string
{
    $text  = trim(strip_tags($text));
    $words = preg_split('/\s+/u', $text);
    if (count($words) <= $limit) {
        return $text;
    }
    return implode(' ', array_slice($words, 0, $limit)) . '...';
}

/** تنسيق حجم الملف */
function format_file_size(int $bytes): string
{
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . ' ميجابايت';
    }
    if ($bytes >= 1024) {
        return round($bytes / 1024, 1) . ' كيلوبايت';
    }
    return $bytes . ' بايت';
}

/** رسائل Flash عبر الجلسة */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/** الحصول على عنوان IP الخاص بالزائر */
function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/** تسجيل نشاط في سجل النشاطات */
function log_activity(string $action, string $description = ''): void
{
    $adminId = $_SESSION['admin_id'] ?? null;
    $stmt    = db()->prepare('INSERT INTO activity_logs (admin_id, action, description, ip_address) VALUES (:admin_id, :action, :description, :ip)');
    $stmt->execute([
        'admin_id'    => $adminId,
        'action'      => $action,
        'description' => $description,
        'ip'          => client_ip(),
    ]);
}

/** جلب كل التصنيفات النشطة */
function get_categories(bool $activeOnly = true): array
{
    $sql = 'SELECT * FROM categories';
    if ($activeOnly) {
        $sql .= " WHERE status = 'active'";
    }
    $sql .= ' ORDER BY name ASC';
    return db()->query($sql)->fetchAll();
}

/** اسم تصنيف حسب المعرف */
function get_category_name(?int $categoryId): string
{
    static $map = null;
    if ($map === null) {
        $map = [];
        foreach (get_categories(false) as $cat) {
            $map[$cat['id']] = $cat['name'];
        }
    }
    return $map[$categoryId] ?? 'عام';
}

/** الامتدادات المسموح بها لرفع الملفات مع أنواع MIME المقابلة */
function allowed_file_types(): array
{
    return [
        'pdf'  => ['application/pdf'],
        'doc'  => ['application/msword'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'xls'  => ['application/vnd.ms-excel'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
        'ppt'  => ['application/vnd.ms-powerpoint'],
        'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
        'zip'  => ['application/zip', 'application/x-zip-compressed'],
        'rar'  => ['application/x-rar-compressed', 'application/vnd.rar', 'application/octet-stream'],
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
        'webp' => ['image/webp'],
    ];
}

/** أقصى حجم مسموح للملف (بالبايت) - 20 ميجابايت */
function max_upload_size(): int
{
    return 20 * 1024 * 1024;
}

/**
 * التحقق من ملف مرفوع والتأكد من الامتداد ونوع MIME والحجم.
 * تعيد مصفوفة ['ok' => bool, 'error' => string, 'ext' => string]
 */
function validate_uploaded_file(array $file): array
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'حدث خطأ أثناء رفع الملف.'];
    }

    if ($file['size'] > max_upload_size()) {
        return ['ok' => false, 'error' => 'حجم الملف أكبر من الحد المسموح به (20 ميجابايت).'];
    }

    $originalName = $file['name'];
    $ext          = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed      = allowed_file_types();

    if ($ext === '' || !array_key_exists($ext, $allowed)) {
        return ['ok' => false, 'error' => 'امتداد الملف غير مسموح به.'];
    }

    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowed[$ext], true)) {
        return ['ok' => false, 'error' => 'نوع الملف الفعلي لا يطابق الامتداد المرسل.'];
    }

    return ['ok' => true, 'error' => '', 'ext' => $ext];
}

/** توليد اسم ملف آمن وفريد لمنع Path Traversal وتضارب الأسماء */
function safe_filename(string $originalName, string $ext): string
{
    $base = pathinfo($originalName, PATHINFO_FILENAME);
    $base = slugify($base);
    return $base . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
}

/** تحديد المجلد الفرعي المناسب لنوع الملف داخل uploads/ */
function upload_subdir_for_ext(string $ext): string
{
    $images = ['jpg', 'jpeg', 'png', 'webp'];
    if (in_array($ext, $images, true)) {
        return 'images';
    }
    $documents = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
    if (in_array($ext, $documents, true)) {
        return 'documents';
    }
    return 'resources';
}

/** Pagination بسيطة */
function paginate_params(int $perPage = 12): array
{
    $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
    return ['page' => $page, 'offset' => ($page - 1) * $perPage, 'per_page' => $perPage];
}

function render_pagination(int $totalItems, int $perPage, int $currentPage, string $baseUrl): string
{
    $totalPages = (int) ceil($totalItems / $perPage);
    if ($totalPages <= 1) {
        return '';
    }

    $sep  = (strpos($baseUrl, '?') === false) ? '?' : '&';
    $html = '<nav class="pagination" aria-label="التنقل بين الصفحات">';

    if ($currentPage > 1) {
        $html .= '<a class="pagination__link" href="' . e($baseUrl . $sep . 'page=' . ($currentPage - 1)) . '">السابق</a>';
    }

    for ($i = 1; $i <= $totalPages; $i++) {
        $active = $i === $currentPage ? ' pagination__link--active' : '';
        $html  .= '<a class="pagination__link' . $active . '" href="' . e($baseUrl . $sep . 'page=' . $i) . '">' . $i . '</a>';
    }

    if ($currentPage < $totalPages) {
        $html .= '<a class="pagination__link" href="' . e($baseUrl . $sep . 'page=' . ($currentPage + 1)) . '">التالي</a>';
    }

    $html .= '</nav>';
    return $html;
}
