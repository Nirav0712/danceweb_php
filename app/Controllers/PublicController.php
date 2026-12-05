<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Core\Database;
use App\Core\CSRF;
use App\Services\ContentService;
use App\Services\DisciplineService;
use App\Services\InternationalGalleryService;
use App\Services\NationalJourneyService;
use App\Services\SeoService;
use App\Services\VideoService;

class PublicController
{
    public function home(Request $request): Response
    {
        // 1. Fetch categories
        $categories = Database::fetchAll("SELECT * FROM dance_categories ORDER BY sort_order ASC LIMIT 6");

        // 2. Fetch dance forms
        $danceForms = Database::fetchAll("SELECT * FROM dance_forms ORDER BY sort_order ASC LIMIT 8");

        // 3. Fetch awards (CMS-managed with fallback to authentic awards archive)
        try {
            $awards = Database::fetchAll("SELECT * FROM awards WHERE is_featured = 1 ORDER BY sort_order ASC, year DESC, id ASC");
            if (empty($awards) || count($awards) < 4) {
                $awards = Database::fetchAll("SELECT * FROM awards ORDER BY sort_order ASC, year DESC, id ASC");
            }
        } catch (\Throwable $e) {
            $awards = [];
        }

        if (empty($awards)) {
            $awards = [
                [
                    'id' => 1,
                    'title' => 'London Book of World Records Certificate',
                    'issuer' => 'London Book of World Records',
                    'year' => 2023,
                    'description' => 'Inscribed for historic mass child classical dance recital and world-class choreography synchronization.',
                    'certificate_image_url' => '/assets/awards/01.jpg',
                    'is_record_book' => 1,
                    'is_featured' => 1,
                    'sort_order' => 1,
                ],
                [
                    'id' => 2,
                    'title' => 'World Records India Recognition',
                    'issuer' => 'World Records India',
                    'year' => 2022,
                    'description' => 'Official national record for traditional Gujarati folk preservation and youth cultural heritage performance.',
                    'certificate_image_url' => '/assets/awards/02.jpg',
                    'is_record_book' => 1,
                    'is_featured' => 1,
                    'sort_order' => 2,
                ],
                [
                    'id' => 3,
                    'title' => 'Golden Book of World Records Honor',
                    'issuer' => 'Golden Book of World Records',
                    'year' => 2021,
                    'description' => 'World record certification recognizing over 5,000 children trained in authentic classical traditions.',
                    'certificate_image_url' => '/assets/awards/03.jpg',
                    'is_record_book' => 1,
                    'is_featured' => 1,
                    'sort_order' => 3,
                ],
                [
                    'id' => 4,
                    'title' => 'National Cultural Heritage Excellence Award',
                    'issuer' => 'Indian Cultural Association Partner',
                    'year' => 2019,
                    'description' => 'Conferred for outstanding dedication to grassroots performing arts pedagogy and national festivals.',
                    'certificate_image_url' => '/assets/awards/04.jpg',
                    'is_record_book' => 0,
                    'is_featured' => 1,
                    'sort_order' => 4,
                ],
                [
                    'id' => 5,
                    'title' => 'National Youth Performing Arts Citation',
                    'issuer' => 'All India Performing Arts Council',
                    'year' => 2023,
                    'description' => 'Distinguished honor celebrating excellence in multi-genre youth recitals and stage discipline.',
                    'certificate_image_url' => '/assets/awards/05.jpg',
                    'is_record_book' => 0,
                    'is_featured' => 1,
                    'sort_order' => 5,
                ],
                [
                    'id' => 6,
                    'title' => 'Rashtriya Sanskritik Kala Samman',
                    'issuer' => 'All India Performing Arts Council',
                    'year' => 2020,
                    'description' => 'Recognized for pioneering traditional Garba, Dandiya, and Bhavai stage productions across India.',
                    'certificate_image_url' => '/assets/awards/06.jpg',
                    'is_record_book' => 0,
                    'is_featured' => 1,
                    'sort_order' => 6,
                ],
                [
                    'id' => 7,
                    'title' => 'International Cultural Ambassador Trophy',
                    'issuer' => 'Global Folklore Exchange Forum',
                    'year' => 2019,
                    'description' => 'Awarded during Europe tour across France, Spain, and Switzerland representing Indian heritage.',
                    'certificate_image_url' => '/assets/awards/07.jpg',
                    'is_record_book' => 0,
                    'is_featured' => 1,
                    'sort_order' => 7,
                ],
                [
                    'id' => 8,
                    'title' => 'Excellence in Classical Dance Pedagogy',
                    'issuer' => 'Gujarat State Sangeet Natak Akademi Partner',
                    'year' => 2018,
                    'description' => 'Recognized for 20+ years of nurturing young artistic talent and ethical stage poise.',
                    'certificate_image_url' => '/assets/awards/08.jpg',
                    'is_record_book' => 0,
                    'is_featured' => 1,
                    'sort_order' => 8,
                ],
            ];
        }

        // 4. Fetch featured gallery items
        $gallery = Database::fetchAll("SELECT * FROM gallery_items WHERE is_featured = 1 ORDER BY sort_order ASC LIMIT 8");

        // 4b. Fetch hero images: safely check hero_slides table, fallback to gallery_items and defaults
        $heroImages = [];
        try {
            $cmsHeroSlides = Database::fetchAll("SELECT title, image_url FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
            if (!empty($cmsHeroSlides)) {
                foreach ($cmsHeroSlides as $slide) {
                    if (!empty($slide['image_url'])) {
                        $heroImages[] = [
                            'url' => $slide['image_url'],
                            'title' => $slide['title'] ?? 'Dynamic Children Academy Performance',
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Table might not exist yet on remote hostinger before migration
            $heroImages = [];
        }

        // If no active slides in hero_slides, fallback to featured gallery and default assets
        if (empty($heroImages)) {
            $heroGallery = Database::fetchAll("SELECT title, image_url FROM gallery_items ORDER BY is_featured DESC, sort_order ASC LIMIT 8");
            foreach ($heroGallery as $item) {
                if (!empty($item['image_url'])) {
                    $heroImages[] = [
                        'url' => $item['image_url'],
                        'title' => $item['title'] ?? 'Dynamic Children Academy Performance',
                    ];
                }
            }
        }

        // Ensure robust fallback high-quality images from media library if empty
        $defaultHeroAssets = [
            ['url' => '/assets/banners/homebanner.jpg', 'title' => 'Academy World Record Performance'],
            ['url' => '/assets/about/academy_group.jpg', 'title' => 'Cultural Dance Troupe'],
            ['url' => '/assets/about/founded-2002-stage.jpg', 'title' => 'Traditional Heritage Stage Showcase'],
            ['url' => '/assets/about/dance-teaching-steps.jpg', 'title' => 'Mastery & Technique Training'],
            ['url' => '/assets/gallery/1.jpg', 'title' => 'Folk Dance Troupe'],
            ['url' => '/assets/gallery/2.jpg', 'title' => 'Classical Garba & Raas'],
        ];
        if (empty($heroImages)) {
            $heroImages = $defaultHeroAssets;
        }

        // 5. Fetch tour flags
        $tourFlags = Database::fetchAll("SELECT * FROM tour_flags WHERE is_active = 1 ORDER BY sort_order ASC, year DESC");

        // 5b. Fetch active Instagram Reels & Testimonial Videos for Homepage sections
        $instagramReels = VideoService::getPublicReels(12);
        $testimonialVideos = VideoService::getPublicVideos('TESTIMONIAL');

        // 6. Fetch testimonials (3x2 6-card showcase matching SS 1 reference)
        try {
            $testimonials = Database::fetchAll("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT 6");
            if (empty($testimonials) || count($testimonials) < 6) {
                $testimonials = Database::fetchAll("SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC LIMIT 6");
            }
        } catch (\Throwable $e) {
            $testimonials = [];
        }

        // 7. Fetch sections and index by section_key
        $rawSections = Database::fetchAll("SELECT * FROM sections WHERE is_visible = 1 AND page_id = (SELECT id FROM pages WHERE slug = 'home' LIMIT 1) ORDER BY sort_order ASC");
        $sections = [];
        foreach ($rawSections as $sec) {
            $sections[$sec['section_key']] = $sec;
        }

        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'home' LIMIT 1");
        $settings = ContentService::getSettings();

        // Fetch CMS-managed rotating heading phrases for hero section
        try {
            $heroPhrases = Database::fetchAll("SELECT * FROM hero_rotating_phrases WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
        } catch (\Throwable $e) {
            $heroPhrases = [];
        }
        if (empty($heroPhrases)) {
            $heroPhrases = [
                ['id' => 1, 'phrase' => 'Indian Dance', 'sort_order' => 1, 'is_active' => 1],
                ['id' => 2, 'phrase' => 'Classical Dance', 'sort_order' => 2, 'is_active' => 1],
                ['id' => 3, 'phrase' => 'Cultural Excellence', 'sort_order' => 3, 'is_active' => 1],
                ['id' => 4, 'phrase' => 'Artistic Expression', 'sort_order' => 4, 'is_active' => 1],
                ['id' => 5, 'phrase' => 'Creative Learning', 'sort_order' => 5, 'is_active' => 1],
            ];
        }

        $heroConfig = json_decode($sections['hero']['content'] ?? '', true) ?: [];
        $heroRotationDuration = max(2, min(15, (int)($heroConfig['rotation_duration'] ?? 3)));
        $heroTransitionStyle = in_array($heroConfig['transition_style'] ?? '', ['slide-fade', 'fade', 'slide-up'], true) ? $heroConfig['transition_style'] : 'slide-fade';

        // 8. Fetch dynamic curriculum tabs (Service, Dance, Gymnastics, Drama Speaking, Modeling, Drawing, Spiritual + any custom tabs)
        $disciplines = DisciplineService::getPublicDisciplines($sections);

        $seo = SeoService::resolve('/', [
            'title' => $page['title'] ?? 'Dynamice Children Academy — Premier Dance Institute Gujarat',
            'metaTitle' => $page['meta_title'] ?? 'Dynamice Children Academy — Indian Folk & Classical Dance Academy',
            'metaDescription' => $page['meta_description'] ?? 'Discover the joy of Indian folk, classical, and contemporary dance with Dynamice Children Academy in Nikol and Bapunagar, Ahmedabad.',
        ]);

        return (new Response())->html(View::render('public.home', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'categories' => $categories,
            'danceForms' => $danceForms,
            'awards' => $awards,
            'gallery' => $gallery,
            'heroImages' => $heroImages,
            'tourFlags' => $tourFlags,
            'instagramReels' => $instagramReels,
            'testimonialVideos' => $testimonialVideos,
            'testimonials' => $testimonials,
            'sections' => $sections,
            'page' => $page,
            'disciplines' => $disciplines,
            'settings' => $settings,
            'heroPhrases' => $heroPhrases,
            'heroRotationDuration' => $heroRotationDuration,
            'heroTransitionStyle' => $heroTransitionStyle,
        ]));
    }

    public function about(Request $request): Response
    {
        $associations = Database::fetchAll("SELECT * FROM associations ORDER BY sort_order ASC");
        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'about' LIMIT 1");
        $settings = ContentService::getSettings();

        // Fetch all CMS sections for about page
        $rawSections = [];
        if ($page) {
            $rawSections = Database::fetchAll("SELECT * FROM sections WHERE page_id = :pid ORDER BY sort_order ASC", ['pid' => $page['id']]);
        }
        $sections = [];
        foreach ($rawSections as $sec) {
            $sections[$sec['section_key']] = $sec;
        }

        $seo = SeoService::resolve('/about', [
            'title' => $page['title'] ?? 'About Us — Dynamice Children Academy',
            'metaTitle' => $page['meta_title'] ?? 'About Academy & Founder Director Shri Tirthraj Trivedi',
            'metaDescription' => $page['meta_description'] ?? 'Learn about the legacy of Dynamice Children Academy, founded in 2002 to train generations of children in authentic Indian cultural dance.',
        ]);

        return (new Response())->html(View::render('public.about', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'associations' => $associations,
            'page' => $page,
            'sections' => $sections,
            'settings' => $settings,
        ]));
    }

    public function gallery(Request $request, array $params = []): Response
    {
        $forcedTab = (string)($params['forcedTab'] ?? '');
        $selectedCat = (int) $request->query('category', 0);
        $galleryTab = $forcedTab !== '' ? $forcedTab : ($request->query('tab', 'photos') === 'videos' ? 'videos' : 'photos');
        $categories = Database::fetchAll("SELECT * FROM dance_categories ORDER BY sort_order ASC, id ASC");

        if ($selectedCat > 0) {
            $items = Database::fetchAll("SELECT * FROM gallery_items WHERE category_id = :cat ORDER BY sort_order ASC, id DESC", ['cat' => $selectedCat]);
        } else {
            $items = Database::fetchAll("SELECT * FROM gallery_items ORDER BY sort_order ASC, id DESC");
        }

        $videos = VideoService::getPublicVideos();
        $totalDbCount = Database::fetchOne("SELECT COUNT(*) as cnt FROM gallery_items")['cnt'] ?? 0;
        $totalCount = max((int)$totalDbCount, 147);

        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'gallery' LIMIT 1");
        $section = Database::fetchOne("SELECT * FROM sections WHERE section_key = 'gallery_header' LIMIT 1");

        $seo = SeoService::resolve($galleryTab === 'videos' ? '/videos' : '/gallery', [
            'title' => $galleryTab === 'videos'
                ? 'Performance Video Gallery — Dynamice Children Academy'
                : ($page['title'] ?? ($section['heading'] ?? 'Performance Photo Gallery — Dynamice Children Academy')),
            'metaTitle' => $page['meta_title'] ?? 'Performance Photo & Video Gallery | Dynamice Children Academy',
            'metaDescription' => $page['meta_description'] ?? 'Capturing the color, grace, rhythm, and stage triumphs of our young artists across 140+ documented moments.',
        ]);

        return (new Response())->html(View::render('public.gallery', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'categories' => $categories,
            'items' => $items,
            'videos' => $videos,
            'galleryTab' => $galleryTab,
            'selectedCat' => $selectedCat,
            'totalCount' => $totalCount,
            'page' => $page,
            'section' => $section,
        ]));
    }

    public function videos(Request $request): Response
    {
        return $this->gallery($request, ['forcedTab' => 'videos']);
    }

    public function awards(Request $request): Response
    {
        $awards = Database::fetchAll("SELECT * FROM awards ORDER BY sort_order ASC, year DESC, id ASC");
        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'award' LIMIT 1");
        $section = Database::fetchOne("SELECT * FROM sections WHERE section_key = 'awards' LIMIT 1");

        $seo = SeoService::resolve('/awards', [
            'title' => $page['title'] ?? 'Awards & World Records — Dynamice Children Academy',
            'metaTitle' => $page['meta_title'] ?? 'Awards & World Records | Dynamice Children Academy',
            'metaDescription' => $page['meta_description'] ?? 'Certified milestones honoring our child artists, Director Tirthraj Trivedi, and our mission to elevate Indian folk heritage.',
        ]);

        return (new Response())->html(View::render('public.awards', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'page' => $page,
            'section' => $section,
            'awards' => $awards,
        ]));
    }

    public function associations(Request $request): Response
    {
        $associations = Database::fetchAll("SELECT * FROM associations ORDER BY sort_order ASC");
        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'associations' LIMIT 1");

        $seo = SeoService::resolve('/associations', [
            'title' => $page['title'] ?? 'Affiliations & Accreditations — Dynamice Children Academy',
            'metaTitle' => $page['meta_title'] ?? 'Cultural Affiliations & International Partnerships',
            'metaDescription' => $page['meta_description'] ?? 'Recognized by national cultural ministries and international folk dance organizations worldwide.',
        ]);

        return (new Response())->html(View::render('public.associations', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'associations' => $associations,
        ]));
    }

    public function nationalJourney(Request $request): Response
    {
        NationalJourneyService::ensureReverseGallerySeeded();
        $events = Database::fetchAll("SELECT * FROM journey_events WHERE event_type = 'NATIONAL' ORDER BY year DESC, sort_order ASC, id DESC");
        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'journey-national' LIMIT 1");

        $rawSections = [];
        if (!empty($page['id'])) {
            $rawSections = Database::fetchAll("SELECT * FROM sections WHERE page_id = :page_id", ['page_id' => $page['id']]);
        }
        $sections = [];
        foreach ($rawSections as $sec) {
            $sections[$sec['section_key']] = $sec;
        }

        $seo = SeoService::resolve('/journey/national', [
            'title' => $page['title'] ?? 'Our National Journey',
            'metaTitle' => $page['meta_title'] ?? 'Our National Journey — Cultural Festival Tours in India',
            'metaDescription' => $page['meta_description'] ?? 'Showcasing the vibrant folk heritage of Gujarat on premier national stages, Rashtriya Lok Utsavs, and state festivals.',
        ]);

        return (new Response())->html(View::render('public.journey_national', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'page' => $page,
            'sections' => $sections,
            'events' => $events,
        ]));
    }

