<?php

declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('APP_BASE_PATH', $argv[1] ?? dirname(__DIR__));
require APP_BASE_PATH . '/app/bootstrap.php';
require APP_BASE_PATH . '/app/editor.php';

$pdo = app_db();
if (!app_portfolio_is_seeded($pdo)) throw new RuntimeException('Portfolio database is not initialized.');
studio_migrate($pdo);
$profile = require APP_BASE_PATH . '/data/profile.php';
$projects = array_values(array_filter($profile['projects'], static fn(array $item): bool => ($item['logo'] ?? '') === 'VZ'));
if (count($projects) !== 1) throw new RuntimeException('Expected one Vistazo project.');
$project = $projects[0];
$matches = $pdo->query("SELECT id, url, logo FROM portfolio_projects WHERE LOWER(name) = 'vistazo' OR LOWER(url) LIKE '%vistazo.lawebdejacoto.com%' OR logo = 'VZ'")->fetchAll();
if ($matches) {
    if (count($matches) !== 1 || $matches[0]['url'] !== $project['url'] || $matches[0]['logo'] !== 'VZ') {
        throw new RuntimeException('Conflicting project in Studio. Review before publishing.');
    }
    echo "Vistazo already in Studio.\n";
    return;
}

$backup = $argv[2] ?? '';
if ($backup === '') throw new RuntimeException('Provide a private backup filename.');
umask(0077);
$snapshot = json_encode(studio_records($pdo, 'project'), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
$file = fopen($backup, 'x');
if (!$file) throw new RuntimeException('Cannot create backup.');
try {
    if (fwrite($file, $snapshot) !== strlen($snapshot)) throw new RuntimeException('Incomplete backup.');
} finally {
    fclose($file);
}

studio_save($pdo, [
    'entity' => 'project', 'id' => substr(hash('sha256', $project['url']), 0, 16), 'revision' => 0,
    'request_id' => bin2hex(random_bytes(16)), 'is_new' => '1', 'is_active' => 1,
    'sort_order' => (int) $pdo->query('SELECT COALESCE(MIN(sort_order), 0) FROM portfolio_projects')->fetchColumn() - 1,
    'name' => $project['name'], 'logo' => $project['logo'], 'url' => $project['url'],
    'type_es' => $project['type']['es'], 'type_en' => $project['type']['en'],
    'description_es' => $project['description']['es'], 'description_en' => $project['description']['en'],
]);
echo "Vistazo added to Studio.\n";
