<?php
/**
 * ملف الإعدادات العام - انسخ هذا الملف باسم config.php وعدّل القيم.
 * cp config/config.example.php config/config.php
 */
return [
    'db' => [
        'host'    => 'localhost',
        'name'    => 'hertz_kb',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        // رابط الموقع الأساسي بدون شرطة مائلة في النهاية
        'base_url' => 'http://localhost',
        'timezone' => 'Asia/Aden',
        // فعّل هذا الخيار مؤقتًا فقط أثناء التطوير
        'debug'    => false,
    ],
];
