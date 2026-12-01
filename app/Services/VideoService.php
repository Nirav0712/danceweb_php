<?php

namespace App\Services;

use App\Core\Database;

class VideoService
{
    public const SCOPES = ['NATIONAL', 'INTERNATIONAL', 'GALLERY', 'ALL'];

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
                    scope ENUM('NATIONAL', 'INTERNATIONAL', 'GALLERY', 'ALL') NOT NULL DEFAULT 'NATIONAL',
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
     * Fetch public active YouTube videos by optional scope.
     */
    public static function getPublicVideos(?string $scope = null): array
    {
        static::ensureTablesExist();

        try {
            if ($scope && in_array(strtoupper($scope), ['NATIONAL', 'INTERNATIONAL', 'GALLERY'], true)) {
                $upper = strtoupper($scope);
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
