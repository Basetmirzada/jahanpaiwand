<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/xml; charset=utf-8');

$urls = [];
$urls[] = ['loc' => base_url('home'), 'changefreq' => 'weekly', 'priority' => '1.0'];
$urls[] = ['loc' => base_url('services'), 'changefreq' => 'weekly', 'priority' => '0.9'];
$urls[] = ['loc' => base_url('countries'), 'changefreq' => 'weekly', 'priority' => '0.9'];
$urls[] = ['loc' => base_url('news'), 'changefreq' => 'daily', 'priority' => '0.8'];
$urls[] = ['loc' => base_url('about'), 'changefreq' => 'monthly', 'priority' => '0.8'];
$urls[] = ['loc' => base_url('contact'), 'changefreq' => 'monthly', 'priority' => '0.7'];

foreach ($pdo->query('SELECT id, created_at FROM services WHERE active=1') as $row) {
    $urls[] = ['loc' => base_url('services.php?id=' . (int)$row['id']), 'changefreq' => 'monthly', 'priority' => '0.7'];
}
foreach ($pdo->query('SELECT id, created_at FROM countries WHERE active=1') as $row) {
    $urls[] = ['loc' => base_url('countries.php?id=' . (int)$row['id']), 'changefreq' => 'monthly', 'priority' => '0.7'];
}
foreach ($pdo->query('SELECT id, created_at FROM news WHERE active=1') as $row) {
    $urls[] = ['loc' => base_url('news.php?id=' . (int)$row['id']), 'changefreq' => 'weekly', 'priority' => '0.6'];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $url) {
    echo '  <url>' . "\n";
    echo '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo '    <changefreq>' . $url['changefreq'] . "</changefreq>\n";
    echo '    <priority>' . $url['priority'] . "</priority>\n";
    echo '  </url>' . "\n";
}
echo '</urlset>' . "\n";
