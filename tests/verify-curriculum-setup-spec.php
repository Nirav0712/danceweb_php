<?php

declare(strict_types=1);

define('ROOT_DIR', dirname(__DIR__));

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = ROOT_DIR . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require $file;
});

use App\Core\Env;
use App\Core\Config;
use App\Core\View;
use App\Core\Request;
use App\Core\Router;
use App\Core\Database;
use App\Core\Session;
use App\Services\CacheService;
use App\Services\DisciplineService;

Env::load(ROOT_DIR . '/.env');
Config::load(ROOT_DIR . '/config');
View::init(ROOT_DIR . '/resources/views');
Session::start();
CacheService::flush();

$pass = 0;
$fail = 0;

function check(string $name, bool $cond): void {
    global $pass, $fail;
    if ($cond) {
        $pass++;
        echo "  [PASS] {$name}\n";
    } else {
        $fail++;
        echo "  [FAIL] {$name}\n";
    }
}

echo "=== VERIFYING ALL 7 CURRICULUM PROGRAMS & ADMIN SETUP ===\n\n";

DisciplineService::ensureTablesExist();
$publicTabs = DisciplineService::getPublicDisciplines();
$expectedKeys = ['service', 'dance', 'gymnastics', 'drama', 'modeling', 'drawing', 'spiritual'];

check("At least 7 default curriculum tabs seeded automatically", count($publicTabs) >= 7);
foreach ($expectedKeys as $k) {
    check("Default program '{$k}' present with modules", isset($publicTabs[$k]) && count($publicTabs[$k]['subItems']) >= 6);
}

// Verify Homepage renders all 7 pills and new dynamic program when added
Database::query(
    "INSERT INTO curriculum_disciplines (slug, tab_label, title, theme_key, pill_color, active_bg, hero_image_url, paragraphs, sub_items_header, cta_text, sort_order, is_active, is_default, created_at, updated_at)
     VALUES ('verify-music', 'MUSIC VOCAL', 'Music & Vocal', 'teal', 'bg-teal-500 text-white hover:bg-teal-600', 'from-teal-500 via-cyan-500 to-blue-500', '/assets/gallery/1.jpg', 'Verify custom tab paragraph', 'Vocal Modules', 'Join Music Class', 99, 1, 0, NOW(), NOW())"
);
$customDiscId = (int)Database::lastInsertId();

Database::query(
    "INSERT INTO curriculum_modules (discipline_id, name, detail, image_url, sort_order, is_active, created_at, updated_at)
     VALUES (:did, 'Hindustani Classical Vocal', 'Vocal raga & rhythm training.', '/assets/gallery/2.jpg', 1, 1, NOW(), NOW())",
    ['did' => $customDiscId]
);

$router = new Router();
require ROOT_DIR . '/routes/web.php';

try {
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/';
    $resHome = $router->dispatch(new Request());
    $htmlHome = $resHome->getBody();

    check("Homepage renders HTTP 200", $resHome->getStatusCode() === 200);
    foreach (['SERVICE', 'DANCE', 'GYMNASTICS', 'DRAMA SPEAKING', 'MODELING', 'DRAWING', 'SPIRITUAL', 'MUSIC VOCAL'] as $label) {
        check("Homepage renders tab pill '{$label}'", strpos($htmlHome, $label) !== false);
    }
    check("Homepage renders custom module 'Hindustani Classical Vocal'", strpos($htmlHome, 'Hindustani Classical Vocal') !== false);

    // Check Admin sidebar & view render cleanly
    $adminView = file_get_contents(ROOT_DIR . '/resources/views/admin/curriculum/index.php');
    check("Admin Curriculum Setup view contains Create & Module forms", strpos($adminView, 'createDisciplineModal') !== false && strpos($adminView, 'openEditModuleModal') !== false);
} finally {
    Database::query("DELETE FROM curriculum_disciplines WHERE id = :id", ['id' => $customDiscId]);
}

echo "\nRESULT: {$pass} Passed | {$fail} Failed\n";
exit($fail > 0 ? 1 : 0);
