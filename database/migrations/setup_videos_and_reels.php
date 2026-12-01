<?php
require_once __DIR__ . '/../../app/Core/Env.php';
require_once __DIR__ . '/../../app/Core/Config.php';
require_once __DIR__ . '/../../app/Core/Database.php';
require_once __DIR__ . '/../../app/Services/VideoService.php';

\App\Core\Env::load(__DIR__ . '/../../.env');
\App\Core\Config::load(__DIR__ . '/../../config');

\App\Services\VideoService::ensureTablesExist();

$pdo = \App\Core\Database::getConnection();

// Ensure Electronic Media & Press Media sub-items under National & International News
$newsNational = $pdo->query("SELECT id FROM menu_items WHERE position = 'HEADER' AND url = '/news/national' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if ($newsNational) {
    $pid = (int)$newsNational['id'];
    $chk1 = $pdo->prepare("SELECT id FROM menu_items WHERE parent_id = ? AND url = '/news/national/electronic-media' LIMIT 1");
    $chk1->execute([$pid]);
    if (!$chk1->fetch()) {
        $ins = $pdo->prepare("INSERT INTO menu_items (title, url, target, position, parent_id, sort_order, is_active, created_at, updated_at) VALUES (?, ?, '_self', 'HEADER', ?, ?, 1, NOW(), NOW())");
        $ins->execute(['Electronic Media', '/news/national/electronic-media', $pid, 1]);
    }
    $chk2 = $pdo->prepare("SELECT id FROM menu_items WHERE parent_id = ? AND url = '/news/national/press-media' LIMIT 1");
    $chk2->execute([$pid]);
    if (!$chk2->fetch()) {
        $ins = $pdo->prepare("INSERT INTO menu_items (title, url, target, position, parent_id, sort_order, is_active, created_at, updated_at) VALUES (?, ?, '_self', 'HEADER', ?, ?, 1, NOW(), NOW())");
        $ins->execute(['Press Media', '/news/national/press-media', $pid, 2]);
    }
}

$newsIntl = $pdo->query("SELECT id FROM menu_items WHERE position = 'HEADER' AND url = '/news/international' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if ($newsIntl) {
    $pid = (int)$newsIntl['id'];
    $chk1 = $pdo->prepare("SELECT id FROM menu_items WHERE parent_id = ? AND url = '/news/international/electronic-media' LIMIT 1");
    $chk1->execute([$pid]);
    if (!$chk1->fetch()) {
        $ins = $pdo->prepare("INSERT INTO menu_items (title, url, target, position, parent_id, sort_order, is_active, created_at, updated_at) VALUES (?, ?, '_self', 'HEADER', ?, ?, 1, NOW(), NOW())");
        $ins->execute(['Electronic Media', '/news/international/electronic-media', $pid, 1]);
    }
    $chk2 = $pdo->prepare("SELECT id FROM menu_items WHERE parent_id = ? AND url = '/news/international/press-media' LIMIT 1");
    $chk2->execute([$pid]);
    if (!$chk2->fetch()) {
        $ins = $pdo->prepare("INSERT INTO menu_items (title, url, target, position, parent_id, sort_order, is_active, created_at, updated_at) VALUES (?, ?, '_self', 'HEADER', ?, ?, 1, NOW(), NOW())");
        $ins->execute(['Press Media', '/news/international/press-media', $pid, 2]);
    }
}

echo "Videos, Instagram Reels tables, and News sub-menus verified.\n";
