<?php

namespace App\Services;

use App\Core\Database;

class DisciplineService
{
    public const THEME_PRESETS = [
        'rose' => [
            'label' => 'Rose / Red-Pink (Service)',
            'pillColor' => 'bg-rose-500 text-white hover:bg-rose-600',
            'activeBg' => 'from-rose-600 via-red-600 to-pink-600',
        ],
        'lime' => [
            'label' => 'Lime / Emerald-Teal (Dance)',
            'pillColor' => 'bg-lime-500 text-white hover:bg-lime-600',
            'activeBg' => 'from-lime-500 via-emerald-500 to-teal-500',
        ],
        'amber' => [
            'label' => 'Amber / Orange-Yellow (Gymnastics)',
            'pillColor' => 'bg-amber-500 text-white hover:bg-amber-600',
            'activeBg' => 'from-amber-500 via-orange-500 to-yellow-500',
        ],
        'sky' => [
            'label' => 'Sky / Blue-Indigo (Drama Speaking)',
            'pillColor' => 'bg-sky-500 text-white hover:bg-sky-600',
            'activeBg' => 'from-sky-500 via-blue-500 to-indigo-500',
        ],
        'pink' => [
            'label' => 'Pink / Fuchsia-Rose (Modeling)',
            'pillColor' => 'bg-pink-500 text-white hover:bg-pink-600',
            'activeBg' => 'from-pink-500 via-fuchsia-500 to-rose-500',
        ],
        'indigo' => [
            'label' => 'Indigo / Purple-Violet (Drawing)',
            'pillColor' => 'bg-indigo-500 text-white hover:bg-indigo-600',
            'activeBg' => 'from-indigo-600 via-purple-600 to-violet-600',
        ],
        'spiritual' => [
            'label' => 'Crimson / Purple (Spiritual)',
            'pillColor' => 'bg-rose-500 text-white hover:bg-rose-600',
            'activeBg' => 'from-rose-600 via-red-600 to-purple-600',
        ],
        'teal' => [
            'label' => 'Teal / Cyan-Blue',
            'pillColor' => 'bg-teal-500 text-white hover:bg-teal-600',
            'activeBg' => 'from-teal-500 via-cyan-500 to-blue-500',
        ],
    ];

    /**
     * Ensure curriculum_disciplines and curriculum_modules tables exist and seed defaults once if empty.
     */
    public static function ensureTablesExist(array $legacySections = []): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            $pdo = Database::getConnection();
            $pdo->exec(
                "CREATE TABLE IF NOT EXISTS curriculum_disciplines (
                    id INT NOT NULL AUTO_INCREMENT,
                    slug VARCHAR(100) NOT NULL,
                    tab_label VARCHAR(100) NOT NULL,
                    title VARCHAR(255) NOT NULL,
                    theme_key VARCHAR(40) NOT NULL DEFAULT 'rose',
                    pill_color VARCHAR(150) NOT NULL DEFAULT 'bg-rose-500 text-white hover:bg-rose-600',
                    active_bg VARCHAR(150) NOT NULL DEFAULT 'from-rose-600 via-red-600 to-pink-600',
                    hero_image_url VARCHAR(500) NULL,
                    paragraphs TEXT NULL,
                    sub_items_header VARCHAR(255) NULL,
                    cta_text VARCHAR(150) NOT NULL DEFAULT 'Enroll for Free Trial Session',
                    sort_order INT NOT NULL DEFAULT 0,
                    is_active TINYINT(1) NOT NULL DEFAULT 1,
                    is_default TINYINT(1) NOT NULL DEFAULT 0,
                    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
                    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
                    PRIMARY KEY (id),
                    UNIQUE KEY curriculum_disciplines_slug_unique (slug),
                    INDEX curriculum_disciplines_sort_idx (is_active, sort_order)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            );

