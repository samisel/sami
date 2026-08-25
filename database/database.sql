-- =====================================================================
-- هرتز Knowledge Base - قاعدة البيانات
-- الترميز: utf8mb4
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- جدول المسؤولين (Admins)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin','admin') NOT NULL DEFAULT 'admin',
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول التصنيفات (Categories) - مشترك بين المقالات والمعلومات والملفات
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(150) NOT NULL,
  `description` VARCHAR(500) NULL DEFAULT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول المقالات (Articles)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `articles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NULL DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `excerpt` VARCHAR(500) NULL DEFAULT NULL,
  `content` LONGTEXT NOT NULL,
  `author` VARCHAR(120) NULL DEFAULT NULL,
  `cover_image` VARCHAR(255) NULL DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('published','draft') NOT NULL DEFAULT 'published',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_articles_slug` (`slug`),
  KEY `idx_articles_category` (`category_id`),
  KEY `idx_articles_status` (`status`),
  KEY `idx_articles_featured` (`is_featured`),
  CONSTRAINT `fk_articles_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول المعلومات (Information)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `information` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NULL DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` VARCHAR(500) NULL DEFAULT NULL,
  `content` LONGTEXT NOT NULL,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `status` ENUM('published','draft') NOT NULL DEFAULT 'published',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_information_slug` (`slug`),
  KEY `idx_information_category` (`category_id`),
  KEY `idx_information_status` (`status`),
  CONSTRAINT `fk_information_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول الملفات (Files)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `files` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NULL DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` VARCHAR(500) NULL DEFAULT NULL,
  `filename` VARCHAR(255) NOT NULL,
  `filepath` VARCHAR(255) NOT NULL,
  `file_type` VARCHAR(10) NOT NULL,
  `file_size` INT UNSIGNED NOT NULL DEFAULT 0,
  `downloads` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_files_category` (`category_id`),
  KEY `idx_files_status` (`status`),
  CONSTRAINT `fk_files_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول الأسئلة الشائعة (FAQ)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `faq` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` VARCHAR(500) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_faq_status` (`status`),
  KEY `idx_faq_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول الإعدادات (Settings) - Key/Value
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(120) NOT NULL,
  `setting_value` TEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول التحميلات (Downloads)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `downloads` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `file_id` INT UNSIGNED NOT NULL,
  `session_id` VARCHAR(190) NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `download_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_downloads_file` (`file_id`),
  CONSTRAINT `fk_downloads_file` FOREIGN KEY (`file_id`) REFERENCES `files` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول سجل النشاطات (Activity Logs)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT UNSIGNED NULL DEFAULT NULL,
  `action` VARCHAR(120) NOT NULL,
  `description` VARCHAR(500) NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_logs_admin` (`admin_id`),
  CONSTRAINT `fk_logs_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- الإعدادات الافتراضية
-- =====================================================================
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'هرتز - Hertz Knowledge Base'),
('site_logo', ''),
('site_description', 'قاعدة معرفة منظمة للوصول إلى المعلومات والموارد والملفات بسهولة.'),
('site_email', 'info@hertz-kb.com'),
('site_phone', '+967 000 000 000'),
('social_facebook', ''),
('social_twitter', ''),
('social_linkedin', ''),
('social_instagram', ''),
('footer_text', 'جميع الحقوق محفوظة © هرتز Knowledge Base'),
('seo_title', 'هرتز Knowledge Base - معرفتك في مكان واحد'),
('seo_description', 'قاعدة معرفة عربية حديثة تضم مقالات ومعلومات وملفات وأسئلة شائعة منظمة وسهلة الوصول.'),
('google_analytics_id', '');

-- =====================================================================
-- بيانات تجريبية: التصنيفات
-- =====================================================================
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `status`) VALUES
(1, 'أدلة الاستخدام', 'user-guides', 'أدلة وشروحات تساعدك على استخدام الخدمات والأنظمة.', 'active'),
(2, 'السياسات والإجراءات', 'policies-procedures', 'السياسات الرسمية والإجراءات المعتمدة.', 'active'),
(3, 'الأسئلة التقنية', 'technical', 'محتوى تقني ومواضيع متخصصة.', 'active'),
(4, 'الموارد البشرية', 'hr', 'كل ما يخص شؤون الموظفين والموارد البشرية.', 'active'),
(5, 'إعلانات وأخبار', 'news', 'آخر الأخبار والإعلانات والمستجدات.', 'active');