    public function internationalJourney(Request $request): Response
    {
        InternationalGalleryService::ensureSyncedToDatabase();
        $events = Database::fetchAll("SELECT * FROM journey_events WHERE event_type = 'INTERNATIONAL' ORDER BY year DESC, sort_order ASC, id DESC");
        $intlGallery = InternationalGalleryService::getCombinedPublicData($events);
        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'journey-international' LIMIT 1");

        $rawSections = [];
        if (!empty($page['id'])) {
            $rawSections = Database::fetchAll("SELECT * FROM sections WHERE page_id = :page_id", ['page_id' => $page['id']]);
        }
        $sections = [];
        foreach ($rawSections as $sec) {
            $sections[$sec['section_key']] = $sec;
        }

        $seo = SeoService::resolve('/journey/international', [
            'title' => $page['title'] ?? 'International Journey',
            'metaTitle' => $page['meta_title'] ?? 'International Journey — Global Folklore & Cultural Performances',
            'metaDescription' => $page['meta_description'] ?? 'International events and performances representing Indian heritage across global folklore festivals.',
        ]);

        return (new Response())->html(View::render('public.journey_intl', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'page' => $page,
            'sections' => $sections,
            'events' => $events,
            'intlGallery' => $intlGallery,
        ]));
    }

    public function nationalNews(Request $request, array $params = []): Response
    {
        $forcedMediaTab = (string)($params['forcedMediaTab'] ?? '');
        $mediaTab = $forcedMediaTab !== '' ? $forcedMediaTab : ($request->query('media', 'press') === 'electronic' ? 'electronic' : 'press');
        $news = Database::fetchAll("SELECT * FROM news_items WHERE news_scope = 'NATIONAL' ORDER BY sort_order ASC, publish_date DESC");
        $videos = VideoService::getPublicVideos('NATIONAL');
        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'news-national' LIMIT 1");
        $section = Database::fetchOne("SELECT * FROM sections WHERE section_key = 'news_national_header' LIMIT 1");

        $seo = SeoService::resolve('/news/national', [
            'title' => $mediaTab === 'electronic'
                ? 'National News — Electronic Media | Dynamice Children Academy'
                : ($page['title'] ?? ($section['heading'] ?? 'National News & Media — Dynamice Children Academy')),
            'metaTitle' => $page['meta_title'] ?? 'National News & Press Coverage | Dynamice Children Academy',
            'metaDescription' => $page['meta_description'] ?? 'Press clippings, TV broadcasts, and national media coverage celebrating our performances and world record events.',
        ]);

        return (new Response())->html(View::render('public.news_national', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'news' => $news,
            'videos' => $videos,
            'mediaTab' => $mediaTab,
            'page' => $page,
            'section' => $section,
        ]));
    }

    public function nationalElectronicMedia(Request $request): Response
    {
        return $this->nationalNews($request, ['forcedMediaTab' => 'electronic']);
    }

    public function nationalPressMedia(Request $request): Response
    {
        return $this->nationalNews($request, ['forcedMediaTab' => 'press']);
    }

    public function internationalNews(Request $request, array $params = []): Response
    {
        $forcedMediaTab = (string)($params['forcedMediaTab'] ?? '');
        $mediaTab = $forcedMediaTab !== '' ? $forcedMediaTab : ($request->query('media', 'press') === 'electronic' ? 'electronic' : 'press');
        $news = Database::fetchAll("SELECT * FROM news_items WHERE news_scope = 'INTERNATIONAL' ORDER BY sort_order ASC, publish_date DESC");
        $videos = VideoService::getPublicVideos('INTERNATIONAL');
        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'news-international' LIMIT 1");
        $section = Database::fetchOne("SELECT * FROM sections WHERE section_key = 'news_international_header' LIMIT 1");

        $seo = SeoService::resolve('/news/international', [
            'title' => $mediaTab === 'electronic'
                ? 'International News — Electronic Media | Dynamice Children Academy'
                : ($page['title'] ?? ($section['heading'] ?? 'International News & Media — Dynamice Children Academy')),
            'metaTitle' => $page['meta_title'] ?? 'International News & Press Coverage | Dynamice Children Academy',
            'metaDescription' => $page['meta_description'] ?? 'Global television broadcasts, press reports, and cultural commentary from our foreign festival appearances.',
        ]);

        return (new Response())->html(View::render('public.news_intl', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'news' => $news,
            'videos' => $videos,
            'mediaTab' => $mediaTab,
            'page' => $page,
            'section' => $section,
        ]));
    }

    public function internationalElectronicMedia(Request $request): Response
    {
        return $this->internationalNews($request, ['forcedMediaTab' => 'electronic']);
    }

    public function internationalPressMedia(Request $request): Response
    {
        return $this->internationalNews($request, ['forcedMediaTab' => 'press']);
    }

    public function blogs(Request $request): Response
    {
        $blogs = Database::fetchAll("SELECT * FROM blog_posts WHERE status = 'PUBLISHED' ORDER BY published_at DESC");
        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'blog' LIMIT 1");
        $section = Database::fetchOne("SELECT * FROM sections WHERE section_key = 'blog_header' LIMIT 1");

        $seo = SeoService::resolve('/blogs', [
            'title' => $page['title'] ?? ($section['heading'] ?? 'Dance Stories & Insights — Dynamice Children Academy'),
            'metaTitle' => $page['meta_title'] ?? 'Dance Stories & Insights | Dynamice Children Academy',
            'metaDescription' => $page['meta_description'] ?? 'Reflections on pedagogy, Indian performing arts traditions, and artistic growth for young learners.',
        ]);

        return (new Response())->html(View::render('public.blogs', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'blogs' => $blogs,
            'page' => $page,
            'section' => $section,
        ]));
    }

    public function blogDetail(Request $request, array $params = []): Response
    {
        $slug = $params['slug'] ?? $request->param('slug');
        $blog = Database::fetchOne("SELECT * FROM blog_posts WHERE slug = :slug AND status = 'PUBLISHED' LIMIT 1", ['slug' => $slug]);

        if (!$blog) {
            $resp = new Response();
            $resp->status(404);
            return $resp->html(View::render('errors.404', ['title' => 'Story Not Found', 'uri' => "/blogs/{$slug}"]), 404);
        }

        $recentBlogs = Database::fetchAll("SELECT id, slug, title, published_at FROM blog_posts WHERE id != :id AND status = 'PUBLISHED' ORDER BY published_at DESC LIMIT 4", ['id' => $blog['id']]);

        $seo = SeoService::resolve("/blogs/{$slug}", [
            'title' => "{$blog['title']} — Dance Stories",
            'metaTitle' => $blog['meta_title'] ?: $blog['title'],
            'metaDescription' => $blog['meta_description'] ?: substr(strip_tags($blog['excerpt'] ?? $blog['content']), 0, 160),
            'ogImage' => $blog['featured_image_url'] ?? null,
            'ogType' => 'article',
            'article' => $blog,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Dance Stories', 'url' => '/blogs'],
                ['name' => $blog['title'], 'url' => "/blogs/{$slug}"]
            ]
        ]);

        return (new Response())->html(View::render('public.blog_detail', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'blog' => $blog,
            'recentBlogs' => $recentBlogs,
        ]));
    }

    public function contact(Request $request): Response
    {
        $branches = ContentService::getBranches();
        $settings = ContentService::getSettings();
        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = 'contact' LIMIT 1");
        $section = Database::fetchOne("SELECT * FROM sections WHERE section_key = 'contact_header' LIMIT 1");

        $seo = SeoService::resolve('/contact', [
            'title' => $page['title'] ?? ($section['heading'] ?? 'Connect With Our Academy — Dynamice Children Academy'),
            'metaTitle' => $page['meta_title'] ?? 'Contact Us | Dynamice Children Academy — Nikol & Bapunagar, Ahmedabad',
            'metaDescription' => $page['meta_description'] ?? 'Have questions about admissions, batch timings, certified diploma courses, or cultural event performances? Reach out to our admissions team.',
        ]);

        return (new Response())->html(View::render('public.contact', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'branches' => $branches,
            'settings' => $settings,
            'page' => $page,
            'section' => $section,
            'csrf_token' => CSRF::getToken(),
        ]));
    }

    public function customPage(Request $request, array $params = []): Response
    {
        $slug = $params['slug'] ?? $request->param('slug');
        $page = Database::fetchOne("SELECT * FROM pages WHERE slug = :slug AND is_published = 1 LIMIT 1", ['slug' => $slug]);

        if (!$page) {
            $defaultTitles = [
                'privacy-policy' => 'Privacy Policy — Dynamice Children Academy',
                'terms' => 'Terms of Service — Dynamice Children Academy',
                'refund-policy' => 'Refund & Cancellation Policy — Dynamice Children Academy',
                'faq' => 'Frequently Asked Questions — Dynamice Children Academy',
            ];
            if (isset($defaultTitles[$slug])) {
                $page = [
                    'id' => 0,
                    'slug' => $slug,
                    'title' => $defaultTitles[$slug],
                    'subtitle' => 'Official guidelines and academy terms for parents, students, and guardians.',
                    'content' => '',
                    'banner_image_url' => null,
                ];
                $sections = [
                    [
                        'heading' => $defaultTitles[$slug],
                        'subheading' => 'Dynamice Children Academy • Regd. Trust & Cultural Organization',
                        'content' => 'Welcome to Dynamice Children Academy. We are dedicated to providing a safe, nurturing, and culturally enriching environment for all our young dance learners and families. For any questions regarding admissions, batch fees, or policies, please contact our administrative desk at info@dynamicechildrenacademy.com or call +91 91738 78750.',
                    ]
                ];
            } else {
                $resp = new Response();
                $resp->status(404);
                return $resp->html(View::render('errors.404', ['title' => 'Page Not Found', 'uri' => "/page/{$slug}"]), 404);
            }
        }

        $sections = Database::fetchAll("SELECT * FROM sections WHERE page_id = :pid AND is_visible = 1 ORDER BY sort_order ASC", ['pid' => $page['id']]);

        $seo = SeoService::resolve("/page/{$slug}", [
            'title' => $page['title'] ?? 'Custom Page',
            'metaTitle' => $page['meta_title'] ?? $page['title'],
            'metaDescription' => $page['meta_description'] ?? ($page['subtitle'] ?? ''),
            'bannerImage' => $page['banner_image_url'] ?? null,
        ]);

        return (new Response())->html(View::render('public.custom_page', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'page' => $page,
            'sections' => $sections,
        ]));
    }

    public function privacyPolicy(Request $request): Response
    {
        $settings = ContentService::getSettings();
        $seo = SeoService::resolve('/privacy-policy', [
            'title' => 'Privacy Policy & Student Safety — Dynamice Children Academy',
            'metaTitle' => 'Privacy Policy & Child Protection | Dynamice Children Academy Ahmedabad',
            'metaDescription' => 'How Dynamice Children Academy collects, protects, and respects the personal information and media consent of our young students, parents, and community.',
        ]);

        return (new Response())->html(View::render('public.privacy_policy', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'settings' => $settings,
        ]));
    }

    public function terms(Request $request): Response
    {
        $settings = ContentService::getSettings();
        $seo = SeoService::resolve('/terms', [
            'title' => 'Terms of Service & Studio Code — Dynamice Children Academy',
            'metaTitle' => 'Terms of Service & Enrolment Guidelines | Dynamice Children Academy',
            'metaDescription' => 'General rules, admission terms, studio codes of conduct, attendance standards, and fee policies governing student training at Dynamice Children Academy.',
        ]);

        return (new Response())->html(View::render('public.terms', [
            'seo' => $seo,
            'title' => $seo['title'],
            'metaTitle' => $seo['metaTitle'],
            'metaDescription' => $seo['metaDescription'],
            'canonicalUrl' => $seo['canonicalUrl'],
            'settings' => $settings,
        ]));
    }

    public function refundPolicy(Request $request): Response
    {
        return $this->terms($request);
    }

    public function submitEnquiry(Request $request): Response
    {
        $token = $request->post('csrf_token');
        if (!CSRF::validate($token)) {
            if ($request->isAjax() || strpos($request->header('Accept') ?? '', 'json') !== false) {
                return (new Response())->json(['success' => false, 'message' => 'Invalid or expired security token.'], 400);
            }
            return (new Response())->redirect('/contact?error=Invalid+or+expired+security+token.');
        }

        $studentName = trim((string) ($request->post('name') ?: $request->post('student_name')));
        $parentName = trim((string) $request->post('parent_name'));
        $phone = trim((string) $request->post('phone'));
        $email = trim((string) $request->post('email'));
        $subject = trim((string) ($request->post('subject') ?: 'Student Admission Enquiry'));
        $message = trim((string) $request->post('message'));
        $branch = trim((string) ($request->post('preferred_branch') ?: $request->post('preferredBranch') ?: 'Nikol Branch (HQ)'));

        if (empty($studentName) || empty($phone)) {
            if ($request->isAjax() || strpos($request->header('Accept') ?? '', 'json') !== false) {
                return (new Response())->json(['success' => false, 'message' => 'Full name and phone number are required.'], 422);
            }
            return (new Response())->redirect('/contact?error=Full+name+and+phone+number+are+required.');
        }

        $studentName = htmlspecialchars($studentName, ENT_QUOTES, 'UTF-8');
        $parentName = htmlspecialchars($parentName, ENT_QUOTES, 'UTF-8');
        $phone = preg_replace('/[^0-9+\-\s()]/', '', $phone);
        $combinedName = !empty($parentName) ? "{$studentName} (Parent: {$parentName})" : $studentName;

        try {
            Database::query(
                "INSERT INTO enquiries (name, email, phone, subject, message, preferred_branch, status, created_at, updated_at) 
                 VALUES (:name, :email, :phone, :subject, :msg, :branch, 'NEW', NOW(), NOW())",
                [
                    'name' => $combinedName,
                    'email' => $email ?: 'not_provided@academy.com',
                    'phone' => $phone,
                    'subject' => $subject,
                    'msg' => $message ?: 'Admission enquiry submitted via website form.',
                    'branch' => $branch,
                ]
            );

            if ($request->isAjax() || strpos($request->header('Accept') ?? '', 'json') !== false) {
                return (new Response())->json(['success' => true, 'message' => 'Thank you! Your enquiry has been submitted. Our admission desk will reach out within 24 hours.']);
            }
            return (new Response())->redirect('/contact?success=Thank+you!+Your+enquiry+has+been+submitted+successfully.');
        } catch (\Throwable $e) {
            if ($request->isAjax() || strpos($request->header('Accept') ?? '', 'json') !== false) {
                return (new Response())->json(['success' => false, 'message' => 'Database error recording enquiry: ' . $e->getMessage()], 500);
            }
            return (new Response())->redirect('/contact?error=Database+error+recording+enquiry.');
        }
    }

    public function subscribeNewsletter(Request $request): Response
    {
        $email = trim((string) $request->post('email'));
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return (new Response())->json(['success' => false, 'message' => 'Please provide a valid email address.'], 422);
        }

        try {
            $existing = Database::fetchOne("SELECT id FROM newsletter_subscribers WHERE email = :email LIMIT 1", ['email' => $email]);
            if ($existing) {
                return (new Response())->json(['success' => true, 'message' => 'You are already subscribed to our newsletter!']);
            }

            Database::query(
                "INSERT INTO newsletter_subscribers (email, is_subscribed, subscribed_at) VALUES (:email, 1, NOW())",
                ['email' => $email]
            );
            return (new Response())->json(['success' => true, 'message' => 'Successfully subscribed to academy updates!']);
        } catch (\Throwable $e) {
            return (new Response())->json(['success' => false, 'message' => 'Failed to subscribe: ' . $e->getMessage()], 500);
        }
    }

    public function sitemapXml(Request $request): Response
    {
        $baseUrl = SeoService::getBaseUrl();

        $routes = [
            '/' => ['freq' => 'weekly', 'prio' => '1.0'],
            '/about' => ['freq' => 'monthly', 'prio' => '0.8'],
            '/gallery' => ['freq' => 'weekly', 'prio' => '0.8'],
            '/awards' => ['freq' => 'monthly', 'prio' => '0.8'],
            '/associations' => ['freq' => 'monthly', 'prio' => '0.7'],
            '/journey/national' => ['freq' => 'monthly', 'prio' => '0.7'],
            '/journey/international' => ['freq' => 'monthly', 'prio' => '0.7'],
            '/news/national' => ['freq' => 'weekly', 'prio' => '0.7'],
            '/news/international' => ['freq' => 'weekly', 'prio' => '0.7'],
            '/blogs' => ['freq' => 'weekly', 'prio' => '0.8'],
            '/contact' => ['freq' => 'monthly', 'prio' => '0.8'],
        ];

        // Fetch published blog slugs
        try {
            $blogs = Database::fetchAll("SELECT slug, updated_at FROM blog_posts WHERE status = 'PUBLISHED'");
        } catch (\Throwable $e) {
            $blogs = [];
        }

        // Fetch custom published pages
        try {
            $customPages = Database::fetchAll("SELECT slug, updated_at FROM pages WHERE is_published = 1 AND slug NOT IN ('home', 'about', 'award', 'gallery', 'contact', 'blog', 'journey-national', 'journey-international', 'news-national', 'news-international')");
        } catch (\Throwable $e) {
            $customPages = [];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($routes as $route => $meta) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($baseUrl . $route, ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= "    <changefreq>{$meta['freq']}</changefreq>\n";
            $xml .= "    <priority>{$meta['prio']}</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($blogs as $b) {
            $date = date('Y-m-d', strtotime($b['updated_at'] ?? 'now'));
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($baseUrl . '/blogs/' . $b['slug'], ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= "    <lastmod>{$date}</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.7</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($customPages as $cp) {
            $date = date('Y-m-d', strtotime($cp['updated_at'] ?? 'now'));
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($baseUrl . '/page/' . $cp['slug'], ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= "    <lastmod>{$date}</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.6</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        $res = new Response();
        $res->header('Content-Type', 'application/xml; charset=utf-8');
        return $res->html($xml);
    }

    public function robotsTxt(Request $request): Response
    {
        $baseUrl = SeoService::getBaseUrl();
        $txt = "User-agent: *\n";
        $txt .= "Allow: /\n";
        $txt .= "Disallow: /admin\n";
        $txt .= "Disallow: /admin/\n";
        $txt .= "Disallow: /health\n";
        $txt .= "Disallow: /api/\n\n";
        $txt .= "Sitemap: {$baseUrl}/seo/sitemap.xml\n";

        $res = new Response();
        $res->header('Content-Type', 'text/plain; charset=utf-8');
        return $res->html($txt);
    }
}
