<?php
ob_start();

$pageTitle = !empty($page['title']) ? $page['title'] : 'Our National Journey';
$pageSubtitle = !empty($page['subtitle']) ? $page['subtitle'] : 'Showcasing the vibrant folk heritage of Gujarat on premier national stages, Rashtriya Lok Utsavs, and state festivals.';

$mapSec = $sections['national_map_showcase'] ?? [];
$mapData = !empty($mapSec['content']) ? json_decode($mapSec['content'], true) : [];
$heroBadge = $mapData['hero_badge'] ?? ($mapSec['subheading'] ?? 'Across India');

// Fallback events if database is empty
$displayEvents = !empty($events) ? $events : [
    [
        'id' => 1,
        'event_type' => 'NATIONAL',
        'title' => 'Delhi Republic Day National Cultural Conclave',
        'festival_name' => 'Rashtriya Lok Utsav',
        'country' => 'India',
        'city' => 'New Delhi',
        'year' => 2023,
        'description' => 'Represented Gujarat state folk traditions with 40 child artists at the National Cultural Conclave in the presence of national dignitaries.',
        'participants_count' => 40,
        'cover_image_url' => '/assets/national/year1.jpg',
    ],
    [
        'id' => 2,
        'event_type' => 'NATIONAL',
        'title' => 'All India Inter-State Folk Dance Festival',
        'festival_name' => 'Surajkund Crafts & Folk Mela',
        'country' => 'India',
        'city' => 'Haryana',
        'year' => 2022,
        'description' => 'Award-winning Gujarati Garba and Bhavai dance showcase featuring intricate footwork and traditional brass headgear.',
        'participants_count' => 32,
        'cover_image_url' => '/assets/national/year2.jpg',
    ],
    [
        'id' => 3,
        'event_type' => 'NATIONAL',
        'title' => 'Mumbai Cultural Conclave & Heritage Meet',
        'festival_name' => 'Maharashtra Cultural Exchange',
        'country' => 'India',
        'city' => 'Mumbai',
        'year' => 2019,
        'description' => 'Grand folk presentation demonstrating unity in diversity through collaborative child performances.',
        'participants_count' => 28,
        'cover_image_url' => '/assets/national/year3.jpg',
    ],
];
?>