-- =====================================================================
-- بيانات تجريبية: المقالات (10)
-- =====================================================================
INSERT INTO `articles` (`category_id`, `title`, `slug`, `excerpt`, `content`, `author`, `cover_image`, `is_featured`, `status`, `views`) VALUES
(1, 'كيفية البدء في استخدام قاعدة المعرفة', 'getting-started-with-kb', 'دليل سريع لأول خطواتك داخل قاعدة المعرفة.', '<p>تهدف قاعدة المعرفة إلى تجميع كل المعلومات والملفات المهمة في مكان واحد يسهل الوصول إليه. في هذا المقال نشرح لك كيفية التنقل بين الأقسام واستخدام خاصية البحث.</p><p>ابدأ من الصفحة الرئيسية، ثم استخدم شريط البحث للوصول السريع إلى ما تحتاجه.</p>', 'فريق هرتز', NULL, 1, 'published', 120),
(1, 'دليل استخدام مركز الملفات', 'files-center-guide', 'تعرف على طريقة تصفح وتحميل الملفات المتاحة.', '<p>يوفر مركز الملفات إمكانية تصفح الملفات حسب التصنيف، مع عرض تفاصيل كل ملف مثل الحجم والنوع وعدد التحميلات.</p>', 'فريق هرتز', NULL, 0, 'published', 85),
(2, 'سياسة الخصوصية وحماية البيانات', 'privacy-policy-overview', 'نظرة عامة على سياسات حماية البيانات المعتمدة.', '<p>نولي حماية بيانات المستخدمين أهمية قصوى، وتوضح هذه السياسة آلية جمع البيانات واستخدامها وحمايتها.</p>', 'الإدارة القانونية', NULL, 0, 'published', 64),
(2, 'إجراءات طلب الدعم الفني', 'support-request-procedure', 'الخطوات الرسمية لتقديم طلب دعم فني.', '<p>لتقديم طلب دعم فني يرجى اتباع الخطوات الموضحة في هذا المقال، بدءًا من تعبئة النموذج وحتى المتابعة مع الفريق المختص.</p>', 'فريق الدعم', NULL, 0, 'published', 40),
(3, 'مقدمة إلى أنظمة إدارة المحتوى', 'intro-to-cms', 'شرح مبسط لمفهوم أنظمة إدارة المحتوى وأهميتها.', '<p>أنظمة إدارة المحتوى تتيح لأي مستخدم إضافة وتعديل المحتوى دون الحاجة لمعرفة برمجية متقدمة.</p>', 'فريق هرتز', NULL, 1, 'published', 210),
(3, 'أفضل ممارسات أمان المواقع', 'website-security-best-practices', 'نصائح أساسية لحماية موقعك من الاختراق.', '<p>من أهم ممارسات الأمان: استخدام كلمات مرور قوية، تحديث الأنظمة باستمرار، والتحقق من صحة المدخلات دائمًا.</p>', 'فريق التقنية', NULL, 1, 'published', 175),
(4, 'دليل الموظف الجديد', 'new-employee-guide', 'كل ما يحتاج الموظف الجديد معرفته في أول أسبوع.', '<p>نرحب بك في هرتز! يوضح هذا الدليل الخطوات الأساسية التي عليك اتباعها في بداية عملك معنا.</p>', 'الموارد البشرية', NULL, 0, 'published', 98),
(4, 'سياسة الإجازات والعطل', 'leave-policy', 'تفاصيل أنواع الإجازات وآلية طلبها.', '<p>توضح هذه المقالة أنواع الإجازات المتاحة للموظفين وطريقة تقديم طلب الإجازة عبر النظام المعتمد.</p>', 'الموارد البشرية', NULL, 0, 'published', 55),
(5, 'إطلاق النسخة الجديدة من قاعدة المعرفة', 'kb-new-version-launch', 'أبرز الميزات الجديدة في هذا الإصدار.', '<p>يسرنا الإعلان عن إطلاق النسخة الجديدة من منصة قاعدة المعرفة بتصميم حديث وميزات محسّنة.</p>', 'فريق هرتز', NULL, 1, 'published', 300),
(5, 'ورشة عمل تدريبية للموظفين', 'staff-training-workshop', 'إعلان عن موعد الورشة التدريبية القادمة.', '<p>تنظم إدارة التدريب ورشة عمل تدريبية لجميع الموظفين حول كيفية الاستفادة القصوى من قاعدة المعرفة.</p>', 'إدارة التدريب', NULL, 0, 'published', 30);

