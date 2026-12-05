<?php

namespace App\Services;

use App\Core\Database;

class NationalJourneyService
{
    private const SEED_SETTING_KEY = 'national_journey_2003_2025_v1';

    /**
     * Exact 28 National Journey milestones ordered reverse from 2025 (year28.jpg) down to 2003 (year1.jpg).
     */
    public static function getDefaultEvents(): array
    {
        return [
            [
                'sort_order' => 1,
                'year' => 2025,
                'title' => 'Annual Fiesta 2025 — A New Dawn Stage Showcase',
                'festival_name' => 'Dynamice Annual Fiesta',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 45,
                'cover_image_url' => '/assets/national/year28.jpg',
                'description' => 'Contemporary and thematic transformation showcase by Dynamice Children Academy young artists at Annual Fiesta 2025.',
            ],
            [
                'sort_order' => 2,
                'year' => 2024,
                'title' => 'Divine Krishna & Peacock Ensemble 2024',
                'festival_name' => 'National Cultural Showcase',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 40,
                'cover_image_url' => '/assets/national/year27.jpg',
                'description' => 'Vibrant classical-folk fusion tableau celebrating Indian devotional heritage on grand national stage in 2024.',
            ],
            [
                'sort_order' => 3,
                'year' => 2023,
                'title' => 'Dynamice Star Awards 2023 — Runway & Poise',
                'festival_name' => 'Dynamice Star Awards',
                'city' => 'Gujarat',
                'country' => 'India',
                'participants_count' => 35,
                'cover_image_url' => '/assets/national/year26.jpg',
                'description' => 'Junior personality, runway poise, and performing talent celebration at Dynamice Star Awards 2023.',
            ],
            [
                'sort_order' => 4,
                'year' => 2023,
                'title' => 'Heritage Folk Fusion Recital 2023',
                'festival_name' => 'National Folk Dance Showcase',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 36,
                'cover_image_url' => '/assets/national/year25.jpg',
                'description' => 'Synchronized traditional costume ensemble highlighting cultural discipline and rhythm in 2023.',
            ],
            [
                'sort_order' => 5,
                'year' => 2022,
                'title' => 'Grand Open-Air Mass Formation 2022',
                'festival_name' => 'Dynamice Star Awards Mega Event',
                'city' => 'Gujarat',
                'country' => 'India',
                'participants_count' => 150,
                'cover_image_url' => '/assets/national/year24.jpg',
                'description' => 'Large-scale patriotic and cultural mass recital with over 150 young academy performers in 2022.',
            ],
            [
                'sort_order' => 6,
                'year' => 2022,
                'title' => 'Stage Confidence & Modeling Showcase 2022',
                'festival_name' => 'Youth Talent Showcase',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 28,
                'cover_image_url' => '/assets/national/year23.jpg',
                'description' => 'Poised stage walk and personality grooming presentation under professional spotlight in 2022.',
            ],
            [
                'sort_order' => 7,
                'year' => 2022,
                'title' => 'Contemporary Spotlight Ensemble 2022',
                'festival_name' => 'Annual Performing Arts Meet',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 30,
                'cover_image_url' => '/assets/national/year22.jpg',
                'description' => 'Precision geometric stage formation and modern choreography performance in 2022.',
            ],
            [
                'sort_order' => 8,
                'year' => 2020,
                'title' => 'Dynamice Star Awards 2020 — Golden Rhythm',
                'festival_name' => 'Dynamice Star Awards',
                'city' => 'Gujarat',
                'country' => 'India',
                'participants_count' => 32,
                'cover_image_url' => '/assets/national/year21.jpg',
                'description' => 'Joyful youth group choreography celebrating stage confidence and musical timing in 2020.',
            ],
            [
                'sort_order' => 9,
                'year' => 2019,
                'title' => 'Western Fusion Gold Choreography 2019',
                'festival_name' => 'National Stage Festival',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 28,
                'cover_image_url' => '/assets/national/year20.jpg',
                'description' => 'Dynamic jazz-western ensemble performance by young academy dancers in 2019.',
            ],
            [
                'sort_order' => 10,
                'year' => 2018,
                'title' => 'Summer Masti 2018 — Radha Krishna Ras',
                'festival_name' => 'Summer Masti Cultural Festival',
                'city' => 'Gujarat',
                'country' => 'India',
                'participants_count' => 24,
                'cover_image_url' => '/assets/national/year19.jpg',
                'description' => 'Expressive classical Radha-Krishna duet and traditional dance tableau at Summer Masti 2018.',
            ],
            [
                'sort_order' => 11,
                'year' => 2018,
                'title' => 'Spiritual Buddha Peace Tableau 2018',
                'festival_name' => 'Dynamice Star Awards',
                'city' => 'Gujarat',
                'country' => 'India',
                'participants_count' => 34,
                'cover_image_url' => '/assets/national/year18.jpg',
                'description' => 'Meditative theatrical dance presentation depicting harmony, mindfulness, and Indian values in 2018.',
            ],
            [
                'sort_order' => 12,
                'year' => 2017,
                'title' => 'High-Energy Acrobatics & Freestyle Finale 2017',
                'festival_name' => 'Dynamice Star Awards',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 30,
                'cover_image_url' => '/assets/national/year17.jpg',
                'description' => 'Explosive athletic jumps, stage energy, and synchronized youth choreography in 2017.',
            ],
            [
                'sort_order' => 13,
                'year' => 2016,
                'title' => 'Traditional Gujarati Folk Garba Showcase 2016',
                'festival_name' => 'Cultural Heritage Utsav',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 42,
                'cover_image_url' => '/assets/national/year16.jpg',
                'description' => 'Colorful traditional Bandhani costumes and authentic folk steps performed by academy girls in 2016.',
            ],
            [
                'sort_order' => 14,
                'year' => 2015,
                'title' => 'Vibrant Folk Raas Presentation 2015',
                'festival_name' => 'Dynamice Star Awards',
                'city' => 'Gujarat',
                'country' => 'India',
                'participants_count' => 36,
                'cover_image_url' => '/assets/national/year15.jpg',
                'description' => 'Graceful Gujarati Garba and regional folk choreography celebrated onstage in 2015.',
            ],
            [
                'sort_order' => 15,
                'year' => 2014,
                'title' => 'Classical & Semi-Classical Stage Showcase 2014',
                'festival_name' => 'Dynamice Star Awards',
                'city' => 'Gujarat',
                'country' => 'India',
                'participants_count' => 30,
                'cover_image_url' => '/assets/national/year14.jpg',
                'description' => 'Poised classical hand mudras and traditional lehenga costumes on stage in 2014.',
            ],
            [
                'sort_order' => 16,
                'year' => 2013,
                'title' => 'Gujarati Traditional Dance Ensemble 2013',
                'festival_name' => 'Regional Folk Showcase',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 32,
                'cover_image_url' => '/assets/national/year13.jpg',
                'description' => 'Mirror-work folk costumes and lively regional dance rhythms presented in 2013.',
            ],
            [
                'sort_order' => 17,
                'year' => 2013,
                'title' => '10 Years Completion Celebration Showcase 2013',
                'festival_name' => 'Decade Milestone Gala',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 50,
                'cover_image_url' => '/assets/national/year12.jpg',
                'description' => 'Founder Tirthraj Trivedi with academy performers celebrating 10 years of excellence in 2013.',
            ],
            [
                'sort_order' => 18,
                'year' => 2012,
                'title' => 'Hyper Parenting — Social Theme Production 2012',
                'festival_name' => '10th Year Cultural Showcase',
                'city' => 'Gujarat',
                'country' => 'India',
                'participants_count' => 38,
                'cover_image_url' => '/assets/national/year11.jpg',
                'description' => 'Meaningful social storytelling through traditional dance drama on nurturing childhood in 2012.',
            ],
            [
                'sort_order' => 19,
                'year' => 2011,
                'title' => 'Divine Krishna Theatre Tableau 2011',
                'festival_name' => 'Annual Cultural Stage',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 28,
                'cover_image_url' => '/assets/national/year10.jpg',
                'description' => 'Dramatic mythological choreography featuring silver-painted ensemble backdrop in 2011.',
            ],
            [
                'sort_order' => 20,
                'year' => 2011,
                'title' => 'Patriotic Tricolor Human Pyramid 2011',
                'festival_name' => 'National Unity Performance',
                'city' => 'Gujarat',
                'country' => 'India',
                'participants_count' => 45,
                'cover_image_url' => '/assets/national/year9.jpg',
                'description' => 'Iconic saffron-white-green Ashoka Chakra human formation saluting India in 2011.',
            ],
            [
                'sort_order' => 21,
                'year' => 2010,
                'title' => 'Experimental Creative Concept Dance 2010',
                'festival_name' => 'Tirthraj Entertainment Stage',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 26,
                'cover_image_url' => '/assets/national/year8.jpg',
                'description' => 'Dramatic blindfolded contemporary ensemble demonstrating spatial coordination in 2010.',
            ],
            [
                'sort_order' => 22,
                'year' => 2009,
                'title' => 'Classical Bharatnatyam Ensemble 2009',
                'festival_name' => 'Dynamice Star Awards',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 24,
                'cover_image_url' => '/assets/national/year7.jpg',
                'description' => 'Traditional silk costumes and disciplined classical mudras presented in 2009.',
            ],
            [
                'sort_order' => 23,
                'year' => 2008,
                'title' => 'Summer Masti Neon Youth Troupe 2008',
                'festival_name' => 'Summer Masti Festival',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 28,
                'cover_image_url' => '/assets/national/year6.jpg',
                'description' => 'High-spirit contemporary youth dance showcase at Summer Masti 2008.',
            ],
            [
                'sort_order' => 24,
                'year' => 2007,
                'title' => 'Vibrant Dynamice Ensemble 2007',
                'festival_name' => 'Vibrant Dynamice Showcase',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 24,
                'cover_image_url' => '/assets/national/year5.jpg',
                'description' => 'Graceful semi-classical synchronization in sea-green costumes at Vibrant Dynamice 2007.',
            ],
            [
                'sort_order' => 25,
                'year' => 2006,
                'title' => 'Patriotic Youth Celebration 2006',
                'festival_name' => 'Tirthraj Entertainment Showcase',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 30,
                'cover_image_url' => '/assets/national/year4.jpg',
                'description' => 'Young performers waving the Indian tricolor in a joyful patriotic celebration in 2006.',
            ],
            [
                'sort_order' => 26,
                'year' => 2005,
                'title' => 'Dynamice Star Awards Early Showcase 2005',
                'festival_name' => 'Dynamice Star Awards',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 22,
                'cover_image_url' => '/assets/national/year3.jpg',
                'description' => 'Dynamic western rhythm performance during the academy’s foundational stage years in 2005.',
            ],
            [
                'sort_order' => 27,
                'year' => 2004,
                'title' => 'Rang Barse Holi Special Production 2004',
                'festival_name' => 'Rang Barse Festival',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 24,
                'cover_image_url' => '/assets/national/year2.jpg',
                'description' => 'Foundational festival stage dance presentation by young academy learners in 2004.',
            ],
            [
                'sort_order' => 28,
                'year' => 2003,
                'title' => 'Children Dance Competition 2003 (Genesis)',
                'festival_name' => 'Children Dance Competition 2003',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'participants_count' => 20,
                'cover_image_url' => '/assets/national/year1.jpg',
                'description' => 'One of the academy’s earliest documented stage milestones from 2003 showcasing young folk and classical talent.',
            ],
        ];
    }

