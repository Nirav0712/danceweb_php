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
use App\Services\ContentService;
use App\Services\VideoService;
use App\Services\Permissions;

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

echo "=== VERIFYING YOUTUBE VIDEOS, NEWS ELECTRONIC/PRESS MEDIA & INSTAGRAM REELS ===\n\n";

// 1. URL Validation & Extraction
check("Extract ID from standard youtube.com/watch?v=", VideoService::extractYouTubeVideoId('https://www.youtube.com/watch?v=dQw4w9WgXcQ') === 'dQw4w9WgXcQ');
check("Extract ID from youtu.be short URL", VideoService::extractYouTubeVideoId('https://youtu.be/M7lc1UVf-VE?si=abc') === 'M7lc1UVf-VE');
check("Extract ID from youtube.com/shorts/", VideoService::extractYouTubeVideoId('https://www.youtube.com/shorts/dQw4w9WgXcQ') === 'dQw4w9WgXcQ');
check("Reject non-YouTube URL", VideoService::extractYouTubeVideoId('https://vimeo.com/123456') === null);
check("Generate YouTube thumbnail URL", VideoService::getYouTubeThumbnailUrl('dQw4w9WgXcQ') === 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg');
check("Extract Instagram Reel shortcode", VideoService::extractInstagramShortcode('https://www.instagram.com/reel/C8xYz123abc/') === 'C8xYz123abc');
check("Reject non-Instagram URL", VideoService::extractInstagramShortcode('https://youtube.com/watch?v=dQw4w9WgXcQ') === null);

// 2. Permissions
check("ADMIN has videos:manage", Permissions::can('ADMIN', 'videos:manage'));
check("EDITOR has videos:manage", Permissions::can('EDITOR', 'videos:manage'));

// 3. Header Menu 3-Level News Hierarchy
$menu = ContentService::getHeaderMenu();
$newsItem = null;
foreach ($menu as $m) {
    if (strtolower((string)($m['title'] ?? '')) === 'news') {
        $newsItem = $m;
        break;
    }
}
$hasNatElectronic = false;
$hasNatPress = false;
$hasIntlElectronic = false;
$hasIntlPress = false;
if ($newsItem && !empty($newsItem['children'])) {
    foreach ($newsItem['children'] as $child) {
        foreach ($child['children'] ?? [] as $sub) {
            if ($sub['url'] === '/news/national/electronic-media') $hasNatElectronic = true;
            if ($sub['url'] === '/news/national/press-media') $hasNatPress = true;
            if ($sub['url'] === '/news/international/electronic-media') $hasIntlElectronic = true;
            if ($sub['url'] === '/news/international/press-media') $hasIntlPress = true;
        }
    }
}
check("Header menu has National -> Electronic Media", $hasNatElectronic);
check("Header menu has National -> Press Media", $hasNatPress);
check("Header menu has International -> Electronic Media", $hasIntlElectronic);
check("Header menu has International -> Press Media", $hasIntlPress);

// 4. Route & Public Render Verification
$router = new Router();
require ROOT_DIR . '/routes/web.php';

// Insert temporary test video & reel, verify rendered HTML, then clean up
VideoService::ensureTablesExist();
Database::query(
    "INSERT INTO videos (title, description, youtube_url, youtube_video_id, thumbnail_url, scope, sort_order, is_active, created_at, updated_at)
     VALUES ('Verify Test Video', 'Broadcast test description', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'dQw4w9WgXcQ', 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg', 'NATIONAL', 1, 1, NOW(), NOW())"
);
$vidId = (int)Database::lastInsertId();

Database::query(
    "INSERT INTO instagram_reels (title, caption, reel_url, shortcode, sort_order, is_active, created_at, updated_at)
     VALUES ('Verify Test Reel', 'Stage highlight test', 'https://www.instagram.com/reel/TestReel123/', 'TestReel123', 1, 1, NOW(), NOW())"
);
$reelId = (int)Database::lastInsertId();

Database::query(
    "INSERT INTO videos (title, description, youtube_url, youtube_video_id, thumbnail_url, scope, sort_order, is_active, created_at, updated_at)
     VALUES ('Verify Test Testimonial Video', 'Parent feedback on YouTube', 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 'M7lc1UVf-VE', 'https://img.youtube.com/vi/M7lc1UVf-VE/hqdefault.jpg', 'TESTIMONIAL', 1, 1, NOW(), NOW())"
);
$tVidId = (int)Database::lastInsertId();

try {
    // Verify Admin /admin/videos includes Testimonial Video option in dropdown
    $adminUser = Database::fetchOne("SELECT id, role FROM users WHERE role = 'SUPER_ADMIN' LIMIT 1");
    Session::set('user_id', (int)($adminUser['id'] ?? 1));
    Session::set('role', $adminUser['role'] ?? 'SUPER_ADMIN');
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/admin/videos';
    $resAdminVid = $router->dispatch(new Request());
    $htmlAdminVid = $resAdminVid->getBody();
    check(
        "Admin /admin/videos includes TESTIMONIAL dropdown option",
        $resAdminVid->getStatusCode() === 200
        && strpos($htmlAdminVid, 'value="TESTIMONIAL"') !== false
        && strpos($htmlAdminVid, 'Testimonial Video') !== false
    );

    // Check National Electronic Media page renders video thumbnail & play button
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/news/national/electronic-media';
    $resNatElec = $router->dispatch(new Request());
    $htmlNatElec = $resNatElec->getBody();
    check("National Electronic Media renders dynamic video title & thumbnail", strpos($htmlNatElec, 'Verify Test Video') !== false && strpos($htmlNatElec, 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg') !== false);

    // Check Homepage renders Instagram Reels -> Testimonial Videos -> Parent Reflections / Reviews
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/';
    $resHome = $router->dispatch(new Request());
    $htmlHome = $resHome->getBody();
    $posReels = strpos($htmlHome, 'id="instagram-reels-section"');
    $posTestVideos = strpos($htmlHome, 'id="testimonial-videos-section"');
    $posReviews = strpos($htmlHome, 'id="parent-reflections-section"');
    check(
        "Homepage renders 5-card Instagram Reel embed slider & embed.js",
        strpos($htmlHome, 'https://www.instagram.com/reel/TestReel123/embed/') !== false
        && strpos($htmlHome, 'handleReelCardEnter') !== false
        && strpos($htmlHome, 'itemsPerView = (w >= 1024) ? 5') !== false
    );
    check(
        "Homepage renders Testimonial Videos section below Instagram Reels and above Reviews",
        $posTestVideos !== false
        && $posReels !== false
        && $posReviews !== false
        && $posReels < $posTestVideos
        && $posTestVideos < $posReviews
        && strpos($htmlHome, 'Verify Test Testimonial Video') !== false
        && strpos($htmlHome, 'M7lc1UVf-VE') !== false
    );
    check("Homepage Instagram Reels section appears ABOVE Reviews section", $posReels !== false && $posReviews !== false && $posReels < $posReviews);

    // Check Gallery, Videos & News sub-routes dispatch cleanly with HTTP 200 (no 500 TypeErrors)
    foreach (['/gallery', '/videos', '/news/national', '/news/national/press-media', '/news/international', '/news/international/electronic-media', '/news/international/press-media'] as $routeUri) {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = $routeUri;
        $routeRes = $router->dispatch(new Request());
        check("Route {$routeUri} returns HTTP 200", $routeRes->getStatusCode() === 200);
        if ($routeUri === '/news/international/electronic-media') {
            $intlBody = $routeRes->getBody();
            check(
                "International Electronic Media renders all 7 YouTube videos + IG Reel with YouTube titles",
                strpos($intlBody, 'LHphHtx7HnI') !== false
                && strpos($intlBody, 'V9a8jXWz5X8') !== false
                && strpos($intlBody, 'zbgKFqxaJMY') !== false
                && strpos($intlBody, 'mAQ64WsdfOo') !== false
                && strpos($intlBody, 'EUzR9CjgS44') !== false
                && strpos($intlBody, 'H3xttWPswPk') !== false
                && strpos($intlBody, 'cLxQi2ej0yU') !== false
                && strpos($intlBody, 'Dciz8zdiAzh') !== false
                && strpos($intlBody, 'ARV NEWS') !== false
            );
        }
    }

    $mediaYt = VideoService::resolveMediaEntry('https://youtube.com/shorts/V9a8jXWz5X8');
    $mediaIg = VideoService::resolveMediaEntry('https://www.instagram.com/reel/Dciz8zdiAzh/?igsi=MTIz');
    check("resolveMediaEntry resolves YouTube Shorts & Instagram Reel", ($mediaYt['media_id'] ?? '') === 'V9a8jXWz5X8' && ($mediaIg['media_id'] ?? '') === 'ig:Dciz8zdiAzh');
} finally {
    Database::query("DELETE FROM videos WHERE id = :id", ['id' => $vidId]);
    Database::query("DELETE FROM videos WHERE id = :id", ['id' => $tVidId]);
    Database::query("DELETE FROM instagram_reels WHERE id = :id", ['id' => $reelId]);
}

echo "\nRESULT: {$pass} Passed | {$fail} Failed\n";
exit($fail > 0 ? 1 : 0);
