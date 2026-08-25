<?php
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/xml; charset=UTF-8');

$urls = [
    ['loc' => base_url('index.php'), 'priority' => '1.0'],
    ['loc' => base_url('articles.php'), 'priority' => '0.9'],
    ['loc' => base_url('information.php'), 'priority' => '0.8'],
    ['loc' => base_url('files.php'), 'priority' => '0.8'],
    ['loc' => base_url('faq.php'), 'priority' => '0.6'],
    ['loc' => base_url('about.php'), 'priority' => '0.5'],
    ['loc' => base_url('contact.php'), 'priority' => '0.5'],
];

$articles = db()->query("SELECT id, updated_at FROM articles WHERE status = 'published'")->fetchAll();
foreach ($articles as $article) {
    $urls[] = [
        'loc'     => base_url('article.php?id=' . $article['id']),
        'lastmod' => date('c', strtotime($article['updated_at'])),
        'priority' => '0.7',
    ];
}

$information = db()->query("SELECT id, updated_at FROM information WHERE status = 'published'")->fetchAll();
foreach ($information as $info) {
    $urls[] = [
        'loc'     => base_url('information.php?id=' . $info['id']),
        'lastmod' => date('c', strtotime($info['updated_at'])),
        'priority' => '0.6',
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $url) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
    if (!empty($url['lastmod'])) {
        echo '    <lastmod>' . $url['lastmod'] . "</lastmod>\n";
    }
    echo '    <priority>' . $url['priority'] . "</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
