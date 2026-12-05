<?php

namespace App\Services;

use App\Core\Database;

class VideoService
{
    public const SCOPES = ['NATIONAL', 'INTERNATIONAL', 'GALLERY', 'TESTIMONIAL', 'ALL'];

    /**
     * Ensure videos and instagram_reels tables exist (safe for fresh/remote deployments).
     */
    public static function ensureTablesExist(): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            $pdo = Database::getConnection();
            $pdo->exec(
                "CREATE TABLE IF NOT EXISTS videos (
                    id INT NOT NULL AUTO_INCREMENT,
                    title VARCHAR(255) NOT NULL,
                    description TEXT NULL,
                    youtube_url VARCHAR(500) NOT NULL,
                    youtube_video_id VARCHAR(50) NOT NULL,
                    thumbnail_url VARCHAR(500) NOT NULL,
                    scope ENUM('NATIONAL', 'INTERNATIONAL', 'GALLERY', 'TESTIMONIAL', 'ALL') NOT NULL DEFAULT 'NATIONAL',
                    sort_order INT NOT NULL DEFAULT 0,
                    is_active TINYINT(1) NOT NULL DEFAULT 1,
                    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
                    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
                    PRIMARY KEY (id),
                    INDEX videos_scope_is_active_sort_order_idx (scope, is_active, sort_order)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            );

            $pdo->exec(
                "CREATE TABLE IF NOT EXISTS instagram_reels (
                    id INT NOT NULL AUTO_INCREMENT,
                    title VARCHAR(255) NOT NULL,
                    caption TEXT NULL,
                    media_type VARCHAR(20) NOT NULL DEFAULT 'INSTAGRAM',
                    reel_url VARCHAR(500) NULL,
                    shortcode VARCHAR(100) NULL,
                    video_url VARCHAR(500) NULL,
                    sort_order INT NOT NULL DEFAULT 0,
                    is_active TINYINT(1) NOT NULL DEFAULT 1,
                    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
                    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
                    PRIMARY KEY (id),
                    INDEX instagram_reels_is_active_sort_order_idx (is_active, sort_order)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            );

            // Ensure new columns exist on already-created instagram_reels tables
            $cols = $pdo->query("SHOW COLUMNS FROM instagram_reels")->fetchAll(\PDO::FETCH_COLUMN);
            if (!in_array('media_type', $cols, true)) {
                $pdo->exec("ALTER TABLE instagram_reels ADD COLUMN media_type VARCHAR(20) NOT NULL DEFAULT 'INSTAGRAM' AFTER caption");
            }
            if (!in_array('video_url', $cols, true)) {
                $pdo->exec("ALTER TABLE instagram_reels ADD COLUMN video_url VARCHAR(500) NULL AFTER shortcode");
            }
            $pdo->exec("ALTER TABLE instagram_reels MODIFY COLUMN reel_url VARCHAR(500) NULL, MODIFY COLUMN shortcode VARCHAR(100) NULL");

