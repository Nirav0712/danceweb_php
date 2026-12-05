<?php

namespace App\Services;

use App\Core\Database;

class InternationalGalleryService
{
    private const SYNC_SETTING_KEY = 'intl_internatimg_synced_v1';

    /**
     * Curated festival titles & country flags mapped by normalized folder name (e.g. "LONDON 2025").
     */
    private const FOLDER_METADATA = [
        'LONDON 2025' => [
            'year' => 2025,
            'country' => 'LONDON',
            'country_code' => 'GB',
            'city' => 'London',
            'festival' => 'REPRESENTED INDIAN CULTURE',
            'flag' => '/assets/international/gb.png',
        ],
        'LONDON 2024' => [
            'year' => 2024,
            'country' => 'LONDON',
            'country_code' => 'GB',
            'city' => 'London',
            'festival' => 'REPRESENTED INDIAN CULTURE',
            'flag' => '/assets/international/gb.png',
        ],
        'POLAND 2023' => [
            'year' => 2023,
            'country' => 'POLAND',
            'country_code' => 'PL',
            'city' => 'Poland',
            'festival' => "PARTICIPATE TO INTERNATIONAL CHILDREN'S FOLK DANCE FESTIVAL",
            'flag' => '/assets/international/pl.png',
        ],
        'LONDON 2019' => [
            'year' => 2019,
            'country' => 'LONDON',
            'country_code' => 'GB',
            'city' => 'London',
            'festival' => 'REPRESENTED INDIAN CULTURE',
            'flag' => '/assets/international/gb.png',
        ],
        'LONDON 2018' => [
            'year' => 2018,
            'country' => 'LONDON',
            'country_code' => 'GB',
            'city' => 'London',
            'festival' => 'PARTICIPATED IN KINGSTON CARNIVAL',
            'flag' => '/assets/international/gb.png',
        ],
        'FRANCE 2015' => [
            'year' => 2015,
            'country' => 'FRANCE',
            'country_code' => 'FR',
            'city' => 'France',
            'festival' => "INTERNATIONAL CHILDREN'S FOLK DANCE FESTIVAL",
            'flag' => '/assets/international/fr.png',
        ],
        'LONDON 2015' => [
            'year' => 2015,
            'country' => 'LONDON',
            'country_code' => 'GB',
            'city' => 'London',
            'festival' => 'REPRESENTED INDIAN CULTURE',
            'flag' => '/assets/international/gb.png',
        ],
        'LONDON 2012' => [
            'year' => 2012,
            'country' => 'LONDON',
            'country_code' => 'GB',
            'city' => 'London',
            'festival' => 'REPRESENTED INDIAN CULTURE',
            'flag' => '/assets/international/gb.png',
        ],
        'POLAND 2010' => [
            'year' => 2010,
            'country' => 'POLAND',
            'country_code' => 'PL',
            'city' => 'Poland',
            'festival' => "INTERNATIONAL CHILDREN'S FOLK DANCE FESTIVAL",
            'flag' => '/assets/international/pl.png',
        ],
    ];

    private const COUNTRY_FLAG_LOOKUP = [
        'london' => ['code' => 'GB', 'flag' => '/assets/international/gb.png'],
        'uk' => ['code' => 'GB', 'flag' => '/assets/international/gb.png'],
        'united kingdom' => ['code' => 'GB', 'flag' => '/assets/international/gb.png'],
        'england' => ['code' => 'GB', 'flag' => '/assets/international/gb.png'],
        'poland' => ['code' => 'PL', 'flag' => '/assets/international/pl.png'],
        'france' => ['code' => 'FR', 'flag' => '/assets/international/fr.png'],
        'paris' => ['code' => 'FR', 'flag' => '/assets/international/fr.png'],
        'canada' => ['code' => 'CA', 'flag' => '/assets/international/ca.png'],
        'spain' => ['code' => 'ES', 'flag' => '/assets/international/es.png'],
        'czech' => ['code' => 'CZ', 'flag' => '/assets/international/cz.png'],
        'switzerland' => ['code' => 'CH', 'flag' => '/assets/international/ch.png'],
        'germany' => ['code' => 'DE', 'flag' => '/assets/international/de.png'],
        'turkey' => ['code' => 'TR', 'flag' => '/assets/international/tr.png'],
        'oman' => ['code' => 'OM', 'flag' => '/assets/international/om.png'],
        'dubai' => ['code' => 'AE', 'flag' => '/assets/international/ae.png'],
        'uae' => ['code' => 'AE', 'flag' => '/assets/international/ae.png'],
        'china' => ['code' => 'CN', 'flag' => '/assets/international/cn.png'],
        'thailand' => ['code' => 'TH', 'flag' => '/assets/international/th.png'],
        'malaysia' => ['code' => 'MY', 'flag' => '/assets/international/my.png'],
        'singapore' => ['code' => 'SG', 'flag' => '/assets/international/sg.png'],
    ];