-- =====================================================================
-- بيانات تجريبية: المعلومات (10)
-- =====================================================================
INSERT INTO `information` (`category_id`, `title`, `slug`, `description`, `content`, `image`, `status`) VALUES
(1, 'معلومات عن أوقات الدوام الرسمي', 'official-working-hours', 'تفاصيل أوقات الدوام في جميع الفروع.', '<p>يبدأ الدوام الرسمي الساعة 8 صباحًا وينتهي الساعة 4 عصرًا من الأحد إلى الخميس.</p>', NULL, 'published'),
(1, 'قنوات التواصل الرسمية', 'official-contact-channels', 'كيف يمكنك التواصل مع الجهات المختصة.', '<p>يمكنكم التواصل معنا عبر البريد الإلكتروني أو الهاتف الموضحين في صفحة تواصل معنا.</p>', NULL, 'published'),
(2, 'معلومات عن سياسة الاستخدام المقبول', 'acceptable-use-policy', 'القواعد العامة لاستخدام الأنظمة الداخلية.', '<p>يجب على جميع المستخدمين الالتزام بسياسة الاستخدام المقبول عند التعامل مع أنظمة الشركة.</p>', NULL, 'published'),
(2, 'معلومات حول دورة الموافقات الداخلية', 'internal-approval-cycle', 'شرح آلية اعتماد الطلبات الداخلية.', '<p>تمر الطلبات الداخلية بعدة مراحل اعتماد قبل تنفيذها بشكل نهائي.</p>', NULL, 'published'),
(3, 'متطلبات الأنظمة التقنية', 'technical-system-requirements', 'الحد الأدنى من المتطلبات لتشغيل الأنظمة.', '<p>يفضل استخدام متصفح حديث مع اتصال إنترنت مستقر للوصول الأمثل للمنصة.</p>', NULL, 'published'),
(3, 'معلومات حول النسخ الاحتياطي', 'backup-information', 'كيفية إجراء نسخ احتياطي دوري للبيانات.', '<p>يُنصح بإجراء نسخة احتياطية أسبوعية لقاعدة البيانات ومجلد الملفات المرفوعة.</p>', NULL, 'published'),
(4, 'معلومات عن برنامج التأمين الصحي', 'health-insurance-info', 'تفاصيل التغطية التأمينية للموظفين.', '<p>يغطي برنامج التأمين الصحي الموظف وأفراد أسرته وفق الشروط المعتمدة.</p>', NULL, 'published'),
(4, 'معلومات عن برنامج التدريب السنوي', 'annual-training-program', 'خطة التدريب السنوية للموظفين.', '<p>تشمل خطة التدريب السنوية دورات تقنية وإدارية متنوعة لجميع المستويات الوظيفية.</p>', NULL, 'published'),
(5, 'معلومات عن الفعاليات القادمة', 'upcoming-events-info', 'أبرز الفعاليات المخطط لها هذا العام.', '<p>تتضمن خطة الفعاليات هذا العام عدة أنشطة داخلية وخارجية سيتم الإعلان عنها تباعًا.</p>', NULL, 'published'),
(5, 'معلومات عامة عن المنصة', 'general-platform-info', 'نبذة عامة حول أهداف المنصة ورؤيتها.', '<p>تهدف المنصة إلى تسهيل الوصول إلى المعرفة والموارد لجميع المستخدمين في مكان واحد.</p>', NULL, 'published');

-- =====================================================================
-- بيانات تجريبية: الأسئلة الشائعة (10)
-- =====================================================================
INSERT INTO `faq` (`question`, `answer`, `sort_order`, `status`) VALUES
('ما هي قاعدة المعرفة؟', 'قاعدة المعرفة هي منصة تجمع المقالات والمعلومات والملفات في مكان واحد لتسهيل الوصول إليها.', 1, 'active'),
('كيف يمكنني البحث عن محتوى معين؟', 'يمكنك استخدام شريط البحث في أعلى الصفحة للبحث في المقالات والمعلومات والملفات في آن واحد.', 2, 'active'),
('هل يمكنني تحميل الملفات مجانًا؟', 'نعم، جميع الملفات المتاحة في مركز الملفات يمكن تحميلها مجانًا لجميع الزوار.', 3, 'active'),
('كيف أتواصل مع فريق الدعم؟', 'يمكنك التواصل معنا عبر صفحة "تواصل معنا" أو عبر البريد الإلكتروني الموضح في الأسفل.', 4, 'active'),
('هل يتم تحديث المحتوى باستمرار؟', 'نعم، يقوم فريق الإدارة بتحديث المقالات والمعلومات والملفات بشكل دوري ومستمر.', 5, 'active'),
('ما هي أنواع الملفات المدعومة؟', 'تدعم المنصة ملفات PDF و Word و Excel و PowerPoint والصور والملفات المضغوطة.', 6, 'active'),
('هل المنصة متاحة على الهاتف؟', 'نعم، تم تصميم المنصة لتعمل بكفاءة على جميع الأجهزة بما فيها الهواتف الذكية والأجهزة اللوحية.', 7, 'active'),
('كيف يمكنني معرفة آخر المقالات المضافة؟', 'يمكنك متابعة قسم "أحدث المقالات" في الصفحة الرئيسية للاطلاع على آخر الإضافات.', 8, 'active'),
('هل يوجد وضع ليلي للموقع؟', 'نعم، يمكنك التبديل بين الوضع الفاتح والداكن من الزر الموجود في القائمة العلوية.', 9, 'active'),
('من يمكنه إضافة محتوى جديد للمنصة؟', 'يقتصر إضافة وتعديل المحتوى على المسؤولين المصرح لهم عبر لوحة التحكم الخاصة بالإدارة.', 10, 'active');