            // Ensure videos.scope ENUM includes TESTIMONIAL on existing databases
            $scopeCol = $pdo->query("SHOW COLUMNS FROM videos LIKE 'scope'")->fetch(\PDO::FETCH_ASSOC);
            if ($scopeCol && stripos((string)($scopeCol['Type'] ?? ''), 'TESTIMONIAL') === false) {
                $pdo->exec("ALTER TABLE videos MODIFY COLUMN scope ENUM('NATIONAL', 'INTERNATIONAL', 'GALLERY', 'TESTIMONIAL', 'ALL') NOT NULL DEFAULT 'NATIONAL'");
            }
        } catch (\Throwable $e) {
            // Silently ignore if DB unavailable during static checks
        }
    }

    /**
     * Validates a YouTube URL and extracts its 11-character Video ID.
     */
    public static function extractYouTubeVideoId(string $rawUrl): ?string
    {
        $trimmed = trim($rawUrl);
        if ($trimmed === '') {
            return null;
        }

        if (!preg_match('#^https?://#i', $trimmed)) {
            $trimmed = 'https://' . $trimmed;
        }

        $parts = @parse_url($trimmed);
        if (!$parts || empty($parts['host'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        $allowedHosts = [
            'youtu.be',
            'www.youtu.be',
            'youtube.com',
            'www.youtube.com',
            'm.youtube.com',
            'youtube-nocookie.com',
            'www.youtube-nocookie.com',
        ];

        if (!in_array($host, $allowedHosts, true)) {
            return null;
        }

        $videoId = null;
        $path = $parts['path'] ?? '';

        if (str_ends_with($host, 'youtu.be')) {
            $segments = array_values(array_filter(explode('/', $path)));
            $videoId = $segments[0] ?? null;
        } else {
            $query = [];
            if (!empty($parts['query'])) {
                parse_str($parts['query'], $query);
            }
            if (!empty($query['v'])) {
                $videoId = (string) $query['v'];
            } else {
                $segments = array_values(array_filter(explode('/', $path)));
                if (count($segments) >= 2 && in_array($segments[0], ['shorts', 'embed', 'live', 'v'], true)) {
                    $videoId = $segments[1];
                }
            }
        }

        if ($videoId && preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId)) {
            return $videoId;
        }

        return null;
    }

    public static function getYouTubeThumbnailUrl(string $videoId): string
    {
        return "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg";
    }

    public static function getYouTubeEmbedUrl(string $videoId, bool $autoplay = true): string
    {
        $auto = $autoplay ? '1' : '0';
        return "https://www.youtube.com/embed/{$videoId}?rel=0&modestbranding=1&autoplay={$auto}";
    }

    /**
     * Validates an Instagram Reel/Post URL and extracts its shortcode.
     */
    public static function extractInstagramShortcode(string $rawUrl): ?string
    {
        $trimmed = trim($rawUrl);
        if ($trimmed === '') {
            return null;
        }

        if (!preg_match('#^https?://#i', $trimmed)) {
            $trimmed = 'https://' . $trimmed;
        }

        $parts = @parse_url($trimmed);
        if (!$parts || empty($parts['host'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        if (!in_array($host, ['instagram.com', 'www.instagram.com', 'm.instagram.com'], true)) {
            return null;
        }

        $path = $parts['path'] ?? '';
        if (preg_match('#^/(?:[A-Za-z0-9._]+/)?(reel|reels|p|tv)/([A-Za-z0-9_-]+)#', $path, $matches)) {
            return $matches[2];
        }

        return null;
    }

    public static function getInstagramEmbedUrl(string $shortcode): string
    {
        return "https://www.instagram.com/reel/{$shortcode}/embed/";
    }

    /**
     * Resolve a YouTube or Instagram Reel URL into a normalized media payload for the videos table.
     */
    public static function resolveMediaEntry(string $rawUrl): ?array
    {
        $ytId = static::extractYouTubeVideoId($rawUrl);
        if ($ytId) {
            return [
                'platform' => 'YOUTUBE',
                'media_id' => $ytId,
                'thumbnail_url' => static::getYouTubeThumbnailUrl($ytId),
            ];
        }

        $igCode = static::extractInstagramShortcode($rawUrl);
        if ($igCode) {
            return [
                'platform' => 'INSTAGRAM',
                'media_id' => 'ig:' . $igCode,
                'thumbnail_url' => '/internatimg/Romania%202026/DSC03173.jpg.jpeg',
            ];
        }

        return null;
    }

    /**
     * One-time idempotent seed of curated International Electronic Media items into `videos`
     * so they appear on /news/international/electronic-media and can be managed in /admin/videos.
     */
    public static function ensureInternationalMediaSeeded(): void
    {
        static $seeded = false;
        if ($seeded) {
            return;
        }
        $seeded = true;
        static::ensureTablesExist();

        try {
            $flag = Database::fetchOne(
                "SELECT setting_value FROM website_settings WHERE setting_key = 'intl_electronic_media_seeded_v1' LIMIT 1"
            );
            if ($flag && $flag['setting_value'] === '1') {
                return;
            }

            $defaults = [
                [
                    'title' => 'અમદાવાદના ડાયનામાઈસ ચિલ્ડ્રન એકેડમીના બાળકોની અનોખી સિદ્ધિ હાંસલ કરી',
                    'url' => 'https://youtu.be/LHphHtx7HnI?si=3PRQIOLfahZ2du0x',
                    'media_id' => 'LHphHtx7HnI',
                    'thumb' => 'https://img.youtube.com/vi/LHphHtx7HnI/hqdefault.jpg',
                ],
                [
                    'title' => 'Ahmedabad રોમાનિયાના આંતરરાષ્ટ્રીય ચિલ્ડ્રન ફેસ્ટિવલમાં ગુંજ્યો ગુજરાતનો ડંકો || ARV NEWS ||',
                    'url' => 'https://youtube.com/shorts/V9a8jXWz5X8?si=BdNmE5ut1hudXh3F',
                    'media_id' => 'V9a8jXWz5X8',
                    'thumb' => 'https://img.youtube.com/vi/V9a8jXWz5X8/hqdefault.jpg',
                ],
                [
                    'title' => 'ડાયનામાઈસ ચિલ્ડ્રન એકેડમીના બાળકોની અનોખી સિદ્ધિ ફેસ્ટિવલમાં મળ્યો ઉત્સાહભર્યો પ્રતિસાદ',
                    'url' => 'https://youtu.be/zbgKFqxaJMY?si=fc4ZtoKXdseI9dm9',
                    'media_id' => 'zbgKFqxaJMY',
                    'thumb' => 'https://img.youtube.com/vi/zbgKFqxaJMY/hqdefault.jpg',
                ],
                [
                    'title' => 'અમદાવાદના ડાયનામાઈસ ચિલ્ડ્રન એકેડમીના બાળકોએ રોમાનિયાના આંતરરાષ્ટ્રીય ચિલ્ડ્રન ફેસ્ટિવલમા ઝાંખી રજૂ',
                    'url' => 'https://youtu.be/mAQ64WsdfOo?si=S-L1UC-l0mj69PRT',
                    'media_id' => 'mAQ64WsdfOo',
                    'thumb' => 'https://img.youtube.com/vi/mAQ64WsdfOo/hqdefault.jpg',
                ],
                [
                    'title' => '#amdavad |રોમાનિયાના આંતરરાષ્ટ્રીય ચિલ્ડ્રન ફેસ્ટિવલમાં ગુજરાતની સંસ્કૃતિની ઝાંખી.| #drashtikonnews',
                    'url' => 'https://youtu.be/EUzR9CjgS44?si=iYB6CqxyInGMcra',
                    'media_id' => 'EUzR9CjgS44',
                    'thumb' => 'https://img.youtube.com/vi/EUzR9CjgS44/hqdefault.jpg',
                ],
                [
                    'title' => 'गुजरात ॥ अहमदाबाद में डाइनेमाइज़ चिल्ड्रन एकेडमी के बच्चों ने रोमानिया में हुए इंटरनेशनल चिल्ड्रन…',
                    'url' => 'https://youtu.be/H3xttWPswPk',
                    'media_id' => 'H3xttWPswPk',
                    'thumb' => 'https://img.youtube.com/vi/H3xttWPswPk/hqdefault.jpg',
                ],
                [
                    'title' => 'ગુજરાતના બાળકોનો રોમાનિયામાં ડંકો! આંતરરાષ્ટ્રીય ચિલ્ડ્રન ફેસ્ટિવલમા ગુજરાતી સંસ્કૃતિની શાનદાર રજૂઆત',
                    'url' => 'https://youtu.be/cLxQi2ej0yU?si=YrZ15Zxo_awZPYFH',
                    'media_id' => 'cLxQi2ej0yU',
                    'thumb' => 'https://img.youtube.com/vi/cLxQi2ej0yU/hqdefault.jpg',
                ],
                [
                    'title' => 'Dynamice Children Academy — International Stage Reel (@dynamice_academy)',
                    'url' => 'https://www.instagram.com/reel/Dciz8zdiAzh/?igsi=MTIzdzdkM20wcHNtOA==',
                    'media_id' => 'ig:Dciz8zdiAzh',
                    'thumb' => '/internatimg/Romania%202026/DSC03173.jpg.jpeg',
                ],
            ];

            $existing = Database::fetchAll(
                "SELECT youtube_video_id FROM videos WHERE scope IN ('INTERNATIONAL', 'ALL')"
            );
            $existingIds = [];
            foreach ($existing as $row) {
                $existingIds[(string)$row['youtube_video_id']] = true;
            }

            $sort = 1;
            foreach ($defaults as $item) {
                if (isset($existingIds[$item['media_id']])) {
                    $sort++;
                    continue;
                }
                Database::query(
                    "INSERT INTO videos (title, description, youtube_url, youtube_video_id, thumbnail_url, scope, sort_order, is_active, created_at, updated_at)
                     VALUES (:title, :desc, :url, :vid, :thumb, 'INTERNATIONAL', :sort, 1, NOW(), NOW())",
                    [
                        'title' => $item['title'],
                        'desc' => null,
                        'url' => $item['url'],
                        'vid' => $item['media_id'],
                        'thumb' => $item['thumb'],
                        'sort' => $sort++,
                    ]
                );
            }

            Database::query(
                "INSERT INTO website_settings (setting_key, setting_value, setting_type, description, updated_at)
                 VALUES ('intl_electronic_media_seeded_v1', '1', 'TEXT', 'Initial International Electronic Media videos seeded', NOW())
                 ON DUPLICATE KEY UPDATE setting_value = '1', updated_at = NOW()"
            );
        } catch (\Throwable $e) {
            // Silently ignore if DB unavailable
        }
    }

    /**
     * Fetch public active YouTube videos by optional scope.
     */
    public static function getPublicVideos(?string $scope = null): array
    {
        static::ensureTablesExist();
        static::ensureInternationalMediaSeeded();

        try {
            $upper = strtoupper((string)$scope);
            if ($upper === 'TESTIMONIAL') {
                return Database::fetchAll(
                    "SELECT * FROM videos WHERE is_active = 1 AND scope = 'TESTIMONIAL' ORDER BY sort_order ASC, id DESC"
                );
            }
            if ($scope && in_array($upper, ['NATIONAL', 'INTERNATIONAL', 'GALLERY'], true)) {
                return Database::fetchAll(
                    "SELECT * FROM videos WHERE is_active = 1 AND scope IN (:scope, 'ALL') ORDER BY sort_order ASC, id DESC",
                    ['scope' => $upper]
                );
            }

            return Database::fetchAll(
                "SELECT * FROM videos WHERE is_active = 1 ORDER BY sort_order ASC, id DESC"
            );
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Fetch public active Instagram Reels.
     */
    public static function getPublicReels(int $limit = 12): array
    {
        static::ensureTablesExist();

        try {
            return Database::fetchAll(
                "SELECT * FROM instagram_reels WHERE is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT " . max(1, $limit)
            );
        } catch (\Throwable $e) {
            return [];
        }
    }
}