    /**
     * One-time idempotent sync so both local and live Hostinger databases carry all 28 reverse-ordered (2025 -> 2003) photos.
     */
    public static function ensureReverseGallerySeeded(): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;

        try {
            $flag = Database::fetchOne(
                "SELECT setting_value FROM website_settings WHERE setting_key = :k LIMIT 1",
                ['k' => static::SEED_SETTING_KEY]
            );
            if ($flag && $flag['setting_value'] === '1') {
                return;
            }

            // Clean old auto-test / stale starter NATIONAL placeholder rows before seeding full 2025 -> 2003 sequence
            Database::query(
                "DELETE FROM journey_events
                 WHERE event_type = 'NATIONAL'
                   AND (
                        title LIKE 'Test %'
                        OR cover_image_url IS NULL
                        OR cover_image_url IN ('/assets/national/year1.jpg', '/assets/national/year2.jpg', '/assets/national/year3.jpg')
                   )"
            );

            $existing = Database::fetchAll(
                "SELECT cover_image_url FROM journey_events WHERE event_type = 'NATIONAL'"
            );
            $existingUrls = array_flip(array_filter(array_column($existing, 'cover_image_url')));

            foreach (static::getDefaultEvents() as $evt) {
                if (isset($existingUrls[$evt['cover_image_url']])) {
                    continue;
                }
                Database::query(
                    "INSERT INTO journey_events
                     (event_type, title, festival_name, country, city, year, description, cover_image_url, participants_count, sort_order, created_at, updated_at)
                     VALUES ('NATIONAL', :title, :festival, :country, :city, :year, :desc, :img, :count, :sort, NOW(), NOW())",
                    [
                        'title' => $evt['title'],
                        'festival' => $evt['festival_name'],
                        'country' => $evt['country'],
                        'city' => $evt['city'],
                        'year' => (int)$evt['year'],
                        'desc' => $evt['description'],
                        'img' => $evt['cover_image_url'],
                        'count' => (int)$evt['participants_count'],
                        'sort' => (int)$evt['sort_order'],
                    ]
                );
            }

            Database::query(
                "INSERT INTO website_settings (setting_key, setting_value, setting_type, description, updated_at)
                 VALUES (:k, '1', 'TEXT', 'Auto-seeded 28 National Journey 2003-2025 photos in reverse order', NOW())
                 ON DUPLICATE KEY UPDATE setting_value = '1', updated_at = NOW()",
                ['k' => static::SEED_SETTING_KEY]
            );
        } catch (\Throwable $e) {
            \App\Core\Logger::error("NationalJourneyService seed error: " . $e->getMessage());
        }
    }
}
