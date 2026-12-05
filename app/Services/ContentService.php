<?php

namespace App\Services;

use App\Core\Database;

class ContentService
{
    public static function getHeaderMenu(): array
    {
        $menu = CacheService::remember('content_header_menu_v2', 3600, function () {
            try {
                $items = Database::fetchAll(
                    "SELECT * FROM menu_items WHERE position = 'HEADER' AND is_active = 1 ORDER BY sort_order ASC"
                );

                // Build parent-child tree
                $tree = [];
                $lookup = [];
                foreach ($items as $item) {
                    $item['children'] = [];
                    $lookup[$item['id']] = $item;
                }

                foreach ($lookup as $id => &$item) {
                    if ($item['parent_id'] && isset($lookup[$item['parent_id']])) {
                        $lookup[$item['parent_id']]['children'][] = &$item;
                    } else {
                        $tree[] = &$item;
                    }
                }

                if (!empty($tree)) {
                    return static::normalizeNewsSubmenus($tree);
                }
            } catch (\Throwable $e) {}

            // Fallback default menu items
            return [
                ['title' => 'Home', 'url' => '/', 'children' => []],
                ['title' => 'About', 'url' => '/about', 'children' => []],
                [
                    'title' => 'Journey',
                    'url' => '#',
                    'children' => [
                        ['title' => 'National Journey', 'url' => '/journey/national'],
                        ['title' => 'International Journey', 'url' => '/journey/international'],
                    ],
                ],
                ['title' => 'Awards', 'url' => '/awards', 'children' => []],
                ['title' => 'Gallery', 'url' => '/gallery', 'children' => []],
                ['title' => 'Dance Stories', 'url' => '/blogs', 'children' => []],
                [
                    'title' => 'News',
                    'url' => '#',
                    'children' => [
                        [
                            'title' => 'National News',
                            'url' => '/news/national',
                            'children' => [
                                ['title' => 'Electronic Media', 'url' => '/news/national/electronic-media', 'children' => []],
                                ['title' => 'Press Media', 'url' => '/news/national/press-media', 'children' => []],
                            ],
                        ],
                        [
                            'title' => 'International News',
                            'url' => '/news/international',
                            'children' => [
                                ['title' => 'Electronic Media', 'url' => '/news/international/electronic-media', 'children' => []],
                                ['title' => 'Press Media', 'url' => '/news/international/press-media', 'children' => []],
                            ],
                        ],
                    ],
                ],
                ['title' => 'Contact', 'url' => '/contact', 'children' => []],
            ];
        });

        return static::normalizeNewsSubmenus($menu);
    }

    /**
     * Ensure National and International News always have Electronic Media & Press Media sub-items.
     */
    protected static function normalizeNewsSubmenus(array $tree): array
    {
        foreach ($tree as &$item) {
            $titleLower = strtolower(trim((string)($item['title'] ?? '')));
            $isNews = ($titleLower === 'news') || str_contains($titleLower, 'news');
            if ($isNews && !empty($item['children'])) {
                foreach ($item['children'] as &$child) {
                    if (!empty($child['children'])) {
                        continue;
                    }
                    $childUrl = rtrim(strtolower(trim((string)($child['url'] ?? ''))), '/');
                    $childTitle = strtolower(trim((string)($child['title'] ?? '')));
                    if ($childUrl === '/news/national' || ($childTitle === 'national' && $childUrl !== '/journey/national')) {
                        $child['children'] = [
                            ['title' => 'Electronic Media', 'url' => '/news/national/electronic-media', 'children' => []],
                            ['title' => 'Press Media', 'url' => '/news/national/press-media', 'children' => []],
                        ];
                    } elseif ($childUrl === '/news/international' || ($childTitle === 'international' && $childUrl !== '/journey/international')) {
                        $child['children'] = [
                            ['title' => 'Electronic Media', 'url' => '/news/international/electronic-media', 'children' => []],
                            ['title' => 'Press Media', 'url' => '/news/international/press-media', 'children' => []],
                        ];
                    }
                }
            }
        }
        return $tree;
    }

    public static function getFooterMenu(): array
    {
        return CacheService::remember('content_footer_menu', 3600, function () {
            try {
                $items = Database::fetchAll(
                    "SELECT * FROM menu_items WHERE position = 'FOOTER' AND is_active = 1 ORDER BY sort_order ASC"
                );
                if (!empty($items)) return $items;
            } catch (\Throwable $e) {}

            return [
                ['title' => 'Home', 'url' => '/'],
                ['title' => 'About Us', 'url' => '/about'],
                ['title' => 'National Journey', 'url' => '/journey/national'],
                ['title' => 'International Journey', 'url' => '/journey/international'],
                ['title' => 'Awards & Records', 'url' => '/awards'],
                ['title' => 'Photo Gallery', 'url' => '/gallery'],
                ['title' => 'Dance Stories', 'url' => '/blogs'],
                ['title' => 'Contact Us', 'url' => '/contact'],
            ];
        });
    }