    /**
     * Resolve flag URL and ISO code from a country label.
     */
    public static function resolveCountryFlag(string $country, string $explicitCode = ''): array
    {
        $lower = strtolower(trim($country));
        foreach (static::COUNTRY_FLAG_LOOKUP as $needle => $meta) {
            if ($lower !== '' && strpos($lower, $needle) !== false) {
                return $meta;
            }
        }
        $codeUpper = strtoupper(trim($explicitCode));
        $codeLower = strtolower($codeUpper);
        if ($codeLower !== '' && file_exists(ROOT_DIR . '/public/assets/international/' . $codeLower . '.png')) {
            return ['code' => $codeUpper, 'flag' => '/assets/international/' . $codeLower . '.png'];
        }
        return ['code' => $codeUpper ?: 'INTL', 'flag' => '/assets/international/gb.png'];
    }

    /**
     * Dynamically scan public/internatimg/ folders so adding any "COUNTRY YEAR" folder automatically populates the UI.
     */
    public static function getFolderEvents(): array
    {
        $baseDir = ROOT_DIR . '/public/internatimg';
        $items = [];

        if (is_dir($baseDir)) {
            $dirs = scandir($baseDir);
            foreach ($dirs as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }
                $fullDir = $baseDir . '/' . $entry;
                if (!is_dir($fullDir)) {
                    continue;
                }

                $upperName = strtoupper(trim($entry));
                $meta = static::FOLDER_METADATA[$upperName] ?? null;

                if (!$meta) {
                    $year = 2025;
                    if (preg_match('/\b(19\d{2}|20\d{2})\b/', $upperName, $ym)) {
                        $year = (int)$ym[1];
                    }
                    $countryRaw = trim(preg_replace('/\b(19\d{2}|20\d{2})\b/', '', $upperName));
                    $countryRaw = trim(preg_replace('/\s+/', ' ', $countryRaw)) ?: $upperName;
                    $resolvedFlag = static::resolveCountryFlag($countryRaw);

                    $meta = [
                        'year' => $year,
                        'country' => $countryRaw,
                        'country_code' => $resolvedFlag['code'],
                        'city' => ucwords(strtolower($countryRaw)),
                        'festival' => "INTERNATIONAL CULTURAL SHOWCASE — {$upperName}",
                        'flag' => $resolvedFlag['flag'],
                    ];
                }

                // Scan all image files in this folder naturally
                $files = scandir($fullDir);
                $photos = [];
                foreach ($files as $file) {
                    if ($file === '.' || $file === '..') {
                        continue;
                    }
                    if (!preg_match('/\.(jpe?g|png|webp|gif)$/i', $file)) {
                        continue;
                    }
                    $photos[] = '/internatimg/' . rawurlencode($entry) . '/' . rawurlencode($file);
                }
                natsort($photos);
                $photos = array_values($photos);

                $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $upperName));

