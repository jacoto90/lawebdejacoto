<?php

declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('APP_BASE_PATH', $argv[1] ?? dirname(__DIR__));
require APP_BASE_PATH . '/app/bootstrap.php';
require APP_BASE_PATH . '/app/editor.php';

$backupPath = $argv[2] ?? '';
if ($backupPath === '') throw new RuntimeException('Provide a new private backup filename.');
$pdo = app_db();
if (!app_portfolio_is_seeded($pdo)) throw new RuntimeException('Portfolio database is not initialized.');
studio_migrate($pdo);
$key = 'moradell_studio_project_20261130';
$check = $pdo->prepare('SELECT meta_value FROM portfolio_meta WHERE meta_key = :key');
$check->execute(['key' => $key]);
if ($check->fetchColumn() !== false) { echo "Moradell update already applied.\n"; exit; }
$matches = $pdo->query("SELECT id FROM portfolio_projects WHERE LOWER(name) = 'moradell studio' OR LOWER(url) LIKE '%moradellstudio.com%' OR logo = 'MS'")->fetchAll();
if (count($matches) > 1) throw new RuntimeException('Multiple matching project records; review manually.');
$id = $matches[0]['id'] ?? app_uid();
$revision = studio_revision($pdo, 'project', $id);
$record = studio_record($pdo, 'project', $id);
if ($record) throw new RuntimeException('Moradell already exists in Studio; review it without overwriting.');
$backup = fopen($backupPath, 'x');
if ($backup === false) throw new RuntimeException('Cannot create backup.');
try {
    $snapshot = json_encode(['entity' => 'project', 'id' => $id, 'revision' => $revision, 'record' => $record], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    if (fwrite($backup, $snapshot) !== strlen($snapshot)) throw new RuntimeException('Incomplete backup.');
} finally { fclose($backup); }
chmod($backupPath, 0600);
$profile = require APP_BASE_PATH . '/data/profile.php';
$projects = array_values(array_filter($profile['projects'], static fn(array $item): bool => ($item['logo'] ?? '') === 'MS'));
if (count($projects) !== 1) throw new RuntimeException('Expected exactly one Moradell project in the profile.');
$project = $projects[0];
studio_save($pdo, [
    'entity' => 'project', 'id' => $id, 'revision' => $revision,
    'request_id' => bin2hex(random_bytes(16)), 'is_new' => '1',
    'name' => $project['name'], 'logo' => $project['logo'], 'url' => $project['url'],
    'sort_order' => (int) $pdo->query('SELECT COALESCE(MIN(sort_order), 0) FROM portfolio_projects')->fetchColumn() - 1,
    'is_active' => 1,
    'type_es' => $project['type']['es'], 'type_en' => $project['type']['en'],
    'description_es' => $project['description']['es'], 'description_en' => $project['description']['en'],
]);
app_upsert($pdo, 'portfolio_meta', ['meta_key'], ['meta_key' => $key, 'meta_value' => app_now()]);
echo "Moradell Studio added to Studio.\n";