    public static function getSettings(): array
    {
        return CacheService::remember('content_settings', 3600, function () {
            try {
                $rows = Database::fetchAll("SELECT setting_key, setting_value FROM website_settings");
                $settings = [];
                foreach ($rows as $r) {
                    $settings[$r['setting_key']] = $r['setting_value'];
                }
                if (!empty($settings)) {
                    // Aliases for template convenience and backwards compatibility
                    if (!isset($settings['phone_primary']) && isset($settings['primary_phone'])) {
                        $settings['phone_primary'] = $settings['primary_phone'];
                    }
                    if (!isset($settings['phone_secondary']) && isset($settings['secondary_phone'])) {
                        $settings['phone_secondary'] = $settings['secondary_phone'];
                    }
                    if (!isset($settings['email']) && isset($settings['official_email'])) {
                        $settings['email'] = $settings['official_email'];
                    }
                    return $settings;
                }
            } catch (\Throwable $e) {}

            return [
                'phone_primary' => '+91 91738 78750',
                'phone_secondary' => '+91 72280 53232',
                'email' => 'dynamicechildrenacademy@gmail.com',
                'address_nikol' => 'VAIKUNTH COMPLEX, NR RASPAN ARCADE, NIKOL.',
                'director_name' => 'Shri Tirthraj Trivedi',
                'instagram_url' => 'https://www.instagram.com/dynamice_children_academy/',
                'youtube_url' => 'https://www.youtube.com',
                'founding_year' => '1998',
            ];
        });
    }

    public static function getBranches(): array
    {
        return CacheService::remember('content_branches', 3600, function () {
            try {
                $branches = Database::fetchAll("SELECT * FROM branches ORDER BY sort_order ASC");
                if (!empty($branches)) return $branches;
            } catch (\Throwable $e) {}

            return [
                [
                    'branch_name' => 'Nikol Branch',
                    'address_line1' => 'VAIKUNTH COMPLEX, NR RASPAN ARCADE, NIKOL.',
                    'city' => 'Ahmedabad',
                    'state' => 'Gujarat',
                    'phone_primary' => '+91 91738 78750',
                    'timing_info' => 'Mon - Sat: 9:00 AM - 8:00 PM',
                ],
                [
                    'branch_name' => 'Bapunagar Branch',
                    'address_line1' => '204, CENTRE POINT, INDIA COLONY ROAD, BAPUNAGAR.',
                    'city' => 'Ahmedabad',
                    'state' => 'Gujarat',
                    'phone_primary' => '+91 72280 53232',
                    'timing_info' => 'Mon - Sat: 9:00 AM - 8:00 PM',
                ]
            ];
        });
    }

    /**
     * Fetch the Admin-managed website startup image popup settings.
     */
    public static function getWelcomePopup(): array
    {
        $defaults = [
            'is_active' => false,
            'image_url' => '',
            'title' => '',
            'link_url' => '',
            'delay_ms' => 2000,
        ];

        return CacheService::remember('content_welcome_popup', 3600, function () use ($defaults) {
            try {
                $row = Database::fetchOne(
                    "SELECT setting_value FROM website_settings WHERE setting_key = 'website_welcome_popup' LIMIT 1"
                );
                if ($row && !empty($row['setting_value'])) {
                    $decoded = json_decode((string)$row['setting_value'], true);
                    if (is_array($decoded)) {
                        return [
                            'is_active' => !empty($decoded['is_active']),
                            'image_url' => trim((string)($decoded['image_url'] ?? '')),
                            'title' => trim((string)($decoded['title'] ?? '')),
                            'link_url' => trim((string)($decoded['link_url'] ?? '')),
                            'delay_ms' => max(0, min(15000, (int)($decoded['delay_ms'] ?? 2000))),
                        ];
                    }
                }
            } catch (\Throwable $e) {
                // Return defaults if table unavailable
            }
            return $defaults;
        });
    }

    /**
     * Persist website startup image popup settings into website_settings and clear cache.
     */
    public static function saveWelcomePopup(array $payload): void
    {
        $clean = [
            'is_active' => !empty($payload['is_active']),
            'image_url' => trim((string)($payload['image_url'] ?? '')),
            'title' => trim((string)($payload['title'] ?? '')),
            'link_url' => trim((string)($payload['link_url'] ?? '')),
            'delay_ms' => max(0, min(15000, (int)($payload['delay_ms'] ?? 2000))),
        ];

        $json = json_encode($clean, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        Database::query(
            "INSERT INTO website_settings (setting_key, setting_value, setting_type, description, updated_at)
             VALUES ('website_welcome_popup', :val, 'TEXT', 'Startup welcome image popup configuration', NOW())
             ON DUPLICATE KEY UPDATE setting_value = :val_upd, updated_at = NOW()",
            ['val' => $json, 'val_upd' => $json]
        );
        CacheService::flush();
    }
}