            $pdo->exec(
                "CREATE TABLE IF NOT EXISTS curriculum_modules (
                    id INT NOT NULL AUTO_INCREMENT,
                    discipline_id INT NOT NULL,
                    name VARCHAR(255) NOT NULL,
                    detail TEXT NULL,
                    image_url VARCHAR(500) NULL,
                    sort_order INT NOT NULL DEFAULT 0,
                    is_active TINYINT(1) NOT NULL DEFAULT 1,
                    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
                    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
                    PRIMARY KEY (id),
                    INDEX curriculum_modules_disc_idx (discipline_id, is_active, sort_order),
                    CONSTRAINT fk_curriculum_module_disc FOREIGN KEY (discipline_id)
                        REFERENCES curriculum_disciplines(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            );

            $count = (int)$pdo->query("SELECT COUNT(*) FROM curriculum_disciplines")->fetchColumn();
            if ($count === 0) {
                static::seedDefaults($legacySections);
            }
        } catch (\Throwable $e) {
            \App\Core\Logger::error("DisciplineService ensureTablesExist error: " . $e->getMessage());
        }
    }

    /**
     * Resolve pill & gradient classes from a theme preset key.
     */
    public static function resolveTheme(string $themeKey): array
    {
        return static::THEME_PRESETS[$themeKey] ?? static::THEME_PRESETS['rose'];
    }

    /**
     * Generate a clean unique URL slug from any title/tab label.
     */
    public static function normalizeSlug(string $raw): string
    {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $raw), '-'));
        return $slug !== '' ? $slug : 'program-' . time();
    }

    /**
     * Fetch active programs & their active modules formatted for PublicController::home().
     */
    public static function getPublicDisciplines(array $legacySections = []): array
    {
        static::ensureTablesExist($legacySections);

        try {
            $rows = Database::fetchAll(
                "SELECT * FROM curriculum_disciplines WHERE is_active = 1 ORDER BY sort_order ASC, id ASC"
            );
            if (empty($rows)) {
                return static::getDefaultDefinitions($legacySections);
            }

            $modulesRaw = Database::fetchAll(
                "SELECT * FROM curriculum_modules WHERE is_active = 1 ORDER BY sort_order ASC, id ASC"
            );
            $modulesByDiscipline = [];
            foreach ($modulesRaw as $mod) {
                $modulesByDiscipline[(int)$mod['discipline_id']][] = [
                    'id' => (int)$mod['id'],
                    'name' => $mod['name'],
                    'detail' => $mod['detail'] ?? '',
                    'image' => !empty($mod['image_url']) ? $mod['image_url'] : '/assets/gallery/1.jpg',
                ];
            }

            $result = [];
            foreach ($rows as $row) {
                $slug = $row['slug'];
                $rawParagraphs = trim((string)($row['paragraphs'] ?? ''));
                $paragraphs = $rawParagraphs !== ''
                    ? array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', $rawParagraphs))))
                    : [];

                $result[$slug] = [
                    'id' => $slug,
                    'dbId' => (int)$row['id'],
                    'tabLabel' => $row['tab_label'],
                    'title' => $row['title'],
                    'pillColor' => $row['pill_color'],
                    'activeBg' => $row['active_bg'],
                    'image' => !empty($row['hero_image_url']) ? $row['hero_image_url'] : '/assets/gallery/1.jpg',
                    'paragraphs' => $paragraphs,
                    'subItemsHeader' => $row['sub_items_header'] ?: ($row['title'] . ' Highlights & Modules'),
                    'ctaText' => $row['cta_text'] ?: 'Enroll for Free Trial Session',
                    'isDefault' => !empty($row['is_default']),
                    'subItems' => $modulesByDiscipline[(int)$row['id']] ?? [],
                ];
            }

            return $result;
        } catch (\Throwable $e) {
            return static::getDefaultDefinitions($legacySections);
        }
    }

    /**
     * Fetch all disciplines (active + hidden) with their modules for Admin UI.
     */
    public static function getAdminAll(): array
    {
        static::ensureTablesExist();

        $disciplines = Database::fetchAll(
            "SELECT * FROM curriculum_disciplines ORDER BY sort_order ASC, id ASC"
        );
        $modulesRaw = Database::fetchAll(
            "SELECT * FROM curriculum_modules ORDER BY sort_order ASC, id ASC"
        );

        $modulesMap = [];
        foreach ($modulesRaw as $m) {
            $modulesMap[(int)$m['discipline_id']][] = $m;
        }

        foreach ($disciplines as &$d) {
            $d['modules'] = $modulesMap[(int)$d['id']] ?? [];
        }
        unset($d);

        return $disciplines;
    }

    private static function seedDefaults(array $legacySections = []): void
    {
        $defaults = static::getDefaultDefinitions($legacySections);
        $sort = 1;

        foreach ($defaults as $slug => $d) {
            Database::query(
                "INSERT INTO curriculum_disciplines
                 (slug, tab_label, title, theme_key, pill_color, active_bg, hero_image_url, paragraphs, sub_items_header, cta_text, sort_order, is_active, is_default, created_at, updated_at)
                 VALUES (:slug, :tab_label, :title, :theme_key, :pill_color, :active_bg, :hero_image_url, :paragraphs, :sub_items_header, :cta_text, :sort_order, 1, :is_default, NOW(), NOW())",
                [
                    'slug' => $slug,
                    'tab_label' => $d['tabLabel'],
                    'title' => $d['title'],
                    'theme_key' => $d['themeKey'] ?? 'rose',
                    'pill_color' => $d['pillColor'],
                    'active_bg' => $d['activeBg'],
                    'hero_image_url' => $d['image'],
                    'paragraphs' => implode("\n\n", $d['paragraphs']),
                    'sub_items_header' => $d['subItemsHeader'],
                    'cta_text' => 'Enroll for Free Trial Session',
                    'sort_order' => $sort++,
                    'is_default' => ($slug === 'dance') ? 1 : 0,
                ]
            );

            $discId = (int)Database::lastInsertId();
            $modSort = 1;
            foreach ($d['subItems'] as $item) {
                Database::query(
                    "INSERT INTO curriculum_modules (discipline_id, name, detail, image_url, sort_order, is_active, created_at, updated_at)
                     VALUES (:discipline_id, :name, :detail, :image_url, :sort_order, 1, NOW(), NOW())",
                    [
                        'discipline_id' => $discId,
                        'name' => $item['name'],
                        'detail' => $item['detail'],
                        'image_url' => $item['image'],
                        'sort_order' => $modSort++,
                    ]
                );
            }
        }
    }

    /**
     * Exact default 7 curriculum tabs (Service, Dance, Gymnastics, Drama Speaking, Modeling, Drawing, Spiritual).
     */
    public static function getDefaultDefinitions(array $sections = []): array
    {
        return [
            'service' => [
                'id' => 'service',
                'tabLabel' => 'SERVICE',
                'title' => $sections['curriculum_service']['heading'] ?? 'Service',
                'themeKey' => 'rose',
                'pillColor' => 'bg-rose-500 text-white hover:bg-rose-600',
                'activeBg' => 'from-rose-600 via-red-600 to-pink-600',
                'image' => $sections['curriculum_service']['image_url'] ?? '/assets/homepage/services/service.jpg',
                'paragraphs' => [
                    'We provide professional dance services for events, programs, and training, tailored to match the theme, audience, and occasion. Our services combine creativity, discipline, and performance excellence to deliver memorable experiences.',
                ],
                'subItemsHeader' => 'Service Offerings & Specializations',
                'isDefault' => false,
                'subItems' => [
                    ['name' => 'Event Choreography', 'detail' => 'Tailored dance choreography for annual days, festivals & private events.', 'image' => '/assets/gallery/1.jpg'],
                    ['name' => 'School & College Programs', 'detail' => 'Structured institutional dance curriculums and group training.', 'image' => '/assets/gallery/2.jpg'],
                    ['name' => 'Wedding & Celebration Dance', 'detail' => 'Theme-based family performance choreography and sangeet routines.', 'image' => '/assets/gallery/3.jpg'],
                    ['name' => 'Stage Production & Lighting', 'detail' => 'Professional lighting, theatrical props and stagecraft coordination.', 'image' => '/assets/gallery/4.jpg'],
                    ['name' => 'Competition Training', 'detail' => 'Elite coaching for state, national & international championships.', 'image' => '/assets/gallery/5.jpg'],
                    ['name' => 'Orientation Workshops', 'detail' => 'Beginner sessions to introduce young dancers to rhythm and movement.', 'image' => '/assets/gallery/6.jpg'],
                ],
            ],
            'dance' => [
                'id' => 'dance',
                'tabLabel' => 'DANCE',
                'title' => $sections['curriculum_dance']['heading'] ?? 'Dance',
                'themeKey' => 'lime',
                'pillColor' => 'bg-lime-500 text-white hover:bg-lime-600',
                'activeBg' => 'from-lime-500 via-emerald-500 to-teal-500',
                'image' => $sections['curriculum_dance']['image_url'] ?? '/assets/homepage/services/dance.jpg',
                'paragraphs' => [
                    'At our academy, we inspire children aged 4 to 14 years to discover the joy of movement through a warm, friendly, and encouraging environment. Our teaching style is simple, engaging, and child-friendly, making every session fun, comfortable, and easy to follow—even for complete beginners.',
                    'We offer a wide variety of dance genres to help young dancers explore their unique style and creativity. From Bollywood, Hip-Hop, Contemporary, Folk, Classical, Garba, and Semi-Classical to fun freestyle sessions, our curriculum ensures every child gets the chance to learn something new and exciting. Each class is designed to boost confidence, flexibility, discipline, and self-expression.',
                    'Our instructors understand the needs of each age group and use interactive techniques, storytelling, and step-by-step guidance so children learn effortlessly while enjoying every moment. Along with technique, we focus on teamwork, positivity, and building a strong foundation in rhythm and coordination.',
                    'Join us and let your child explore the world of dance in a safe, happy, and creative space.',
                ],
                'subItemsHeader' => 'Dance Disciplines — 1 Featured Stage Image for Each Form',
                'isDefault' => true,
                'subItems' => [
                    ['name' => 'Bollywood', 'detail' => 'High-energy cinematic expressions, footwork & storytelling choreography.', 'image' => '/assets/gallery/1.jpg'],
                    ['name' => 'Folk Dance', 'detail' => 'Authentic Gujarati Garba, energetic Dandiya Raas & heritage Bhavai traditions.', 'image' => '/assets/gallery/2.jpg'],
                    ['name' => 'Contemporary', 'detail' => 'Fluid emotional interpretation, ballet posture & modern floorwork grace.', 'image' => '/assets/gallery/3.jpg'],
                    ['name' => 'Western', 'detail' => 'Urban Hip-Hop grooves, street locking, popping & modern rhythm agility.', 'image' => '/assets/gallery/4.jpg'],
                    ['name' => 'Patriotic', 'detail' => 'Grand thematic mass formations honoring national heritage & cultural unity.', 'image' => '/assets/gallery/5.jpg'],
                    ['name' => 'Religious', 'detail' => 'Classical invocations, Nataraja vandana, devotional stutis & sacred mudras.', 'image' => '/assets/gallery/6.jpg'],
                ],
            ],
            'gymnastics' => [
                'id' => 'gymnastics',
                'tabLabel' => 'GYMNASTICS',
                'title' => $sections['curriculum_gymnastics']['heading'] ?? 'Gymnastics',
                'themeKey' => 'amber',
                'pillColor' => 'bg-amber-500 text-white hover:bg-amber-600',
                'activeBg' => 'from-amber-500 via-orange-500 to-yellow-500',
                'image' => $sections['curriculum_gymnastics']['image_url'] ?? '/assets/homepage/services/gymnastics.jpg',
                'paragraphs' => [
                    'At our academy, we provide a joyful, energetic, and supportive environment for children aged 4 to 12 years to learn, grow, and thrive through gymnastics. Our friendly mentors follow an easy and engaging teaching style, ensuring that every child feels comfortable, confident, and excited to participate.',
                    'We offer training across various forms and genres of gymnastics, including basic tumbling, balance skills, flexibility training, rhythmic movements, coordination exercises, and beginner-level artistic gymnastics. Each session is structured to build a strong foundation while keeping learning playful and enjoyable.',
                    'Safety is our top priority. Our academy follows strict safety protocols, with well-trained instructors supervising every activity. We use well-maintained, high-quality equipment designed specifically for young learners, ensuring a secure and worry-free experience for parents and children alike.',
                    'Whether your child is just beginning or ready to advance, we focus on step-by-step training, motivating them to discover their potential with positivity and discipline.',
                    'Join us to give your child an exciting opportunity to develop strength, flexibility, confidence, and lifelong fitness habits—all in a safe, friendly, and inspiring space!',
                ],
                'subItemsHeader' => 'Gymnastics Modules & Core Training Focus',
                'isDefault' => false,
                'subItems' => [
                    ['name' => 'Basic Tumbling', 'detail' => 'Safe forward rolls, backward tumbling & body balance drills on cushioned mats.', 'image' => '/assets/homepage/services/gymnastics.jpg'],
                    ['name' => 'Balance & Poise', 'detail' => 'Arm-stands, beam balancing & upright core stability routines.', 'image' => '/assets/gallery/3.jpg'],
                    ['name' => 'Flexibility & Splits', 'detail' => 'Gentle spinal elongation, hamstring flexibility & full split progression.', 'image' => '/assets/gallery/4.jpg'],
                    ['name' => 'Coordination Drills', 'detail' => 'Agility drills, quick-reflex jump sequences & rhythmic motor control.', 'image' => '/assets/gallery/5.jpg'],
                    ['name' => 'Artistic Gymnastics', 'detail' => 'Graceful aesthetic body lines, floor routine combinations & pose holds.', 'image' => '/assets/gallery/7.jpg'],
                    ['name' => 'Safety & Equipment', 'detail' => 'Supervised safety practices with high-density protective landing gear.', 'image' => '/assets/gallery/8.jpg'],
                ],
            ],
            'drama' => [
                'id' => 'drama',
                'tabLabel' => 'DRAMA SPEAKING',
                'title' => $sections['curriculum_drama']['heading'] ?? 'Drama & Speaking',
                'themeKey' => 'sky',
                'pillColor' => 'bg-sky-500 text-white hover:bg-sky-600',
                'activeBg' => 'from-sky-500 via-blue-500 to-indigo-500',
                'image' => $sections['curriculum_drama']['image_url'] ?? '/assets/homepage/services/drama.jpg',
                'paragraphs' => [
                    "At our Children's Academy, we specialize in Drama and Public Speaking for children aged 4 to 14 years, creating a warm, friendly, and encouraging environment where every child feels free to express themselves. Our programs are designed to nurture creativity, build confidence, and help young minds develop strong communication skills.",
                    'Through interactive sessions, children explore voice modulation, storytelling, dialogues, stage presence, and expressive movement. We believe learning should be engaging and practical, which is why our curriculum includes theatre visits, curated movie screenings, role-play activities, and hands-on performance workshops that bring real-world experiences into the classroom.',
                    'Adding to this enriching journey, we host celebrity guests, industry professionals, and field experts who conduct exclusive masterclasses—offering children rare exposure and inspiring guidance.',
                    'With expert mentors and a positive, child-friendly atmosphere, we aim to shape confident speakers, expressive performers, and thoughtful young individuals ready to shine on any stage.',
                    'Join us and let your child discover the power of expression.',
                ],
                'subItemsHeader' => 'Drama & Public Speaking Modules',
                'isDefault' => false,
                'subItems' => [
                    ['name' => 'Voice Modulation', 'detail' => 'Pitch control, speech clarity, vocal projection & breath control.', 'image' => '/assets/homepage/services/drama.jpg'],
                    ['name' => 'Storytelling & Bhav', 'detail' => 'Expressive facial navarasas, character roleplay & dramatic monologue.', 'image' => '/assets/gallery/1.jpg'],
                    ['name' => 'Stage Presence', 'detail' => 'Conquering stage fear, commanding posture & authentic audience connection.', 'image' => '/assets/gallery/2.jpg'],
                    ['name' => 'Roleplay & Improv', 'detail' => 'Quick theatrical thinking, unscripted responses & emotional empathy.', 'image' => '/assets/gallery/3.jpg'],
                    ['name' => 'Theatre Screenings', 'detail' => 'Observing theatrical staging, dialogue pacing & live production backstage.', 'image' => '/assets/gallery/4.jpg'],
                    ['name' => 'Celebrity Masterclasses', 'detail' => 'Exclusive interaction with renowned theater artists & performing veterans.', 'image' => '/assets/gallery/5.jpg'],
                ],
            ],
            'modeling' => [
                'id' => 'modeling',
                'tabLabel' => 'MODELING',
                'title' => $sections['curriculum_modeling']['heading'] ?? 'Modeling',
                'themeKey' => 'pink',
                'pillColor' => 'bg-pink-500 text-white hover:bg-pink-600',
                'activeBg' => 'from-pink-500 via-fuchsia-500 to-rose-500',
                'image' => $sections['curriculum_modeling']['image_url'] ?? '/assets/homepage/services/modeling.jpg',
                'paragraphs' => [
                    'We create structured, child-friendly art experiences that model creativity, confidence, and self-expression. By providing thoughtfully curated materials and guided activities, we ensure children not only enjoy the process but also understand the concepts behind each creation. Our theme-based and seasonal art modules—ranging from festive décor to nature-inspired crafts—help children connect abstract ideas with real-world experiences.',
                ],
                'subItemsHeader' => 'Modeling & Runway Poise Modules',
                'isDefault' => false,
                'subItems' => [
                    ['name' => 'Runway Walk & Gait', 'detail' => 'Spine alignment, measured graceful strides & confident eye contact.', 'image' => '/assets/homepage/services/modeling.jpg'],
                    ['name' => 'Camera Angle Poses', 'detail' => 'Mastering head tilts, smile authenticity & lens synchronization.', 'image' => '/assets/gallery/2.jpg'],
                    ['name' => 'Traditional Attire Styling', 'detail' => 'Carrying heritage lehengas, dupattas & ethnic costumes with poise.', 'image' => '/assets/gallery/3.jpg'],
                    ['name' => 'Spotlight Positioning', 'detail' => 'Stage mark awareness, lighting synchronization & pacing.', 'image' => '/assets/gallery/4.jpg'],
                    ['name' => 'Self-Confidence & Poise', 'detail' => 'Building positive self-image, public poise & graceful demeanor.', 'image' => '/assets/gallery/5.jpg'],
                    ['name' => 'Fashion Pageant Prep', 'detail' => 'Talent show presentation, stage introductions & awards etiquette.', 'image' => '/assets/gallery/6.jpg'],
                ],
            ],
            'drawing' => [
                'id' => 'drawing',
                'tabLabel' => 'DRAWING',
                'title' => $sections['curriculum_drawing']['heading'] ?? 'Drawing',
                'themeKey' => 'indigo',
                'pillColor' => 'bg-indigo-500 text-white hover:bg-indigo-600',
                'activeBg' => 'from-indigo-600 via-purple-600 to-violet-600',
                'image' => $sections['curriculum_drawing']['image_url'] ?? '/assets/homepage/services/drawing.jpg',
                'paragraphs' => [
                    'Our curriculum covers a wide range of art genres and techniques, including basic drawing, sketching, shading, color theory, character drawing, creative craftwork, and theme-based artwork. Each session is designed to strengthen creativity, focus, and fine motor skills while allowing children to express their individuality.',
                    'We provide well-maintained, safe, and high-quality art equipment, ensuring that every child enjoys a smooth and engaging learning experience. To keep creativity alive throughout the year, we offer seasonal and festival-based art activities—from making Diwali lanterns to Christmas ornaments and vibrant summer crafts. These hands-on projects help children learn about culture, nature, and real-world concepts through the joyful medium of art.',
                    'With dedicated guidance and a warm atmosphere, our academy helps children discover their artistic potential and build a love for creativity that lasts a lifetime.',
                ],
                'subItemsHeader' => 'Drawing & Fine Arts Modules',
                'isDefault' => false,
                'subItems' => [
                    ['name' => 'Sketching & Lines', 'detail' => 'Basic line control, pencil grips, geometric forms & proportions.', 'image' => '/assets/homepage/services/drawing.jpg'],
                    ['name' => 'Shading & Textures', 'detail' => 'Light-to-dark shading, cross-hatching & volume representation.', 'image' => '/assets/gallery/1.jpg'],
                    ['name' => 'Color Theory & Painting', 'detail' => 'Harmonious palettes, acrylic mixing, watercolor washes & blends.', 'image' => '/assets/gallery/2.jpg'],
                    ['name' => 'Character Art', 'detail' => 'Fun cartoons, anime figures & imaginative storytelling drawing.', 'image' => '/assets/gallery/3.jpg'],
                    ['name' => 'Festival Crafts', 'detail' => 'Diwali lanterns, seasonal ornaments, rangoli crafts & paper folding.', 'image' => '/assets/gallery/4.jpg'],
                    ['name' => 'Annual Art Exhibition', 'detail' => 'Curated showcase of student masterpieces for proud families & mentors.', 'image' => '/assets/gallery/5.jpg'],
                ],
            ],
            'spiritual' => [
                'id' => 'spiritual',
                'tabLabel' => 'SPIRITUAL',
                'title' => $sections['curriculum_spiritual']['heading'] ?? 'Spiritual',
                'themeKey' => 'spiritual',
                'pillColor' => 'bg-rose-500 text-white hover:bg-rose-600',
                'activeBg' => 'from-rose-600 via-red-600 to-purple-600',
                'image' => $sections['curriculum_spiritual']['image_url'] ?? '/assets/homepage/services/spiritual.jpg',
                'paragraphs' => [
                    "In today's fast-paced world, where western influences are rapidly shaping young lifestyles, our Children's Academy is committed to preserving the essence of Indian culture, spirituality, and tradition. Designed for children aged 4 to 14 years, our programs blend engaging learning with meaningful values that stay for life.",
                    'We introduce children to the richness of our heritage through interactive storytelling, soulful bhajans, cultural activities, and thought-provoking sessions that encourage mindfulness, kindness, and emotional awareness. Each class is crafted to help children understand the roots of our traditions while developing confidence, discipline, and a positive outlook.',
                    'Our approach is modern yet deeply connected to our cultural identity. Through creative formats—songs, stories, festivals, meditation, and value-based activities—we ensure that learning spirituality becomes joyful, relatable, and inspiring for every child.',
                    'At our academy, we believe that strong cultural grounding shapes strong individuals. By nurturing both intellect and inner values, we aim to guide children towards becoming compassionate, confident, and culturally aware citizens of tomorrow.',
                ],
                'subItemsHeader' => 'Spiritual Invocations & Cultural Heritage Modules',
                'isDefault' => false,
                'subItems' => [
                    ['name' => 'Nataraja Vandana', 'detail' => 'Sacred invocation to the Lord of Cosmic Dance with disciplined pranam.', 'image' => '/assets/homepage/services/spiritual.jpg'],
                    ['name' => 'Sanskrit Slokas', 'detail' => 'Vedic chants, mantra recitation & cognitive memory concentration.', 'image' => '/assets/gallery/2.jpg'],
                    ['name' => 'Soulful Bhajans', 'detail' => 'Devotional melodies that instill inner peace, rhythm & humility.', 'image' => '/assets/gallery/3.jpg'],
                    ['name' => 'Classical Mudras', 'detail' => 'Sacred hand mudras conveying symbolic divine narratives and focus.', 'image' => '/assets/gallery/4.jpg'],
                    ['name' => 'Mindfulness & Meditation', 'detail' => 'Deep breathing, seated contemplation & positive emotional awareness.', 'image' => '/assets/gallery/5.jpg'],
                    ['name' => 'Cultural Values', 'detail' => 'Respect for gurus, elder blessings & ancient Indian moral wisdom.', 'image' => '/assets/gallery/6.jpg'],
                ],
            ],
        ];
    }
}
