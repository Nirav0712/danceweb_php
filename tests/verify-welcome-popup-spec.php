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
use App\Core\Logger;
use App\Core\View;
use App\Core\Request;
use App\Core\Router;
use App\Core\Database;
use App\Core\Session;
use App\Core\CSRF;
use App\Services\ContentService;

Env::load(ROOT_DIR . '/.env');
Config::load(ROOT_DIR . '/config');
Logger::init(ROOT_DIR . '/storage');
View::init(ROOT_DIR . '/resources/views');

Session::start();
$admin = Database::fetchOne("SELECT * FROM users WHERE role = 'SUPER_ADMIN' LIMIT 1");
Session::set('user_id', (int)($admin['id'] ?? 1));
Session::set('role', $admin['role'] ?? 'SUPER_ADMIN');
Session::set('email', $admin['email'] ?? 'admin@dynamice.local');
Session::set('full_name', $admin['full_name'] ?? 'Admin');

$csrfToken = CSRF::getToken();
$router = new Router();
require ROOT_DIR . '/routes/web.php';

$pass = 0;
$fail = 0;
function check(string $label, bool $cond): void {
    global $pass, $fail;
    if ($cond) {
        $pass++;
        echo "  [PASS] {$label}\n";
    } else {
        $fail++;
        echo "  [FAIL] {$label}\n";
    }
}

$originalPopup = ContentService::getWelcomePopup();

try {
    echo "=== VERIFYING STARTUP IMAGE POPUP ADMIN & 2s PUBLIC RENDERING ===\n\n";

    // 1. Admin /admin/popup renders
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/admin/popup';
    $_POST = [];
    $adminRes = $router->dispatch(new Request());
    $adminHtml = $adminRes->getBody();
    check('Admin GET /admin/popup returns HTTP 200', $adminRes->getStatusCode() === 200);
    check('Admin sidebar includes Startup Image Popup link', strpos($adminHtml, 'href="/admin/popup"') !== false && strpos($adminHtml, 'Startup Image Popup') !== false);
    check('Admin form has file upload, delay_seconds & is_active fields', strpos($adminHtml, 'name="popup_image"') !== false && strpos($adminHtml, 'name="delay_seconds"') !== false && strpos($adminHtml, 'name="is_active"') !== false);

    // 2. POST /admin/popup saves active 2s popup
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $_SERVER['REQUEST_URI'] = '/admin/popup';
    $_POST = [
        'csrf_token' => $csrfToken,
        'is_active' => '1',
        'image_url' => '/assets/gallery/1.jpg',
        'delay_seconds' => '2',
        'title' => 'Admissions Open 2026 [QA]',
        'link_url' => '/contact',
    ];
    $postRes = $router->dispatch(new Request());
    check('Admin POST /admin/popup redirects cleanly (302)', $postRes->getStatusCode() === 302);

    $saved = ContentService::getWelcomePopup();
    check('Saved welcome popup persisted active with 2000ms delay', !empty($saved['is_active']) && $saved['image_url'] === '/assets/gallery/1.jpg' && (int)$saved['delay_ms'] === 2000);

    // 3. Public homepage renders popup modal with 2000ms timer
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/';
    $_POST = [];
    $homeRes = $router->dispatch(new Request());
    $homeHtml = $homeRes->getBody();
    check(
        'Public homepage renders #dcaWelcomePopupModal with image & 2000ms setTimeout',
        $homeRes->getStatusCode() === 200
        && strpos($homeHtml, 'id="dcaWelcomePopupModal"') !== false
        && strpos($homeHtml, '/assets/gallery/1.jpg') !== false
        && strpos($homeHtml, 'setTimeout(showPopup, 2000)') !== false
        && strpos($homeHtml, 'dca_welcome_popup_closed') !== false
    );
} finally {
    ContentService::saveWelcomePopup($originalPopup);
}

echo "\nRESULT: {$pass} Passed | {$fail} Failed\n";
exit($fail > 0 ? 1 : 0);
