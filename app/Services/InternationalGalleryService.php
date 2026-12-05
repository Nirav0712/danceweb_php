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
        'romania' => ['code' => 'RO', 'flag' => '/assets/international/ro.png'],
        'ro' => ['code' => 'RO', 'flag' => '/assets/international/ro.png'],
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
     * Merge filesystem internatimg folders with any extra CMS DB events (e.g., created in Admin Panel or custom additions).
     */
    public static function getCombinedPublicData(array $dbEvents = []): array
    {
        $folderEvents = static::getFolderEvents();

        // Map existing folder events for merging with Admin DB entries
        $findMatchingFolderIndex = static function (array $db) use ($folderEvents): ?int {
            $cName = strtoupper(trim((string)($db['country'] ?? '')));
            $cityName = strtoupper(trim((string)($db['city'] ?? '')));
            $codeUpper = strtoupper(trim((string)($db['country_code'] ?? '')));
            $year = (int)($db['year'] ?? 0);

            foreach ($folderEvents as $i => $fe) {
                if ((int)$fe['year'] !== $year) {
                    continue;
                }
                $feCountry = strtoupper($fe['country']);
                $feCode = strtoupper($fe['country_code']);
                if (
                    ($cName !== '' && ($cName === $feCountry || strpos($cName, $feCountry) !== false || strpos($feCountry, $cName) !== false)) ||
                    ($cityName !== '' && ($cityName === $feCountry || strpos($cityName, $feCountry) !== false)) ||
                    ($codeUpper !== '' && $codeUpper === $feCode)
                ) {
                    return $i;
                }
            }
            return null;
        };

        foreach ($dbEvents as $idx => $db) {
            $cName = strtoupper(trim((string)($db['country'] ?? '')));
            $cityName = strtoupper(trim((string)($db['city'] ?? '')));
            $year = (int)($db['year'] ?? 2025);
            $coverUrl = trim((string)($db['cover_image_url'] ?? ''));

            // Skip synthetic fallback leftovers
            if (strpos((string)($db['title'] ?? ''), 'Test ') === 0) {
                continue;
            }
            if (in_array(strtolower($cName), ['turkey', 'thailand'], true) && strpos($coverUrl, '/assets/national/') === 0) {
                continue;
            }

            $matchIdx = $findMatchingFolderIndex($db);
            if ($matchIdx !== null) {
                // Preserve Admin-edited festival name / title & custom uploaded cover photo alongside folder images
                $dbFestival = trim((string)($db['festival_name'] ?? ''));
                $dbTitle = trim((string)($db['title'] ?? ''));
                $chosenFestival = $dbFestival !== '' ? $dbFestival : $dbTitle;
                if ($chosenFestival !== '' && stripos($chosenFestival, ' — ') === false) {
                    $folderEvents[$matchIdx]['festival'] = strtoupper($chosenFestival);
                } elseif ($dbFestival !== '') {
                    $folderEvents[$matchIdx]['festival'] = strtoupper($dbFestival);
                }

                if ($coverUrl !== '' && strpos($coverUrl, '/internatimg/') === false && strpos($coverUrl, '/assets/national/') === false && $coverUrl !== '/assets/gallery/1.jpg') {
                    array_unshift($folderEvents[$matchIdx]['photos'], $coverUrl);
                    $folderEvents[$matchIdx]['photos'] = array_values(array_unique($folderEvents[$matchIdx]['photos']));
                    $folderEvents[$matchIdx]['cover'] = $folderEvents[$matchIdx]['photos'][0];
                }
                continue;
            }

            $displayCountry = $cityName === 'LONDON' ? 'LONDON' : ($cName ?: $cityName ?: 'INTERNATIONAL');
            $flagInfo = static::resolveCountryFlag($displayCountry . ' ' . $cityName, (string)($db['country_code'] ?? ''));
            $finalCover = $coverUrl !== '' ? $coverUrl : '/assets/gallery/1.jpg';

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
                'photos' => [$finalCover],
                'cover' => $finalCover,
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
     * Automatically sync internatimg folders with Admin DB without overwriting custom Admin entries.
     */
    public static function ensureSyncedToDatabase(): void
    {
        static $syncedSignature = null;
        $folderEvents = static::getFolderEvents();
        if (empty($folderEvents)) {
            return;
        }
        $signature = md5(implode('|', array_map(static fn($fe) => $fe['label'] . ':' . count($fe['photos']), $folderEvents)));
        if ($syncedSignature === $signature) {
            return;
        }
        $syncedSignature = $signature;

        try {
            $flag = Database::fetchOne(
                "SELECT setting_value FROM website_settings WHERE setting_key = :k LIMIT 1",
                ['k' => static::SYNC_SETTING_KEY]
            );
            if ($flag && $flag['setting_value'] === $signature) {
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
                        OR (country IN ('Turkey', 'Thailand') AND cover_image_url LIKE '/assets/national/%')
                   )"
            );

            $existing = Database::fetchAll(
                "SELECT id, cover_image_url, country, city, country_code, year FROM journey_events WHERE event_type = 'INTERNATIONAL'"
            );

            $findExistingRow = static function (array $fe) use ($existing): ?array {
                $feCountry = strtoupper($fe['country']);
                $feCode = strtoupper($fe['country_code']);
                $feYear = (int)$fe['year'];
                foreach ($existing as $row) {
                    if ((int)($row['year'] ?? 0) !== $feYear) {
                        continue;
                    }
                    $rc = strtoupper(trim((string)($row['country'] ?? '')));
                    $rCity = strtoupper(trim((string)($row['city'] ?? '')));
                    $rCode = strtoupper(trim((string)($row['country_code'] ?? '')));
                    if (
                        ($rc !== '' && ($rc === $feCountry || strpos($rc, $feCountry) !== false || strpos($feCountry, $rc) !== false)) ||
                        ($rCity !== '' && $rCity === $feCountry) ||
                        ($rCode !== '' && $rCode === $feCode)
                    ) {
                        return $row;
                    }
                }
                return null;
            };

            $sort = 1;
            foreach ($folderEvents as $fe) {
                $existingRow = $findExistingRow($fe);
                if ($existingRow !== null) {
                    if (empty($existingRow['cover_image_url']) && !empty($fe['cover'])) {
                        Database::query(
                            "UPDATE journey_events SET cover_image_url = :img, updated_at = NOW() WHERE id = :id",
                            ['img' => $fe['cover'], 'id' => (int)$existingRow['id']]
                        );
                    }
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
                 VALUES (:k, :val, 'TEXT', 'Auto-synced internatimg folders signature', NOW())
                 ON DUPLICATE KEY UPDATE setting_value = :val, updated_at = NOW()",
                ['k' => static::SYNC_SETTING_KEY, 'val' => $signature]
            );
        } catch (\Throwable $e) {
            \App\Core\Logger::error("InternationalGalleryService sync error: " . $e->getMessage());
        }
    }

    /**
     * Curated YouTube & Instagram Reel highlights showcased on /journey/international.
     */
    public static function getFeaturedMedia(): array
    {
        return [
            [
                'type' => 'YOUTUBE',
                'is_short' => false,
                'video_id' => 'LHphHtx7HnI',
                'url' => 'https://youtu.be/LHphHtx7HnI?si=3PRQIOLfahZ2du0x',
                'thumbnail' => 'https://img.youtube.com/vi/LHphHtx7HnI/hqdefault.jpg',
                'title' => 'અમદાવાદના ડાયનામાઈસ ચિલ્ડ્રન એકેડમીના બાળકોની અનોખી સિદ્ધિ હાંસલ કરી',
            ],
            [
                'type' => 'YOUTUBE',
                'is_short' => true,
                'video_id' => 'V9a8jXWz5X8',
                'url' => 'https://youtube.com/shorts/V9a8jXWz5X8?si=BdNmE5ut1hudXh3F',
                'thumbnail' => 'https://img.youtube.com/vi/V9a8jXWz5X8/hqdefault.jpg',
                'title' => 'Ahmedabad રોમાનિયાના આંતરરાષ્ટ્રીય ચિલ્ડ્રન ફેસ્ટિવલમાં ગુંજ્યો ગુજરાતનો ડંકો || ARV NEWS ||',
            ],
            [
                'type' => 'YOUTUBE',
                'is_short' => false,
                'video_id' => 'zbgKFqxaJMY',
                'url' => 'https://youtu.be/zbgKFqxaJMY?si=fc4ZtoKXdseI9dm9',
                'thumbnail' => 'https://img.youtube.com/vi/zbgKFqxaJMY/hqdefault.jpg',
                'title' => 'ડાયનામાઈસ ચિલ્ડ્રન એકેડમીના બાળકોની અનોખી સિદ્ધિ ફેસ્ટિવલમાં મળ્યો ઉત્સાહભર્યો પ્રતિસાદ',
            ],
            [
                'type' => 'YOUTUBE',
                'is_short' => false,
                'video_id' => 'mAQ64WsdfOo',
                'url' => 'https://youtu.be/mAQ64WsdfOo?si=S-L1UC-l0mj69PRT',
                'thumbnail' => 'https://img.youtube.com/vi/mAQ64WsdfOo/hqdefault.jpg',
                'title' => 'અમદાવાદના ડાયનામાઈસ ચિલ્ડ્રન એકેડમીના બાળકોએ રોમાનિયાના આંતરરાષ્ટ્રીય ચિલ્ડ્રન ફેસ્ટિવલમા ઝાંખી રજૂ',
            ],
            [
                'type' => 'YOUTUBE',
                'is_short' => false,
                'video_id' => 'EUzR9CjgS44',
                'url' => 'https://youtu.be/EUzR9CjgS44?si=iYB6CqxyInGMcra',
                'thumbnail' => 'https://img.youtube.com/vi/EUzR9CjgS44/hqdefault.jpg',
                'title' => '#amdavad |રોમાનિયાના આંતરરાષ્ટ્રીય ચિલ્ડ્રન ફેસ્ટિવલમાં ગુજરાતની સંસ્કૃતિની ઝાંખી.| #drashtikonnews',
            ],
            [
                'type' => 'YOUTUBE',
                'is_short' => false,
                'video_id' => 'H3xttWPswPk',
                'url' => 'https://youtu.be/H3xttWPswPk',
                'thumbnail' => 'https://img.youtube.com/vi/H3xttWPswPk/hqdefault.jpg',
                'title' => 'गुजरात ॥ अहमदाबाद में डाइनेमाइज़ चिल्ड्रन एकेडमी के बच्चों ने रोमानिया में हुए इंटरनेशनल चिल्ड्रन…',
            ],
            [
                'type' => 'YOUTUBE',
                'is_short' => false,
                'video_id' => 'cLxQi2ej0yU',
                'url' => 'https://youtu.be/cLxQi2ej0yU?si=YrZ15Zxo_awZPYFH',
                'thumbnail' => 'https://img.youtube.com/vi/cLxQi2ej0yU/hqdefault.jpg',
                'title' => 'ગુજરાતના બાળકોનો રોમાનિયામાં ડંકો! આંતરરાષ્ટ્રીય ચિલ્ડ્રન ફેસ્ટિવલમા ગુજરાતી સંસ્કૃતિની શાનદાર રજૂઆત',
            ],
            [
                'type' => 'INSTAGRAM',
                'is_short' => true,
                'shortcode' => 'Dciz8zdiAzh',
                'url' => 'https://www.instagram.com/reel/Dciz8zdiAzh/?igsi=MTIzdzdkM20wcHNtOA==',
                'thumbnail' => '/internatimg/Romania%202026/DSC03173.jpg.jpeg',
                'title' => 'Dynamice Children Academy — International Stage Reel (@dynamice_academy)',
            ],
        ];
    }
}