                $items[] = [
                    'key' => $slug,
                    'folder' => $entry,
                    'label' => $upperName,
                    'year' => (int)$meta['year'],
                    'country' => $meta['country'],
                    'country_code' => $meta['country_code'],
                    'city' => $meta['city'],
                    'festival' => $meta['festival'],
                    'flag' => $meta['flag'],
                    'photos' => $photos,
                    'cover' => $photos[0] ?? '/assets/gallery/1.jpg',
                ];
            }
        }

        // Sort reverse chronologically (2025 down to 2010), France before London on tie (matching screenshot)
        usort($items, function (array $a, array $b) {
            if ($a['year'] !== $b['year']) {
                return $b['year'] <=> $a['year'];
            }
            return strcmp($a['country'], $b['country']);
        });

        return $items;
    }

    /**
     * Merge filesystem internatimg folders with any extra CMS DB events (e.g., created in Admin QA or custom additions).
     */
    public static function getCombinedPublicData(array $dbEvents = []): array
    {
        $folderEvents = static::getFolderEvents();
        $representedLabels = [];
        foreach ($folderEvents as $fe) {
            $representedLabels[$fe['label']] = true;
            $representedLabels[strtoupper($fe['country'] . ' ' . $fe['year'])] = true;
        }

        // Also map any additional DB-only events (e.g. created in Admin Panel for new countries)
        foreach ($dbEvents as $idx => $db) {
            $cName = strtoupper(trim((string)($db['country'] ?? '')));
            $cityName = strtoupper(trim((string)($db['city'] ?? '')));
            $year = (int)($db['year'] ?? 2025);

            // Check if already represented by an internatimg folder
            if (isset($representedLabels[$cName . ' ' . $year]) || isset($representedLabels[$cityName . ' ' . $year])) {
                continue;
            }
            // Skip synthetic fallback leftovers unless explicitly custom
            if (strpos($db['title'] ?? '', 'Test ') === 0) {
                continue;
            }

            $displayCountry = $cityName === 'LONDON' ? 'LONDON' : ($cName ?: $cityName ?: 'INTERNATIONAL');
            $flagInfo = static::resolveCountryFlag($displayCountry . ' ' . $cityName, (string)($db['country_code'] ?? ''));
            $coverUrl = !empty($db['cover_image_url']) ? $db['cover_image_url'] : '/assets/gallery/1.jpg';

            $folderEvents[] = [
                'key' => 'db-' . (int)($db['id'] ?? $idx),
                'folder' => $displayCountry . ' ' . $year,
                'label' => $displayCountry . ' ' . $year,
                'year' => $year,
                'country' => $displayCountry,
                'country_code' => $flagInfo['code'],
                'city' => ucwords(strtolower($displayCountry)),
                'festival' => strtoupper(trim((string)($db['festival_name'] ?: ($db['title'] ?? 'INTERNATIONAL SHOWCASE')))),
                'flag' => $flagInfo['flag'],
                'photos' => [$coverUrl],
                'cover' => $coverUrl,
            ];
        }

        usort($folderEvents, function (array $a, array $b) {
            if ($a['year'] !== $b['year']) {
                return $b['year'] <=> $a['year'];
            }
            return strcmp($a['country'], $b['country']);
        });

        // Build unique country filters ONLY from countries present in the table
        $countryFilters = [];
        foreach ($folderEvents as $ev) {
            $cKey = strtoupper($ev['country']);
            if (!isset($countryFilters[$cKey])) {
                $countryFilters[$cKey] = [
                    'key' => strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $cKey)),
                    'name' => $cKey,
                    'code' => strtolower($ev['country_code']),
                    'flag' => $ev['flag'],
                    'count' => 0,
                ];
            }
            $countryFilters[$cKey]['count']++;
        }

        return [
            'events' => $folderEvents,
            'countries' => array_values($countryFilters),
        ];
    }

    /**
     * One-time idempotent DB sync so Admin /admin/journey/international lists the same 9 folder events cleanly.
     */
    public static function ensureSyncedToDatabase(): void
    {
        static $synced = false;
        if ($synced) {
            return;
        }
        $synced = true;

        try {
            $flag = Database::fetchOne(
                "SELECT setting_value FROM website_settings WHERE setting_key = :k LIMIT 1",
                ['k' => static::SYNC_SETTING_KEY]
            );
            if ($flag && $flag['setting_value'] === '1') {
                return;
            }

            $folderEvents = static::getFolderEvents();
            if (empty($folderEvents)) {
                return;
            }

            // Clean old seeded/test international placeholders
            Database::query(
                "DELETE FROM journey_events
                 WHERE event_type = 'INTERNATIONAL'
                   AND (
                        title LIKE 'Test %'
                        OR festival_name LIKE 'DUBAI GLOBAL VILLAGE FEST%'
                        OR cover_image_url IN ('/assets/international/dubai.jpg', '/assets/international/turkey.jpg', '/assets/international/thailand.jpg', '/assets/homepage/2025UK.jpeg')
                   )"
            );

            $existing = Database::fetchAll(
                "SELECT cover_image_url, country, year FROM journey_events WHERE event_type = 'INTERNATIONAL'"
            );
            $existingKeys = [];
            foreach ($existing as $row) {
                $existingKeys[strtoupper(trim((string)($row['country'] ?? ''))) . '-' . (int)($row['year'] ?? 0)] = true;
            }

            $sort = 1;
            foreach ($folderEvents as $fe) {
                $k = strtoupper($fe['country']) . '-' . $fe['year'];
                if (isset($existingKeys[$k])) {
                    $sort++;
                    continue;
                }
                Database::query(
                    "INSERT INTO journey_events
                     (event_type, title, festival_name, country, country_code, city, year, description, cover_image_url, participants_count, sort_order, created_at, updated_at)
                     VALUES ('INTERNATIONAL', :title, :festival, :country, :code, :city, :year, :desc, :img, :cnt, :sort, NOW(), NOW())",
                    [
                        'title' => $fe['country'] . ' ' . $fe['year'] . ' — ' . ucwords(strtolower($fe['festival'])),
                        'festival' => $fe['festival'],
                        'country' => $fe['country'],
                        'code' => $fe['country_code'],
                        'city' => $fe['city'],
                        'year' => $fe['year'],
                        'desc' => $fe['festival'] . ' (' . count($fe['photos']) . ' documented photographs).',
                        'img' => $fe['cover'],
                        'cnt' => 25,
                        'sort' => $sort++,
                    ]
                );
            }

            Database::query(
                "INSERT INTO website_settings (setting_key, setting_value, setting_type, description, updated_at)
                 VALUES (:k, '1', 'TEXT', 'Auto-synced internatimg folders into International Journey', NOW())
                 ON DUPLICATE KEY UPDATE setting_value = '1', updated_at = NOW()",
                ['k' => static::SYNC_SETTING_KEY]
            );
        } catch (\Throwable $e) {
            \App\Core\Logger::error("InternationalGalleryService sync error: " . $e->getMessage());
        }
    }
}