<div class="min-h-screen text-slate-900 relative overflow-hidden bg-white">
    <!-- =========================================================================
        HERO BANNER: Across India & Our National Journey (SS 1 Matching)
        ========================================================================= -->
    <section class="relative bg-gradient-to-r from-gray-950 via-slate-900 to-gray-950 text-white py-20 lg:py-24 overflow-hidden">
        <!-- Top Iridescent Rainbow Line -->
        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-pink-500 via-amber-400 via-emerald-400 via-cyan-400 to-purple-500 opacity-80"></div>
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-amber-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="w-full px-3 sm:px-6 lg:px-8 xl:px-12 text-center relative z-10">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-widest text-white shadow-sm mb-4 border border-white/20 bg-white/10 backdrop-blur-md">
                <span class="w-2 h-2 rounded-full bg-gradient-to-r from-pink-500 via-amber-400 to-cyan-400 animate-pulse"></span>
                <?= htmlspecialchars($heroBadge, ENT_QUOTES, 'UTF-8') ?>
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white">
                <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-gray-300 max-w-2xl mx-auto font-normal">
                <?= htmlspecialchars($pageSubtitle, ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>
    </section>

    <!-- =========================================================================
        SECTION 2: 3-COLUMN NATIONAL TOURS GRID (2025 Down to 2003)
        ========================================================================= -->
    <section class="py-12 sm:py-16 relative overflow-hidden bg-gradient-to-b from-amber-50/40 via-rose-50/30 to-slate-50">
        <!-- Ambient Blooms -->
        <div class="absolute top-1/4 -left-24 w-[500px] h-[500px] bg-amber-400/20 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute bottom-1/4 -right-24 w-[500px] h-[500px] bg-emerald-400/20 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="w-full px-3 sm:px-6 lg:px-8 xl:px-12 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($displayEvents as $index => $evt): ?>
                    <?php
                    $displayImage = !empty($evt['cover_image_url']) ? $evt['cover_image_url'] : '/assets/gallery/' . (($index % 8) + 1) . '.jpg';
                    $cityName = !empty($evt['city']) ? $evt['city'] : 'India';
                    $locationLabel = !empty($evt['city']) ? "{$evt['city']}, " . ($evt['country'] ?? 'India') : ($evt['country'] ?? 'India');
                    if (empty($evt['city']) && !empty($evt['country'])) {
                        $locationLabel = ", " . $evt['country'];
                    }
                    $yearText = !empty($evt['year']) ? $evt['year'] : '2026';
                    ?>
                    <div class="group relative rounded-3xl p-6 flex flex-col justify-between transition-all duration-500 hover:-translate-y-2.5 hover:shadow-[0_25px_50px_-12px_rgba(245,158,11,0.35)] border border-white/90 overflow-hidden bg-white/95 backdrop-blur-md shadow-md">
                        
                        <!-- Top Color Accent Bar -->
                        <div class="absolute top-0 inset-x-0 h-2.5 bg-gradient-to-r from-amber-500 via-orange-400 to-pink-500 rounded-t-3xl shadow-xs"></div>

                        <div class="space-y-4 relative z-10 pt-1">
                            <!-- Stage Image with Zoom Lightbox -->
                            <div
                                onclick="openTourLightbox('<?= htmlspecialchars($displayImage, ENT_QUOTES, 'UTF-8') ?>')"
                                class="relative aspect-[4/3] rounded-2xl overflow-hidden bg-gray-100 border-2 border-white/80 shadow-md cursor-pointer group/img"
                            >
                                <img
                                    src="<?= htmlspecialchars($displayImage, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($evt['title'] ?? 'National Tour', ENT_QUOTES, 'UTF-8') ?>"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover/img:scale-108"
                                    onerror="this.src='/assets/gallery/<?= ($index % 8) + 1 ?>.jpg';"
                                >

                                <!-- State / India badge on image -->
                                <div class="absolute top-3 left-3 p-1 rounded-lg bg-gray-950/75 backdrop-blur-xs border border-white/30 shadow-md flex items-center gap-1.5 px-2 z-10">
                                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                                    <span class="text-[10px] font-black text-white"><?= htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8') ?></span>
                                </div>

                                <!-- Hover Overlay -->
                                <div class="absolute inset-0 bg-gray-950/50 backdrop-blur-xs opacity-0 group-hover/img:opacity-100 transition-opacity flex items-center justify-center text-white gap-2 font-bold text-xs">
                                    <svg class="h-5 w-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                    <span>View Photo</span>
                                </div>
                            </div>

                            <!-- Metadata Badges Row -->
                            <div class="flex items-center justify-between text-xs pt-1">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-bold uppercase tracking-wider text-[11px] border backdrop-blur-md bg-amber-100/90 text-amber-800 border-amber-300">
                                    <svg class="h-3 w-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span><?= htmlspecialchars($locationLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                </span>
                                <span class="flex items-center gap-1 font-bold text-gray-600">
                                    <svg class="h-3.5 w-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <?= htmlspecialchars((string)$yearText, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>

                            <!-- Event Title -->
                            <h3 class="text-xl font-extrabold text-gray-900 group-hover:text-pink-600 transition-colors leading-snug line-clamp-2">
                                <?= htmlspecialchars($evt['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <!-- Event Subtitle / Festival Name -->
                            <?php if (!empty($evt['festival_name'])): ?>
                                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider truncate">
                                    EVENT: <?= htmlspecialchars($evt['festival_name'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>

                            <!-- Description -->
                            <p class="text-sm text-gray-600 leading-relaxed font-normal line-clamp-3">
                                <?= htmlspecialchars($evt['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>

                        <!-- Card Footer -->
                        <div class="pt-4 mt-4 border-t border-gray-100/80 flex items-center justify-between relative z-10">
                            <button
                                type="button"
                                onclick="openTourLightbox('<?= htmlspecialchars($displayImage, ENT_QUOTES, 'UTF-8') ?>')"
                                class="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-pink-600 hover:text-pink-800 transition-colors cursor-pointer"
                            >
                                <span>View Photo</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            </button>
                            <?php if (!empty($evt['participants_count'])): ?>
                                <span class="text-[11px] font-bold text-gray-500 bg-gray-100/80 px-2.5 py-0.5 rounded-full border border-gray-200">
                                    <?= (int)$evt['participants_count'] ?> Artists
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =========================================================================
        LIGHTBOX PHOTO PREVIEW MODAL
        ========================================================================= -->
    <div
        id="tourLightboxModal"
        onclick="closeTourLightbox()"
        class="hidden fixed inset-0 z-50 bg-gray-950/90 backdrop-blur-sm flex items-center justify-center p-4 sm:p-8"
    >
        <div
            onclick="event.stopPropagation()"
            class="relative max-w-4xl max-h-[90vh] bg-gray-900 rounded-3xl overflow-hidden shadow-2xl p-2 border border-gray-800"
        >
            <button
                type="button"
                onclick="closeTourLightbox()"
                class="absolute top-4 right-4 z-10 p-2 rounded-full bg-gray-950/70 text-white hover:bg-pink-600 transition-colors cursor-pointer"
                title="Close Lightbox"
            >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <img
                id="tourLightboxImg"
                src=""
                alt="National Tour Photo Preview"
                class="w-full h-auto max-h-[80vh] object-contain rounded-2xl mx-auto"
            >
        </div>
    </div>
</div>

<script>
function openTourLightbox(src) {
    var modal = document.getElementById('tourLightboxModal');
    var img = document.getElementById('tourLightboxImg');
    if (modal && img) {
        img.src = src;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function closeTourLightbox() {
    var modal = document.getElementById('tourLightboxModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeTourLightbox();
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php';
