<?php
ob_start();
?>
<!-- Full-Width Image Hero Banner Slider -->
<section class="relative w-full overflow-hidden bg-slate-950" id="hero-slider-section">
    <?php
    $slides = !empty($heroImages) ? $heroImages : [
        ['url' => '/assets/banners/homebanner.jpg', 'title' => 'Dynamic Children Academy Showcase'],
        ['url' => '/assets/about/academy_group.jpg', 'title' => 'Cultural Dance Troupe'],
        ['url' => '/assets/about/founded-2002-stage.jpg', 'title' => 'Traditional Heritage Stage Showcase'],
        ['url' => '/assets/about/dance-teaching-steps.jpg', 'title' => 'Mastery & Technique Training'],
        ['url' => '/assets/gallery/1.jpg', 'title' => 'Folk Dance Troupe'],
        ['url' => '/assets/gallery/2.jpg', 'title' => 'Classical Garba & Raas'],
    ];
    ?>
    <!-- Full-Width Slider Container -->
    <div class="relative w-full h-[360px] sm:h-[480px] md:h-[600px] lg:h-[740px] xl:h-[800px] select-none" id="hero-carousel-container" aria-label="Hero Image Banner">
        <!-- Slides Track -->
        <div id="hero-slider-track" class="w-full h-full relative overflow-hidden">
            <?php foreach ($slides as $index => $item): ?>
            <div class="hero-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out <?= $index === 0 ? 'opacity-100 z-10 pointer-events-auto' : 'opacity-0 z-0 pointer-events-none' ?>"
                 data-slide-index="<?= $index ?>">
                <img src="<?= htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($item['title'] ?? 'Dynamic Children Academy Performance', ENT_QUOTES, 'UTF-8') ?>"
                     loading="<?= $index === 0 ? 'eager' : 'lazy' ?>"
                     class="w-full h-full object-cover object-center block"
                     onerror="this.onerror=null;this.src='/assets/banners/homebanner.jpg';">
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Navigation Controls: Previous Button -->
        <button id="hero-prev-btn"
                type="button"
                class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/40 hover:bg-black/75 text-white/90 hover:text-white backdrop-blur-sm flex items-center justify-center transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-white/50"
                aria-label="Previous Slide">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>

        <!-- Navigation Controls: Next Button -->
        <button id="hero-next-btn"
                type="button"
                class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/40 hover:bg-black/75 text-white/90 hover:text-white backdrop-blur-sm flex items-center justify-center transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-white/50"
                aria-label="Next Slide">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>

        <!-- Pagination Dots -->
        <div id="hero-pagination-dots" class="absolute bottom-4 sm:bottom-6 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2.5" role="tablist" aria-label="Carousel pagination">
            <!-- Injected via JavaScript based on slide count -->
        </div>
    </div>
</section>

<!-- Heading Immediately Below Hero (CMS Dynamic Rotating Heading) -->
<section class="bg-white py-4 sm:py-6 border-b border-slate-100" id="hero-heading-section">
    <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6 text-center space-y-1 sm:space-y-1.5">
        <?php
        $rawHeading = trim($sections['hero']['heading'] ?? 'Empowering Young Minds Through');
        if (empty($rawHeading) || $rawHeading === 'Culture Is a Way of Life') {
            $fixedHeading = 'Empowering Young Minds Through';
        } else {
            $fixedHeading = $rawHeading;
        }

        $phrasesList = [];
        if (!empty($heroPhrases)) {
            foreach ($heroPhrases as $p) {
                if (is_array($p) && !empty($p['phrase'])) {
                    $phrasesList[] = trim($p['phrase']);
                } elseif (is_string($p) && !empty($p)) {
                    $phrasesList[] = trim($p);
                }
            }
        }
        if (empty($phrasesList)) {
            $phrasesList = ['Indian Dance', 'Classical Dance', 'Cultural Excellence', 'Artistic Expression', 'Creative Learning'];
        }

        $initialPhrase = $phrasesList[0] ?? 'Indian Dance';
        $durationSeconds = isset($heroRotationDuration) ? max(2, min(15, (int)$heroRotationDuration)) : 3;
        $transitionMode = isset($heroTransitionStyle) && in_array($heroTransitionStyle, ['slide-fade', 'fade', 'slide-up'], true) ? $heroTransitionStyle : 'slide-fade';
        ?>
        <h2 class="font-serif text-2xl sm:text-[26px] font-bold text-slate-800 tracking-tight leading-snug"
            id="hero-rotating-heading"
            data-phrases="<?= htmlspecialchars(json_encode(array_values($phrasesList)), ENT_QUOTES, 'UTF-8') ?>"
            data-duration="<?= $durationSeconds ?>"
            data-transition="<?= htmlspecialchars($transitionMode, ENT_QUOTES, 'UTF-8') ?>"
            aria-label="<?= htmlspecialchars($fixedHeading . ' ' . $initialPhrase, ENT_QUOTES, 'UTF-8') ?>">
            <span class="hero-fixed-heading"><?= htmlspecialchars($fixedHeading, ENT_QUOTES, 'UTF-8') ?></span>
            <span class="hero-phrase-wrapper inline-flex items-baseline justify-center relative overflow-hidden align-baseline ml-1 sm:ml-1.5" id="hero-phrase-wrapper">
                <span class="hero-dynamic-phrase text-amber-500 font-extrabold inline-block transition-all duration-300 transform-gpu"
                      id="hero-dynamic-phrase"
                      aria-live="polite">
                    <?= htmlspecialchars($initialPhrase, ENT_QUOTES, 'UTF-8') ?>
                </span>
            </span>
        </h2>
        <?php if (!empty($sections['hero']['subheading'])): ?>
        <p class="text-xs sm:text-sm text-slate-500 max-w-2xl mx-auto">
            <?= htmlspecialchars($sections['hero']['subheading'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <?php endif; ?>
    </div>
</section>

<!-- Academy Stats Counter Bar -->
<!-- <section class="bg-amber-600 text-white py-8 border-y border-amber-700 shadow-inner">
    <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center divide-y md:divide-y-0 md:divide-x divide-amber-500/40">
            <div class="pt-2 md:pt-0">
                <span class="font-serif text-3xl sm:text-4xl font-bold block mb-1">25+</span>
                <span class="text-xs font-medium uppercase tracking-wider text-amber-100">Years of Legacy</span>
            </div>
            <div class="pt-2 md:pt-0">
                <span class="font-serif text-3xl sm:text-4xl font-bold block mb-1">15,000+</span>
                <span class="text-xs font-medium uppercase tracking-wider text-amber-100">Students Mentored</span>
            </div>
            <div class="pt-2 md:pt-0">
                <span class="font-serif text-3xl sm:text-4xl font-bold block mb-1">15+</span>
                <span class="text-xs font-medium uppercase tracking-wider text-amber-100">Countries Toured</span>
            </div>
            <div class="pt-2 md:pt-0">
                <span class="font-serif text-3xl sm:text-4xl font-bold block mb-1">50+</span>
                <span class="text-xs font-medium uppercase tracking-wider text-amber-100">State & World Honors</span>
            </div>
        </div>
    </div>
</section> -->

<!-- Academy Curriculum & Visual Archive (Services, Disciplines & Stage Moments) -->
<section id="curriculum-disciplines" class="py-12 sm:py-20 bg-slate-50 border-t border-b border-slate-200/60 w-full overflow-hidden">
    <div class="w-full px-3 sm:px-6 lg:px-8 xl:px-12 relative z-10">
        <!-- Section Header -->
        <div class="text-center max-w-4xl mx-auto mb-10 space-y-3">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/90 border border-slate-200/80 shadow-xs text-xs font-black uppercase tracking-widest text-slate-800">
                <span class="text-amber-500">✦</span>
                <span>ACADEMY CURRICULUM & VISUAL ARCHIVE</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                Services, Disciplines & Stage Moments
            </h2>
            <p class="text-sm sm:text-base text-slate-600 font-medium max-w-2xl mx-auto">
                Explore our structured child-centric pedagogy, diverse genres, and authentic stage recitals.
            </p>
        </div>

        <!-- 7 Category Selector Tabs -->
        <div class="w-full flex items-center justify-center pb-6">
            <div class="flex items-center justify-center flex-wrap gap-2 sm:gap-3 p-2 rounded-full bg-white/95 border-2 border-slate-200/80 shadow-lg max-w-full" role="tablist" aria-label="Curriculum & Discipline Categories" id="discipline-tablist">
                <?php
                $activeTabKey = null;
                foreach ($disciplines as $dk => $dv) {
                    if (!empty($dv['isDefault'])) {
                        $activeTabKey = $dk;
                        break;
                    }
                }
                if ($activeTabKey === null) {
                    $activeTabKey = isset($disciplines['dance']) ? 'dance' : array_key_first($disciplines);
                }
                foreach ($disciplines as $key => $d):
                    $isSelected = ($key === $activeTabKey);
                ?>
                <button
                    type="button"
                    role="tab"
                    id="tab-btn-<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                    data-discipline="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                    data-pill-color="<?= htmlspecialchars($d['pillColor'], ENT_QUOTES, 'UTF-8') ?>"
                    data-active-bg="<?= htmlspecialchars($d['activeBg'], ENT_QUOTES, 'UTF-8') ?>"
                    aria-controls="panel-<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                    aria-selected="<?= $isSelected ? 'true' : 'false' ?>"
                    tabindex="<?= $isSelected ? '0' : '-1' ?>"
                    class="discipline-tab-btn px-4 sm:px-6 py-2 sm:py-2.5 rounded-full text-xs sm:text-sm font-black tracking-wider transition-all duration-300 transform active:scale-95 <?= $isSelected ? 'bg-gradient-to-r ' . $d['activeBg'] . ' text-white shadow-xl scale-105 border-2 border-white ring-2 ring-white/60' : $d['pillColor'] . ' opacity-85 hover:opacity-100 hover:scale-102 border border-white/70 shadow-xs' ?>"
                >
                    <?= htmlspecialchars($d['tabLabel'], ENT_QUOTES, 'UTF-8') ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Dynamic Category Content Panels -->
        <div class="w-full" id="discipline-panels-container">
            <?php
            foreach ($disciplines as $key => $d):
                $isPanelActive = ($key === $activeTabKey);
            ?>
            <div
                id="panel-<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                role="tabpanel"
                aria-labelledby="tab-btn-<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                class="discipline-panel <?= $isPanelActive ? '' : 'hidden' ?> w-full bg-white rounded-3xl border border-slate-200/90 shadow-2xl overflow-hidden relative transition-opacity duration-300"
            >
                <!-- Top Iridescent Accent Strip -->
                <div class="absolute top-0 inset-x-0 h-2.5 bg-gradient-to-r <?= htmlspecialchars($d['activeBg'], ENT_QUOTES, 'UTF-8') ?> shadow-sm z-20"></div>

                <!-- TOP HALF: 50/50 Split (Left: Content, Right: Edge-to-Edge Flush Image) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 items-stretch min-h-[460px] lg:min-h-[520px]">
                    <!-- Left Side: Generous Padding, Title & Exact Paragraphs -->
                    <div class="p-8 sm:p-12 lg:p-14 xl:p-16 flex flex-col justify-center space-y-5 bg-white">
                        <h3 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                            <?= htmlspecialchars($d['title'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <!-- Exact paragraphs -->
                        <div class="text-xs sm:text-sm lg:text-[15px] text-slate-700 leading-relaxed space-y-4 font-normal">
                            <?php foreach ($d['paragraphs'] as $p): ?>
                                <p><?= htmlspecialchars($p, ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endforeach; ?>
                        </div>

                        <!-- Enroll CTA Button -->
                        <div class="pt-2">
                            <a
                                href="/contact?service=<?= urlencode($key) ?>"
                                class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full text-xs sm:text-sm font-black uppercase tracking-wider text-white bg-gradient-to-r <?= htmlspecialchars($d['activeBg'], ENT_QUOTES, 'UTF-8') ?> shadow-lg hover:shadow-xl transition-all hover:scale-102"
                            >
                                <span><?= htmlspecialchars($d['ctaText'] ?? 'Enroll for Free Trial Session', ENT_QUOTES, 'UTF-8') ?></span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Right Side: Flush Full-Bleed Image (Touches top, bottom, right edge) -->
                    <div class="relative w-full h-[360px] sm:h-[440px] lg:h-full min-h-[360px] lg:min-h-full overflow-hidden bg-slate-100">
                        <img
                            src="<?= htmlspecialchars($d['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($d['title'], ENT_QUOTES, 'UTF-8') ?>"
                            class="w-full h-full object-cover"
                            loading="lazy"
                        >
                    </div>
                </div>

                <!-- BOTTOM HALF: Full-Width 6-Item Grid Underneath -->
                <div class="border-t border-slate-200/60 p-6 sm:p-10 lg:p-12 xl:p-14 bg-slate-50/50 relative z-10 w-full">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                        <div>
                            <div class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-pink-600 mb-1">
                                <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span><?= htmlspecialchars($d['title'], ENT_QUOTES, 'UTF-8') ?> Visual Showcase</span>
                            </div>
                            <h4 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">
                                <?= htmlspecialchars($d['subItemsHeader'], ENT_QUOTES, 'UTF-8') ?>
                            </h4>
                        </div>

                        <!-- Explore Full Academy Gallery Link -->
                        <a
                            href="/gallery"
                            class="inline-flex items-center gap-2 text-xs sm:text-sm font-black uppercase tracking-wider text-amber-600 hover:text-amber-700 transition-colors"
                        >
                            <span>Explore Full Academy Gallery →</span>
                        </a>
                    </div>

                    <!-- 6 Sub-Items Grid: 1 Image for each item, spreading across full width -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5 xl:gap-6 w-full">
                        <?php foreach ($d['subItems'] as $idx => $item): ?>
                        <div class="group/card rounded-2xl bg-white border border-slate-200/80 p-3 sm:p-3.5 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <!-- Item Image -->
                                <div class="relative aspect-square rounded-xl overflow-hidden bg-slate-100 border border-slate-100 mb-3 group/img">
                                    <img
                                        src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                                        loading="lazy"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover/card:scale-110"
                                    >
                                    <div class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-slate-900/70 text-[9px] font-black text-white">
                                        #<?= $idx + 1 ?>
                                    </div>
                                </div>

                                <!-- Title -->
                                <h5 class="text-xs sm:text-sm font-black text-slate-900 leading-snug line-clamp-1 mb-1">
                                    <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                                </h5>

                                <!-- Detail -->
                                <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed line-clamp-2">
                                    <?= htmlspecialchars($item['detail'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <!-- More button -->
                            <div class="pt-3 mt-3 border-t border-slate-100">
                                <a
                                    href="/gallery"
                                    class="inline-flex items-center gap-1 text-[11px] font-bold text-pink-600 hover:text-pink-700 transition-colors"
                                >
                                    <span>More</span>
                                    <span>→</span>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Vanilla JS for Interactive Disciplines Tabs -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tablist = document.getElementById('discipline-tablist');
    if (!tablist) return;

    const tabs = Array.from(tablist.querySelectorAll('.discipline-tab-btn'));
    const panels = Array.from(document.querySelectorAll('.discipline-panel'));

    function selectTab(selectedBtn) {
        const targetKey = selectedBtn.getAttribute('data-discipline');
        if (!targetKey) return;

        tabs.forEach(btn => {
            const isMatch = btn === selectedBtn;
            btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
            btn.setAttribute('tabindex', isMatch ? '0' : '-1');

            const pillColor = btn.getAttribute('data-pill-color') || '';
            const activeBg = btn.getAttribute('data-active-bg') || '';

            // Clean active / inactive classes
            btn.className = 'discipline-tab-btn px-4 sm:px-6 py-2 sm:py-2.5 rounded-full text-xs sm:text-sm font-black tracking-wider transition-all duration-300 transform active:scale-95 ';

            if (isMatch) {
                btn.className += 'bg-gradient-to-r ' + activeBg + ' text-white shadow-xl scale-105 border-2 border-white ring-2 ring-white/60';
            } else {
                btn.className += pillColor + ' opacity-85 hover:opacity-100 hover:scale-102 border border-white/70 shadow-xs';
            }
        });

        panels.forEach(panel => {
            const isPanelMatch = panel.id === 'panel-' + targetKey;
            if (isPanelMatch) {
                panel.classList.remove('hidden');
                panel.style.opacity = '0';
                setTimeout(() => {
                    panel.style.opacity = '1';
                }, 20);
            } else {
                panel.classList.add('hidden');
            }
        });
    }

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', function () {
            selectTab(this);
        });

        tab.addEventListener('keydown', function (e) {
            let newIndex = null;
            if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                newIndex = (index + 1) % tabs.length;
            } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                newIndex = (index - 1 + tabs.length) % tabs.length;
            } else if (e.key === 'Home') {
                newIndex = 0;
            } else if (e.key === 'End') {
                newIndex = tabs.length - 1;
            }

            if (newIndex !== null) {
                e.preventDefault();
                tabs[newIndex].focus();
                selectTab(tabs[newIndex]);
            }
        });
    });
});
</script>



<!-- Participated International Festivals / Tour Flags Carousel (SS 1 Reference Design) -->
<?php if (!empty($tourFlags)): ?>
<section id="tour-flags-showcase" class="py-14 sm:py-20 bg-[#c9175d] text-white relative overflow-hidden w-full shadow-md">
    <div class="w-full px-3 sm:px-6 lg:px-8 xl:px-12 relative z-10">
        <!-- Centered Heading & Subtitle (CMS-Managed) -->
        <div class="text-center max-w-4xl mx-auto mb-8 sm:mb-12 px-4 space-y-2">
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-[40px] font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                <?= htmlspecialchars($sections['tour_flags']['heading'] ?? 'Participated International Festivals in last 12 years All Over world', ENT_QUOTES, 'UTF-8') ?>
            </h2>
            <p class="text-xs sm:text-sm text-pink-100 font-medium max-w-xl mx-auto leading-relaxed">
                <?= htmlspecialchars($sections['tour_flags']['subheading'] ?? 'Click any country flag to view live performance photos & festival achievements.', ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>

        <!-- Flag Slider Carousel with Arrows -->
        <div class="relative w-full" id="tour-flags-slider-wrapper">
            <!-- Left Arrow Button -->
            <button
                type="button"
                id="tour-flags-prev-btn"
                class="absolute -left-2 sm:left-1 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/50 hover:bg-black/80 text-white backdrop-blur-md border border-white/50 shadow-xl flex items-center justify-center transition-all hover:scale-110 cursor-pointer focus:outline-none"
                aria-label="Previous Flag"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- Right Arrow Button -->
            <button
                type="button"
                id="tour-flags-next-btn"
                class="absolute -right-2 sm:right-1 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/50 hover:bg-black/80 text-white backdrop-blur-md border border-white/50 shadow-xl flex items-center justify-center transition-all hover:scale-110 cursor-pointer focus:outline-none"
                aria-label="Next Flag"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <!-- Scrolling Flags Track (No ugly browser scrollbar) -->
            <div
                id="tour-flags-track"
                class="flex items-center gap-4 sm:gap-6 overflow-x-auto py-5 px-6 sm:px-10 scroll-smooth"
                style="scrollbar-width: none; -ms-overflow-style: none;"
            >
                <?php foreach ($tourFlags as $flag):
                    $redirectUrl = !empty($flag['target_url']) ? $flag['target_url'] : (
                        ($flag['journey_type'] ?? '') === 'NATIONAL'
                            ? '/journey/national'
                            : '/journey/international?country=' . urlencode(strtolower($flag['country_code'] ?? ''))
                    );
                    $flagImg = !empty($flag['flag_url']) ? $flag['flag_url'] : '/assets/international/' . strtolower($flag['country_code'] ?? 'in') . '.png';
                ?>
                <a
                    href="<?= htmlspecialchars($redirectUrl, ENT_QUOTES, 'UTF-8') ?>"
                    title="<?= htmlspecialchars($flag['country_name'] ?? '', ENT_QUOTES, 'UTF-8') ?> — Click to view stage photos"
                    class="group relative flex-none w-[130px] sm:w-[155px] md:w-[175px] aspect-[4/3] rounded-xl sm:rounded-2xl overflow-hidden bg-white p-1 shadow-lg hover:shadow-2xl hover:scale-110 transition-all duration-300 border-2 border-white/95 cursor-pointer block"
                >
                    <img
                        src="<?= htmlspecialchars($flagImg, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($flag['country_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full h-full object-cover rounded-lg sm:rounded-xl"
                        loading="lazy"
                        onerror="this.src='/assets/international/in.png';"
                    >

                    <!-- Subtle sheen glare -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-black/15 via-transparent to-white/30 pointer-events-none rounded-lg sm:rounded-xl"></div>

                    <!-- Tooltip on Hover showing Country Name -->
                    <div class="absolute inset-x-0 bottom-0 py-1 bg-black/85 backdrop-blur-xs text-[10px] sm:text-[11px] font-bold text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-200 truncate px-1">
                        <?= htmlspecialchars($flag['country_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Vanilla JS for Tour Flags Slider (Smooth scroll, arrows, auto-loop, pause on hover) -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const track = document.getElementById('tour-flags-track');
    const prevBtn = document.getElementById('tour-flags-prev-btn');
    const nextBtn = document.getElementById('tour-flags-next-btn');
    const wrapper = document.getElementById('tour-flags-slider-wrapper');
    if (!track) return;

    let isPaused = false;

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            track.scrollBy({ left: -260, behavior: 'smooth' });
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            track.scrollBy({ left: 260, behavior: 'smooth' });
        });
    }

    if (wrapper) {
        wrapper.addEventListener('mouseenter', function () { isPaused = true; });
        wrapper.addEventListener('mouseleave', function () { isPaused = false; });
    }

    // Auto-scroll loop
    setInterval(function () {
        if (isPaused || !track) return;
        if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 10) {
            track.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            track.scrollBy({ left: 200, behavior: 'smooth' });
        }
    }, 2600);
});
</script>
<?php endif; ?>

<!-- Awards & World Records Showcase (SS 1 Reference Design) -->
<?php
$awardsHeading = $sections['awards']['heading'] ?? 'Awards & World Records';
$awardsSubheading = $sections['awards']['subheading'] ?? 'Honored by international record books and national councils for exceptional choreography, preservation of Indian dance, and child talent.';
$awardsBadge = !empty($sections['awards']['content']) ? $sections['awards']['content'] : 'PRESTIGIOUS ACCREDITATIONS & HONORS';
$awardsBtnText = $sections['awards']['button_text'] ?? 'View All Records & Honors';
$awardsBtnUrl = $sections['awards']['button_url'] ?? '/awards';
?>
<section id="awards-showcase-section" class="py-16 sm:py-24 bg-slate-950 text-white relative overflow-hidden select-none w-full" aria-label="Awards and World Records Slider">
    <!-- Ambient background glows -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 left-1/4 w-96 h-96 bg-amber-500/10 rounded-full blur-[120px]"></div>
        <div class="absolute -bottom-24 right-1/4 w-96 h-96 bg-pink-500/10 rounded-full blur-[120px]"></div>
    </div>

    <div class="w-full px-3 sm:px-6 lg:px-8 xl:px-12 relative z-10">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 sm:mb-12 gap-6 border-b border-gray-800/80 pb-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-300 text-xs font-bold uppercase tracking-wider mb-2">
                    <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span><?= htmlspecialchars($awardsBadge, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white mt-1">
                    <?= htmlspecialchars($awardsHeading, ENT_QUOTES, 'UTF-8') ?>
                </h2>
                <p class="text-xs sm:text-sm text-gray-400 mt-2 max-w-xl leading-relaxed">
                    <?= htmlspecialchars($awardsSubheading, ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>

            <!-- Navigation Controls & View All Link -->
            <div class="flex items-center gap-4 shrink-0">
                <a
                    href="<?= htmlspecialchars($awardsBtnUrl, ENT_QUOTES, 'UTF-8') ?>"
                    class="hidden sm:inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-pink-400 hover:text-white transition-colors mr-2"
                >
                    <span><?= htmlspecialchars($awardsBtnText, ENT_QUOTES, 'UTF-8') ?></span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>

                <!-- Slider Navigation Arrows -->
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        id="awards-prev-btn"
                        class="p-2.5 sm:p-3 rounded-full bg-gray-900 hover:bg-pink-600 text-white border border-gray-800 hover:border-pink-500 transition-all duration-200 disabled:opacity-30 disabled:cursor-not-allowed hover:scale-105 active:scale-95 shadow-lg cursor-pointer"
                        aria-label="Previous awards slide"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <button
                        type="button"
                        id="awards-next-btn"
                        class="p-2.5 sm:p-3 rounded-full bg-gray-900 hover:bg-pink-600 text-white border border-gray-800 hover:border-pink-500 transition-all duration-200 disabled:opacity-30 disabled:cursor-not-allowed hover:scale-105 active:scale-95 shadow-lg cursor-pointer"
                        aria-label="Next awards slide"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <!-- Pause / Play Button -->
                    <button
                        type="button"
                        id="awards-pause-btn"
                        class="p-2.5 sm:p-3 rounded-full bg-gray-900/80 hover:bg-white/20 text-gray-300 hover:text-white border border-gray-800 transition-colors cursor-pointer"
                        title="Pause / Resume auto-slider"
                        aria-label="Pause / Resume auto-slider"
                    >
                        <svg id="awards-pause-icon" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                        </svg>
                        <svg id="awards-play-icon" class="w-4 h-4 hidden" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- 4-Card Slide Window Container -->
        <div class="relative overflow-hidden w-full py-2" id="awards-slider-window">
            <div
                id="awards-slider-track"
                class="flex transition-transform duration-500 ease-out"
                style="transform: translateX(0%);"
            >
                <?php foreach ($awards as $award): ?>
                <div class="awards-slide-item flex-none px-2.5 sm:px-3" style="width: 25%;">
                    <div class="h-full bg-gray-900/95 border border-gray-800 hover:border-pink-500/60 rounded-2xl sm:rounded-3xl p-5 sm:p-6 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-pink-500/10 group relative overflow-hidden">
                        <!-- Top rainbow accent border on hover -->
                        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-amber-400 via-pink-500 to-rose-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                        <!-- Top Badges Row -->
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <?php if (!empty($award['is_record_book'])): ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/40 text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                                        <span>🏆</span>
                                        <span>World Record</span>
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-500/20 text-pink-300 border border-pink-500/40 text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                                        <span>🏅</span>
                                        <span>National Honor</span>
                                    </span>
                                <?php endif; ?>

                                <span class="text-xs font-bold text-gray-300 bg-white/10 px-2.5 py-0.5 rounded-full border border-white/10 shrink-0">
                                    <?= (int)$award['year'] ?>
                                </span>
                            </div>

                            <!-- Certificate Image Preview -->
                            <div class="relative aspect-[16/10] w-full rounded-xl overflow-hidden bg-black/60 border border-white/10 mb-4 group-hover:border-pink-500/40 transition-colors">
                                <img
                                    src="<?= htmlspecialchars($award['certificate_image_url'] ?: '/assets/awards/01.jpg', ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($award['title'] ?? 'Award Certificate', ENT_QUOTES, 'UTF-8') ?>"
                                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy"
                                    onerror="this.src='/assets/awards/01.jpg';"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-gray-950/80 via-transparent to-transparent pointer-events-none"></div>
                            </div>

                            <!-- Award Title -->
                            <h3 class="text-base sm:text-lg font-bold text-white group-hover:text-pink-300 transition-colors leading-snug line-clamp-2 mb-2">
                                <?= htmlspecialchars($award['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <!-- Issuer / Authority -->
                            <p class="text-xs font-medium text-gray-400 flex items-center gap-1.5 mb-3">
                                <span class="text-pink-400 font-bold shrink-0">🏅</span>
                                <span class="truncate"><?= htmlspecialchars($award['issuer'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                            </p>

                            <!-- Description -->
                            <p class="text-xs text-gray-300/90 leading-relaxed line-clamp-3 font-normal">
                                <?= htmlspecialchars($award['description'] ?: 'Inscribed for historic mass child classical dance recital and world-class choreography synchronization.', ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>

                        <!-- Card Bottom CTA -->
                        <div class="pt-5 mt-5 border-t border-gray-800/80 flex items-center justify-between text-xs">
                            <a
                                href="<?= htmlspecialchars($awardsBtnUrl, ENT_QUOTES, 'UTF-8') ?>"
                                class="inline-flex items-center gap-1.5 font-bold text-pink-400 group-hover:text-white transition-colors"
                            >
                                <span>Explore Archive</span>
                                <span class="transition-transform group-hover:translate-x-1">→</span>
                            </a>

                            <span class="text-[11px] text-gray-400 font-mono">
                                #<?= (int)$award['id'] ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Bottom Pagination Dots & Counter -->
        <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <!-- Indicator dots -->
            <div id="awards-dots-container" class="flex items-center gap-1.5">
                <!-- Injected via JavaScript -->
            </div>

            <div class="text-xs text-gray-400 font-medium">
                Showing <strong id="awards-showing-count">4</strong> of <strong><?= count($awards) ?></strong> records &amp; honors
            </div>

            <a
                href="<?= htmlspecialchars($awardsBtnUrl, ENT_QUOTES, 'UTF-8') ?>"
                class="sm:hidden inline-flex items-center gap-2 text-xs font-semibold text-pink-400 hover:text-white transition-colors"
            >
                <span><?= htmlspecialchars($awardsBtnText, ENT_QUOTES, 'UTF-8') ?></span>
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Vanilla JS for Awards & World Records Carousel Slider -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const track = document.getElementById('awards-slider-track');
    const prevBtn = document.getElementById('awards-prev-btn');
    const nextBtn = document.getElementById('awards-next-btn');
    const pauseBtn = document.getElementById('awards-pause-btn');
    const pauseIcon = document.getElementById('awards-pause-icon');
    const playIcon = document.getElementById('awards-play-icon');
    const dotsContainer = document.getElementById('awards-dots-container');
    const showingCount = document.getElementById('awards-showing-count');
    const section = document.getElementById('awards-showcase-section');
    const slides = document.querySelectorAll('.awards-slide-item');
    const totalSlides = slides.length;

    if (!track || totalSlides === 0) return;

    let currentIndex = 0;
    let itemsPerView = 4;
    let isPaused = false;
    let autoSlideTimer = null;

    function calculateItemsPerView() {
        const width = window.innerWidth;
        if (width >= 1024) {
            itemsPerView = 4;
        } else if (width >= 640) {
            itemsPerView = 2;
        } else {
            itemsPerView = 1;
        }

        // Update width style of each slide
        slides.forEach(slide => {
            slide.style.width = (100 / itemsPerView) + '%';
        });

        const maxIndex = Math.max(0, totalSlides - itemsPerView);
        if (currentIndex > maxIndex) {
            currentIndex = maxIndex;
        }

        renderDots();
        updateSlider();
    }

    function getMaxIndex() {
        return Math.max(0, totalSlides - itemsPerView);
    }

    function renderDots() {
        if (!dotsContainer) return;
        dotsContainer.innerHTML = '';
        const maxIndex = getMaxIndex();

        for (let i = 0; i <= maxIndex; i++) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = (i === currentIndex)
                ? 'h-2 w-8 rounded-full bg-pink-500 shadow-md shadow-pink-500/50 transition-all duration-300 cursor-pointer'
                : 'h-2 w-2 rounded-full bg-gray-700 hover:bg-gray-500 transition-all duration-300 cursor-pointer';
            dot.setAttribute('aria-label', 'Go to slide page ' + (i + 1));
            dot.addEventListener('click', function () {
                currentIndex = i;
                updateSlider();
            });
            dotsContainer.appendChild(dot);
        }
    }

    function updateSlider() {
        const maxIndex = getMaxIndex();
        if (currentIndex < 0) currentIndex = 0;
        if (currentIndex > maxIndex) currentIndex = maxIndex;

        const shiftPercentage = currentIndex * (100 / itemsPerView);
        track.style.transform = 'translateX(-' + shiftPercentage + '%)';

        // Update dots
        if (dotsContainer) {
            const dots = dotsContainer.querySelectorAll('button');
            dots.forEach((dot, idx) => {
                if (idx === currentIndex) {
                    dot.className = 'h-2 w-8 rounded-full bg-pink-500 shadow-md shadow-pink-500/50 transition-all duration-300 cursor-pointer';
                } else {
                    dot.className = 'h-2 w-2 rounded-full bg-gray-700 hover:bg-gray-500 transition-all duration-300 cursor-pointer';
                }
            });
        }

        // Update showing count
        if (showingCount) {
            showingCount.textContent = Math.min(itemsPerView, totalSlides);
        }

        // Update disabled state on buttons if needed
        if (prevBtn) prevBtn.disabled = (totalSlides <= itemsPerView);
        if (nextBtn) nextBtn.disabled = (totalSlides <= itemsPerView);
    }

    function nextSlide() {
        const maxIndex = getMaxIndex();
        if (maxIndex <= 0) return;
        currentIndex = (currentIndex >= maxIndex) ? 0 : currentIndex + 1;
        updateSlider();
    }

    function prevSlide() {
        const maxIndex = getMaxIndex();
        if (maxIndex <= 0) return;
        currentIndex = (currentIndex <= 0) ? maxIndex : currentIndex - 1;
        updateSlider();
    }

    function startAutoSlide() {
        stopAutoSlide();
        autoSlideTimer = setInterval(function () {
            if (!isPaused) {
                nextSlide();
            }
        }, 4200);
    }

    function stopAutoSlide() {
        if (autoSlideTimer) {
            clearInterval(autoSlideTimer);
            autoSlideTimer = null;
        }
    }

    // Event listeners
    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            prevSlide();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            nextSlide();
        });
    }

    if (pauseBtn) {
        pauseBtn.addEventListener('click', function () {
            isPaused = !isPaused;
            if (isPaused) {
                pauseIcon.classList.add('hidden');
                playIcon.classList.remove('hidden');
                pauseBtn.title = 'Resume auto-slider';
            } else {
                pauseIcon.classList.remove('hidden');
                playIcon.classList.add('hidden');
                pauseBtn.title = 'Pause auto-slider';
            }
        });
    }

    if (section) {
        section.addEventListener('mouseenter', function () {
            isPaused = true;
        });
        section.addEventListener('mouseleave', function () {
            if (!pauseBtn || pauseIcon.classList.contains('hidden') === false) {
                isPaused = false;
            }
        });
    }

    // Initialize
    calculateItemsPerView();
    window.addEventListener('resize', calculateItemsPerView);
    startAutoSlide();
});
</script>

<!-- Instagram Reels Slider & In-Website Player (Directly Above Parent Reviews) -->
<?php
$igProfileUrl = $settings['instagram_url'] ?? 'https://www.instagram.com/dynamice_academy/';
$igReelsFeedUrl = rtrim($igProfileUrl, '/') . '/reels/';
$reelsForSlider = array_values($instagramReels ?? []);
?>
<section id="instagram-reels-section" class="py-16 sm:py-24 bg-gradient-to-b from-[#fff5f9] via-white to-[#fafbfc] relative overflow-hidden w-full select-none">
    <div class="absolute -top-20 left-10 w-96 h-96 bg-pink-500/15 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute -bottom-20 right-10 w-96 h-96 bg-purple-500/15 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="w-full px-3 sm:px-6 lg:px-8 xl:px-12 relative z-10">
        <!-- Section Header + Slider Controls -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 border-b border-pink-100 pb-6">
            <div class="space-y-3 max-w-2xl">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-widest bg-pink-50 text-pink-700 border border-pink-200 shadow-2xs">
                    <svg class="w-3.5 h-3.5 text-pink-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z"/></svg>
                    <span>@dynamice_academy • Instagram Reels</span>
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Reels &amp; Stage Highlights
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    Hover over any reel to pause &amp; preview, or click Play to watch full screen inside the website.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a
                    href="<?= htmlspecialchars($igReelsFeedUrl, ENT_QUOTES, 'UTF-8') ?>"
                    target="_blank"
                    rel="noreferrer"
                    class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-bold text-pink-700 bg-pink-50 hover:bg-pink-100 border border-pink-200 transition-all"
                >
                    <span>@dynamice_academy ↗</span>
                </a>

                <?php if (!empty($reelsForSlider)): ?>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        id="reels-prev-btn"
                        class="p-2.5 sm:p-3 rounded-full bg-white hover:bg-pink-600 text-slate-800 hover:text-white border border-slate-200 hover:border-pink-600 transition-all shadow-md cursor-pointer"
                        aria-label="Previous reel slide"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button
                        type="button"
                        id="reels-next-btn"
                        class="p-2.5 sm:p-3 rounded-full bg-white hover:bg-pink-600 text-slate-800 hover:text-white border border-slate-200 hover:border-pink-600 transition-all shadow-md cursor-pointer"
                        aria-label="Next reel slide"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button
                        type="button"
                        id="reels-pause-btn"
                        class="p-2.5 sm:p-3 rounded-full bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 transition-colors cursor-pointer shadow-xs"
                        title="Pause / Resume reel slider"
                        aria-label="Pause / Resume reel slider"
                    >
                        <svg id="reels-pause-icon" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                        <svg id="reels-play-icon" class="w-4 h-4 hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($reelsForSlider)): ?>
            <div class="bg-white/95 rounded-3xl border border-pink-100 p-12 text-center max-w-2xl mx-auto shadow-sm space-y-3">
                <p class="text-base font-extrabold text-slate-900">No Reels Added Yet</p>
                <p class="text-xs sm:text-sm text-slate-600">
                    Add MP4 Reels, YouTube Shorts, or Instagram Reels manually from the Admin Panel (Manage Videos &rarr; Instagram Reels) and they will appear here automatically.
                </p>
                <div class="pt-1">
                    <a href="<?= htmlspecialchars($igReelsFeedUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-xs font-bold text-white bg-gradient-to-r from-pink-600 to-purple-600 shadow-sm hover:opacity-95">
                        <span>Visit @dynamice_academy on Instagram ↗</span>
                    </a>
                </div>
            </div>
        <?php else: ?>
        <!-- Horizontal Slider Window -->
        <div class="relative overflow-hidden w-full py-2" id="reels-slider-window">
            <div id="reels-slider-track" class="flex transition-transform duration-500 ease-out" style="transform: translateX(0%);">
                <?php foreach ($reelsForSlider as $idx => $reel):
                    $mType = $reel['media_type'] ?? (!empty($reel['shortcode']) ? 'INSTAGRAM' : 'FALLBACK');
                    $sCode = $reel['shortcode'] ?? '';
                    $vUrl = $reel['video_url'] ?? '';
                    $hasMedia = ($mType === 'VIDEO_FILE' && $vUrl !== '') || ($sCode !== '');
                    $rTitle = $reel['title'] ?? 'Instagram Reel';
                    $rCaption = $reel['caption'] ?? '';
                ?>
                    <div
                        class="reels-slide-item flex-none px-2"
                        style="width: 20%;"
                        data-reel-type="<?= htmlspecialchars($mType, ENT_QUOTES, 'UTF-8') ?>"
                        data-reel-shortcode="<?= htmlspecialchars($sCode, ENT_QUOTES, 'UTF-8') ?>"
                        data-reel-title="<?= htmlspecialchars($rTitle, ENT_QUOTES, 'UTF-8') ?>"
                        onmouseenter="handleReelCardEnter(this)"
                        onmouseleave="handleReelCardLeave(this)"
                    >
                        <?php if ($hasMedia): ?>
                            <div class="reel-card-shell h-full rounded-3xl overflow-hidden bg-slate-950 border border-pink-200/70 shadow-xl shadow-pink-500/10 hover:shadow-2xl hover:ring-2 hover:ring-pink-500 transition-all duration-300 flex flex-col justify-between">
                                <div class="h-1 w-full bg-gradient-to-r from-amber-400 via-pink-500 to-purple-600"></div>
                                <?php if ($mType === 'VIDEO_FILE'): ?>
                                    <div class="aspect-[9/16] w-full bg-slate-950 relative overflow-hidden group">
                                        <video
                                            src="<?= htmlspecialchars($vUrl, ENT_QUOTES, 'UTF-8') ?>"
                                            muted
                                            playsinline
                                            loop
                                            preload="metadata"
                                            class="reel-card-video w-full h-full object-cover"
                                        ></video>
                                        <button
                                            type="button"
                                            onclick="toggleReelCardMute(event, this)"
                                            class="absolute top-3 right-3 z-20 px-2 py-1 rounded-full bg-black/65 hover:bg-pink-600 text-white text-[10px] font-bold backdrop-blur-sm border border-white/20 cursor-pointer"
                                            title="Toggle Sound"
                                        >🔇 Sound</button>
                                        <span class="reel-playing-badge hidden absolute top-3 left-3 z-20 px-2 py-0.5 rounded-full bg-pink-600 text-white text-[10px] font-bold tracking-wide shadow">
                                            ▶ PLAYING
                                        </span>
                                    </div>
                                <?php elseif ($mType === 'YOUTUBE_SHORT'): ?>
                                    <div class="aspect-[9/16] w-full bg-slate-950 relative overflow-hidden group cursor-pointer" onclick="openInstagramReelModal(<?= $idx ?>)">
                                        <img
                                            src="https://img.youtube.com/vi/<?= htmlspecialchars($sCode, ENT_QUOTES, 'UTF-8') ?>/hqdefault.jpg"
                                            alt="<?= htmlspecialchars($rTitle, ENT_QUOTES, 'UTF-8') ?>"
                                            loading="lazy"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        >
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-black/25 pointer-events-none"></div>
                                        <div class="reel-yt-hover-slot absolute inset-0 z-10 pointer-events-auto"></div>
                                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                            <div class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-md border border-white/60 text-white flex items-center justify-center shadow-xl">
                                                <svg class="w-5 h-5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="reel-ig-scale-wrapper aspect-[9/16] w-full bg-white relative overflow-hidden">
                                        <div class="reel-ig-scale-box" style="width: 340px; height: 604px; transform-origin: top left;">
                                            <iframe
                                                src="https://www.instagram.com/reel/<?= htmlspecialchars($sCode, ENT_QUOTES, 'UTF-8') ?>/embed/"
                                                title="<?= htmlspecialchars($rTitle, ENT_QUOTES, 'UTF-8') ?>"
                                                class="w-full h-full border-0 bg-white"
                                                loading="lazy"
                                                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                                                allowfullscreen
                                            ></iframe>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="p-3 bg-white border-t border-slate-100 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="font-bold text-xs sm:text-sm text-slate-900 truncate"><?= htmlspecialchars($rTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                                        <?php if ($rCaption !== ''): ?>
                                            <p class="text-[11px] text-slate-500 truncate mt-0.5"><?= htmlspecialchars($rCaption, ENT_QUOTES, 'UTF-8') ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <button
                                        type="button"
                                        onclick="openInstagramReelModal(<?= $idx ?>)"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-gradient-to-r from-pink-600 to-amber-500 text-white text-[10px] font-bold shadow-sm hover:opacity-95 transition-opacity shrink-0 cursor-pointer"
                                        title="Play in full player inside website"
                                    >
                                        <span>▶ Play</span>
                                    </button>
                                </div>
                            </div>
                        <?php else: ?>
                            <button
                                type="button"
                                onclick="openInstagramReelModal(<?= $idx ?>)"
                                class="w-full group relative aspect-[9/16] rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl hover:shadow-pink-500/25 hover:-translate-y-1 transition-all duration-300 border-2 border-white bg-slate-900 block text-left cursor-pointer"
                            >
                                <img
                                    src="<?= htmlspecialchars($reel['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($rTitle, ENT_QUOTES, 'UTF-8') ?>"
                                    loading="lazy"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-108"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-slate-950/35"></div>
                                <div class="absolute top-4 inset-x-4 flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-950/70 backdrop-blur-md text-white text-[10px] font-bold border border-white/20">
                                        <span>@dynamice_academy</span>
                                    </span>
                                    <span class="px-2 py-1 rounded-lg bg-slate-950/75 text-white text-[10px] font-bold border border-white/20">
                                        PHOTO
                                    </span>
                                </div>
                                <div class="absolute bottom-0 inset-x-0 p-5 text-white space-y-1.5">
                                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-amber-300">
                                        📷 Stage Highlight • Add Reel in Admin
                                    </div>
                                    <h3 class="font-extrabold text-base leading-snug"><?= htmlspecialchars($rTitle, ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p class="text-xs text-gray-300 line-clamp-2"><?= htmlspecialchars($rCaption, ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Bottom Dots -->
        <div class="mt-8 flex items-center justify-center">
            <div id="reels-dots-container" class="flex items-center gap-1.5"></div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- In-Website Instagram Reel Theater Modal -->
<div id="igReelModal" class="hidden fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4" onclick="closeInstagramReelModal()">
    <div onclick="event.stopPropagation()" class="relative w-full max-w-md bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-800 flex flex-col">
        <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-800 text-white">
            <div class="min-w-0 pr-3">
                <h3 id="igReelModalTitle" class="font-bold text-sm truncate"></h3>
                <p id="igReelModalCaption" class="text-[11px] text-slate-400 truncate"></p>
            </div>
            <button type="button" onclick="closeInstagramReelModal()" class="p-2 rounded-full bg-white/10 hover:bg-pink-600 text-white transition-colors shrink-0 cursor-pointer">✕</button>
        </div>

        <div id="igReelModalBody" class="w-full min-h-[420px] max-h-[78vh] bg-black relative flex items-start justify-center overflow-auto"></div>

        <div class="px-5 py-3 border-t border-slate-800 flex items-center justify-between text-xs text-slate-300">
            <button type="button" onclick="prevModalReel()" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white font-semibold cursor-pointer">← Prev</button>
            <span id="igReelModalCounter" class="text-[11px] text-slate-400 font-mono"></span>
            <button type="button" onclick="nextModalReel()" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white font-semibold cursor-pointer">Next →</button>
        </div>
    </div>
</div>

<script>
const REELS_SLIDER_DATA = <?= json_encode(array_values($reelsForSlider), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
let currentModalReelIdx = 0;
let reelsSliderPausedByModal = false;

function openInstagramReelModal(idx) {
    if (!REELS_SLIDER_DATA || REELS_SLIDER_DATA.length === 0) return;
    currentModalReelIdx = Math.max(0, Math.min(idx, REELS_SLIDER_DATA.length - 1));
    reelsSliderPausedByModal = true;
    renderModalReel();
    document.getElementById('igReelModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function renderModalReel() {
    const item = REELS_SLIDER_DATA[currentModalReelIdx];
    if (!item) return;
    document.getElementById('igReelModalTitle').textContent = item.title || 'Instagram Reel';
    document.getElementById('igReelModalCaption').textContent = item.caption || '@dynamice_academy';
    document.getElementById('igReelModalCounter').textContent = (currentModalReelIdx + 1) + ' / ' + REELS_SLIDER_DATA.length;

    const body = document.getElementById('igReelModalBody');
    const mType = item.media_type || (item.shortcode ? 'INSTAGRAM' : 'FALLBACK');

    if (mType === 'VIDEO_FILE' && item.video_url) {
        body.innerHTML = '<video src="' + item.video_url.replace(/"/g, '&quot;') + '" controls autoplay playsinline class="w-full max-h-[78vh] object-contain bg-black"></video>';
    } else if (mType === 'YOUTUBE_SHORT' && item.shortcode) {
        body.innerHTML = '<iframe src="https://www.youtube.com/embed/' + encodeURIComponent(item.shortcode) + '?autoplay=1&rel=0&modestbranding=1" title="' + (item.title || 'Reel').replace(/"/g, '&quot;') + '" class="w-full aspect-[9/16] max-h-[78vh] border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
    } else if (item.shortcode) {
        if (window.instgrm && window.instgrm.Embeds) {
            const igPermalink = 'https://www.instagram.com/reel/' + encodeURIComponent(item.shortcode) + '/';
            body.innerHTML = '<div class="w-full bg-white p-2 flex justify-center"><blockquote class="instagram-media" data-instgrm-captioned data-instgrm-permalink="' + igPermalink + '" data-instgrm-version="14" style="margin:0 auto; width:100%; min-width:326px; max-width:540px;"><a href="' + igPermalink + '" target="_blank" rel="noreferrer">Open Reel on Instagram</a></blockquote></div>';
            window.instgrm.Embeds.process();
        } else {
            body.innerHTML = '<iframe src="https://www.instagram.com/reel/' + encodeURIComponent(item.shortcode) + '/embed/captioned/" title="' + (item.title || 'Instagram Reel').replace(/"/g, '&quot;') + '" class="w-full min-h-[560px] h-[75vh] border-0 bg-white" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowfullscreen></iframe>';
        }
    } else {
        const imgSrc = item.image || '/assets/gallery/1.jpg';
        body.innerHTML = '<div class="relative w-full aspect-[9/16] flex flex-col items-center justify-center bg-slate-950">' +
            '<img src="' + imgSrc + '" alt="" class="w-full h-full object-cover opacity-80">' +
            '<div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-slate-950/40 flex flex-col items-center justify-end p-6 text-center text-white gap-2">' +
            '<span class="px-3 py-1 rounded-full bg-amber-500/90 text-[10px] font-bold uppercase tracking-wider">Sample Highlight Photo</span>' +
            '<p class="text-xs text-slate-200 leading-relaxed">No Reel videos have been added yet. Go to <strong>Admin &rarr; Manage Videos &rarr; Instagram Reels</strong> to upload an MP4 video or paste a YouTube Short / Instagram Reel link.</p>' +
            '<a href="/admin/videos?tab=instagram" class="mt-1 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-pink-600 hover:bg-pink-700 text-white text-xs font-bold shadow-lg">Open Admin Manage Videos &rarr;</a>' +
            '</div></div>';
    }
}

function closeInstagramReelModal() {
    document.getElementById('igReelModal').classList.add('hidden');
    document.getElementById('igReelModalBody').innerHTML = '';
    document.body.style.overflow = '';
    reelsSliderPausedByModal = false;
}

function prevModalReel() {
    currentModalReelIdx = (currentModalReelIdx > 0) ? currentModalReelIdx - 1 : REELS_SLIDER_DATA.length - 1;
    renderModalReel();
}

function nextModalReel() {
    currentModalReelIdx = (currentModalReelIdx < REELS_SLIDER_DATA.length - 1) ? currentModalReelIdx + 1 : 0;
    renderModalReel();
}

function handleReelCardEnter(cardEl) {
    window.__reelCardHovered = true;
    const mType = cardEl.getAttribute('data-reel-type') || '';
    if (mType === 'VIDEO_FILE') {
        const video = cardEl.querySelector('.reel-card-video');
        const badge = cardEl.querySelector('.reel-playing-badge');
        if (video) {
            const playPromise = video.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(function () {});
            }
        }
        if (badge) badge.classList.remove('hidden');
    } else if (mType === 'YOUTUBE_SHORT') {
        const slot = cardEl.querySelector('.reel-yt-hover-slot');
        const sCode = cardEl.getAttribute('data-reel-shortcode') || '';
        const title = cardEl.getAttribute('data-reel-title') || 'Dance Reel';
        if (slot && sCode && !slot.querySelector('iframe')) {
            slot.innerHTML = '<iframe src="https://www.youtube.com/embed/' + encodeURIComponent(sCode) +
                '?autoplay=1&mute=1&playsinline=1&loop=1&playlist=' + encodeURIComponent(sCode) +
                '&controls=1&rel=0&modestbranding=1" title="' + title.replace(/"/g, '&quot;') +
                '" class="w-full h-full border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
        }
    }
}

function handleReelCardLeave(cardEl) {
    window.__reelCardHovered = false;
    const mType = cardEl.getAttribute('data-reel-type') || '';
    if (mType === 'VIDEO_FILE') {
        const video = cardEl.querySelector('.reel-card-video');
        const badge = cardEl.querySelector('.reel-playing-badge');
        if (video) {
            video.pause();
        }
        if (badge) badge.classList.add('hidden');
    } else if (mType === 'YOUTUBE_SHORT') {
        const slot = cardEl.querySelector('.reel-yt-hover-slot');
        if (slot) slot.innerHTML = '';
    }
}

function toggleReelCardMute(ev, btn) {
    ev.stopPropagation();
    const wrap = btn.closest('.aspect-\\[9\\/16\\]');
    const video = wrap ? wrap.querySelector('.reel-card-video') : null;
    if (!video) return;
    video.muted = !video.muted;
    if (!video.muted) {
        video.play().catch(function () {});
        btn.textContent = '🔊 Sound On';
    } else {
        btn.textContent = '🔇 Sound';
    }
}

function scaleReelEmbeds() {
    document.querySelectorAll('.reel-ig-scale-wrapper').forEach(function (wrapper) {
        const box = wrapper.querySelector('.reel-ig-scale-box');
        if (!box) return;
        const w = wrapper.clientWidth || 250;
        const scale = Math.min(1.5, Math.max(0.45, w / 340));
        box.style.transform = 'scale(' + scale.toFixed(4) + ')';
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const track = document.getElementById('reels-slider-track');
    const prevBtn = document.getElementById('reels-prev-btn');
    const nextBtn = document.getElementById('reels-next-btn');
    const pauseBtn = document.getElementById('reels-pause-btn');
    const pauseIcon = document.getElementById('reels-pause-icon');
    const playIcon = document.getElementById('reels-play-icon');
    const dotsContainer = document.getElementById('reels-dots-container');
    const section = document.getElementById('instagram-reels-section');
    const slides = document.querySelectorAll('.reels-slide-item');
    const totalSlides = slides.length;

    if (!track || totalSlides === 0) return;

    let currentIndex = 0;
    let itemsPerView = 5;
    let isHovered = false;
    let isManuallyPaused = false;
    let autoTimer = null;

    function calcLayout() {
        const w = window.innerWidth;
        itemsPerView = (w >= 1024) ? 5 : (w >= 768 ? 3 : (w >= 640 ? 2 : 1));
        slides.forEach(s => { s.style.width = (100 / itemsPerView) + '%'; });
        const maxIdx = Math.max(0, totalSlides - itemsPerView);
        if (currentIndex > maxIdx) currentIndex = maxIdx;
        renderDots();
        updatePos();
        requestAnimationFrame(scaleReelEmbeds);
    }

    function getMaxIndex() {
        return Math.max(0, totalSlides - itemsPerView);
    }

    function renderDots() {
        if (!dotsContainer) return;
        dotsContainer.innerHTML = '';
        const maxIdx = getMaxIndex();
        for (let i = 0; i <= maxIdx; i++) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = (i === currentIndex)
                ? 'h-2 w-8 rounded-full bg-pink-600 shadow-sm transition-all duration-300 cursor-pointer'
                : 'h-2 w-2 rounded-full bg-pink-200 hover:bg-pink-400 transition-all duration-300 cursor-pointer';
            dot.setAttribute('aria-label', 'Go to reel slide ' + (i + 1));
            dot.addEventListener('click', function () {
                currentIndex = i;
                updatePos();
            });
            dotsContainer.appendChild(dot);
        }
    }

    function updatePos() {
        const maxIdx = getMaxIndex();
        if (currentIndex < 0) currentIndex = 0;
        if (currentIndex > maxIdx) currentIndex = maxIdx;
        const shift = currentIndex * (100 / itemsPerView);
        track.style.transform = 'translateX(-' + shift + '%)';

        if (dotsContainer) {
            const dots = dotsContainer.querySelectorAll('button');
            dots.forEach((d, idx) => {
                d.className = (idx === currentIndex)
                    ? 'h-2 w-8 rounded-full bg-pink-600 shadow-sm transition-all duration-300 cursor-pointer'
                    : 'h-2 w-2 rounded-full bg-pink-200 hover:bg-pink-400 transition-all duration-300 cursor-pointer';
            });
        }
        if (prevBtn) prevBtn.disabled = (totalSlides <= itemsPerView);
        if (nextBtn) nextBtn.disabled = (totalSlides <= itemsPerView);
    }

    function nextSlide() {
        const maxIdx = getMaxIndex();
        if (maxIdx <= 0) return;
        currentIndex = (currentIndex >= maxIdx) ? 0 : currentIndex + 1;
        updatePos();
    }

    function prevSlide() {
        const maxIdx = getMaxIndex();
        if (maxIdx <= 0) return;
        currentIndex = (currentIndex <= 0) ? maxIdx : currentIndex - 1;
        updatePos();
    }

    if (prevBtn) prevBtn.addEventListener('click', prevSlide);
    if (nextBtn) nextBtn.addEventListener('click', nextSlide);

    if (pauseBtn) {
        pauseBtn.addEventListener('click', function () {
            isManuallyPaused = !isManuallyPaused;
            pauseIcon.classList.toggle('hidden', isManuallyPaused);
            playIcon.classList.toggle('hidden', !isManuallyPaused);
        });
    }

    if (section) {
        section.addEventListener('mouseenter', function () { isHovered = true; });
        section.addEventListener('mouseleave', function () { isHovered = false; });
        // Pause auto-slide if user interacts with an embedded Instagram iframe
        window.addEventListener('blur', function () {
            if (document.activeElement && section.contains(document.activeElement)) {
                isManuallyPaused = true;
                if (pauseIcon && playIcon) {
                    pauseIcon.classList.add('hidden');
                    playIcon.classList.remove('hidden');
                }
            }
        });
    }

    calcLayout();
    window.addEventListener('resize', calcLayout);
    autoTimer = setInterval(function () {
        if (!isHovered && !window.__reelCardHovered && !isManuallyPaused && !reelsSliderPausedByModal) {
            nextSlide();
        }
    }, 4000);

    if (window.instgrm && window.instgrm.Embeds) {
        window.instgrm.Embeds.process();
    }
});
</script>
<script async src="https://www.instagram.com/embed.js" onload="if(window.instgrm&&window.instgrm.Embeds){window.instgrm.Embeds.process();}"></script>

<!-- Testimonial Videos (YouTube — Managed in Admin -> Manage Videos -> Testimonial Video) -->
<?php if (!empty($testimonialVideos)): ?>
<section id="testimonial-videos-section" class="py-16 sm:py-20 bg-white relative overflow-hidden w-full border-t border-slate-100">
    <div class="w-full px-3 sm:px-6 lg:px-8 xl:px-12 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 space-y-2">
            <div class="inline-flex items-center gap-1.5 px-4 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-[10px] sm:text-[11px] font-bold text-amber-700 uppercase tracking-widest shadow-xs">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                <span>TESTIMONIAL VIDEOS</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-slate-900 tracking-tight leading-snug">
                Video Testimonials
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 max-w-xl mx-auto leading-relaxed">
                Watch real stories, parent feedback, and student reflections directly from our academy community.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php foreach ($testimonialVideos as $tVid):
                $ytId = (string)($tVid['youtube_video_id'] ?? '');
                $isIg = strncmp($ytId, 'ig:', 3) === 0;
                $igCode = $isIg ? substr($ytId, 3) : '';
                $rawUrl = (string)($tVid['youtube_url'] ?? '');
                $thumbUrl = !empty($tVid['thumbnail_url'])
                    ? $tVid['thumbnail_url']
                    : ($isIg ? '/assets/gallery/1.jpg' : "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg");
                $vTitle = $tVid['title'] ?? 'Testimonial Video';
                $vDesc = $tVid['description'] ?? '';
                $slotId = 'home-tvid-slot-' . (int)($tVid['id'] ?? 0);
            ?>
                <article class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-[0_8px_30px_rgba(15,23,42,0.06)] hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group relative">
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-amber-500 via-pink-500 to-purple-600 z-20"></div>
                    <div>
                        <div id="<?= htmlspecialchars($slotId, ENT_QUOTES, 'UTF-8') ?>" class="aspect-video bg-slate-950 relative overflow-hidden border-b border-slate-100">
                            <button
                                type="button"
                                onclick="<?= $isIg ? "playHomeTestimonialMedia('{$slotId}', 'ig:" . htmlspecialchars($igCode, ENT_QUOTES, 'UTF-8') . "', '" . htmlspecialchars(addslashes($vTitle), ENT_QUOTES, 'UTF-8') . "')" : "playHomeTestimonialMedia('{$slotId}', '" . htmlspecialchars($ytId, ENT_QUOTES, 'UTF-8') . "', '" . htmlspecialchars(addslashes($vTitle), ENT_QUOTES, 'UTF-8') . "')" ?>"
                                aria-label="Play <?= htmlspecialchars($vTitle, ENT_QUOTES, 'UTF-8') ?>"
                                class="w-full h-full relative block text-left cursor-pointer group/thumb focus:outline-none"
                            >
                                <img
                                    src="<?= htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($vTitle, ENT_QUOTES, 'UTF-8') ?>"
                                    loading="lazy"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover/thumb:scale-105"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/20 to-transparent group-hover/thumb:bg-slate-950/45 transition-colors flex items-center justify-center">
                                    <div class="w-16 h-16 rounded-full bg-red-600/95 text-white flex items-center justify-center shadow-2xl group-hover/thumb:scale-110 transition-transform border-2 border-white/85">
                                        <svg class="w-7 h-7 fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    </div>
                                </div>
                                <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-slate-950/80 text-white text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5 border border-white/20">
                                    <span class="text-red-400">▶</span>
                                    <span>Click to Play</span>
                                </span>
                            </button>
                        </div>

                        <div class="p-6 space-y-2.5">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-bold">
                                    <span>Testimonial Video</span>
                                </span>
                                <button
                                    type="button"
                                    onclick="openHomeTestimonialModal('<?= htmlspecialchars($ytId, ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars(addslashes($vTitle), ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars(addslashes($vDesc), ENT_QUOTES, 'UTF-8') ?>')"
                                    class="text-[11px] font-bold text-slate-500 hover:text-slate-900 cursor-pointer"
                                >
                                    ⛶ Expand
                                </button>
                            </div>

                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 group-hover:text-pink-600 transition-colors leading-snug line-clamp-2">
                                <?= htmlspecialchars($vTitle, ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <?php if (!empty($vDesc)): ?>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">
                                    <?= htmlspecialchars($vDesc, ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($rawUrl !== ''): ?>
                        <div class="px-6 pb-5 pt-2 border-t border-slate-50 text-xs">
                            <a href="<?= htmlspecialchars($rawUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-bold text-slate-500 hover:text-pink-600 transition-colors">
                                <span><?= $isIg ? 'Watch on Instagram' : 'Watch on YouTube' ?></span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonial Video Theater Modal -->
<div id="homeTestimonialVideoModal" class="hidden fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4 sm:p-8" onclick="closeHomeTestimonialModal()" role="dialog" aria-modal="true" aria-label="Testimonial Video Player">
    <div onclick="event.stopPropagation()" class="w-full max-w-5xl bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-800">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800 text-white">
            <div class="pr-4">
                <h3 id="homeTestimonialModalTitle" class="font-bold text-base sm:text-lg line-clamp-1"></h3>
                <p id="homeTestimonialModalDesc" class="text-xs text-slate-400 line-clamp-1 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeHomeTestimonialModal()" aria-label="Close testimonial video" class="p-2 rounded-full bg-white/10 hover:bg-pink-600 text-white transition-colors cursor-pointer">✕</button>
        </div>
        <div class="aspect-video w-full bg-black">
            <iframe id="homeTestimonialModalIframe" src="" class="w-full h-full border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        </div>
    </div>
</div>

<script>
function playHomeTestimonialMedia(slotId, mediaId, title) {
    var slot = document.getElementById(slotId);
    if (!slot || !mediaId) return;
    var iframe = document.createElement('iframe');
    if (String(mediaId).indexOf('ig:') === 0) {
        iframe.src = 'https://www.instagram.com/reel/' + encodeURIComponent(String(mediaId).slice(3)) + '/embed/captioned/';
        iframe.className = 'w-full h-full border-0 bg-white';
    } else {
        iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(mediaId) + '?autoplay=1&rel=0&modestbranding=1';
        iframe.className = 'w-full h-full border-0';
    }
    iframe.title = title || 'Testimonial Video';
    iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
    iframe.setAttribute('allowfullscreen', '');
    slot.innerHTML = '';
    slot.appendChild(iframe);
}

function openHomeTestimonialModal(mediaId, title, desc) {
    var modal = document.getElementById('homeTestimonialVideoModal');
    var iframe = document.getElementById('homeTestimonialModalIframe');
    var tEl = document.getElementById('homeTestimonialModalTitle');
    var dEl = document.getElementById('homeTestimonialModalDesc');
    if (modal && iframe) {
        if (String(mediaId).indexOf('ig:') === 0) {
            iframe.src = 'https://www.instagram.com/reel/' + encodeURIComponent(String(mediaId).slice(3)) + '/embed/captioned/';
        } else {
            iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(mediaId) + '?autoplay=1&rel=0&modestbranding=1';
        }
        if (tEl) tEl.textContent = title || '';
        if (dEl) dEl.textContent = desc || '';
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function closeHomeTestimonialModal() {
    var modal = document.getElementById('homeTestimonialVideoModal');
    var iframe = document.getElementById('homeTestimonialModalIframe');
    if (iframe) iframe.src = '';
    if (modal) modal.classList.add('hidden');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeHomeTestimonialModal();
});
</script>
<?php endif; ?>

<!-- Words From Our Families / Parent Reflections (SS 1 Reference Design) -->
<?php if (!empty($testimonials)):
$testHeading = $sections['testimonials']['heading'] ?? 'Words From Our Families';
$testSubheading = $sections['testimonials']['subheading'] ?? '';
$testBadge = !empty($sections['testimonials']['content']) ? $sections['testimonials']['content'] : 'PARENT REFLECTIONS';
?>
<section id="parent-reflections-section" class="py-16 sm:py-24 bg-[#fafbfc] relative overflow-hidden select-none w-full">
    <!-- Ambient Dreamy Glows matching SS 1 -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 right-1/12 w-[480px] h-[480px] bg-amber-200/30 rounded-full blur-[140px]"></div>
        <div class="absolute -bottom-24 left-1/12 w-[480px] h-[480px] bg-purple-200/30 rounded-full blur-[140px]"></div>
    </div>

    <!-- Padding exactly matching Services, Disciplines & Stage Moments section -->
    <div class="w-full px-3 sm:px-6 lg:px-8 xl:px-12 relative z-10">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14 space-y-2">
            <div class="inline-flex items-center gap-1.5 px-4 py-1 rounded-full bg-white border border-slate-200/90 text-[10px] sm:text-[11px] font-bold text-slate-600 uppercase tracking-widest shadow-xs">
                <span><?= htmlspecialchars($testBadge, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-slate-900 tracking-tight leading-snug">
                <?= htmlspecialchars($testHeading, ENT_QUOTES, 'UTF-8') ?>
            </h2>
            <?php if (!empty($testSubheading)): ?>
            <p class="text-xs sm:text-sm text-slate-500 max-w-xl mx-auto leading-relaxed">
                <?= htmlspecialchars($testSubheading, ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php endif; ?>
        </div>

        <!-- 3-Column Testimonial Cards Grid (3x2 6 Cards matching SS 1) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 lg:gap-7">
            <?php foreach ($testimonials as $t): ?>
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-100 shadow-[0_4px_24px_-4px_rgba(0,0,0,0.06)] hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between relative group">
                    <div>
                        <!-- Pink Quote Mark Icon in Top-Left -->
                        <div class="mb-3">
                            <svg class="w-7 h-7 text-pink-400 opacity-90" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                            </svg>
                        </div>

                        <!-- Review Text -->
                        <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed font-normal mb-6">
                            "<?= htmlspecialchars($t['review_text'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        </p>
                    </div>

                    <!-- Bottom Row: Person Details on Left, 5 Stars on Right -->
                    <div class="pt-4 border-t border-slate-100 flex items-end justify-between gap-3 mt-auto">
                        <div>
                            <h4 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug">
                                <?= htmlspecialchars($t['person_name'] ?? 'Parent', ENT_QUOTES, 'UTF-8') ?>
                            </h4>
                            <span class="text-[11px] text-slate-400 font-medium block mt-0.5">
                                <?= htmlspecialchars($t['relation_or_role'] ?? 'Student', ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                        <div class="flex items-center gap-0.5 text-amber-400 shrink-0 select-none">
                            <?php
                            $rating = (int)($t['rating'] ?? 5);
                            for ($i = 0; $i < $rating; $i++): ?>
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Common Call to Action -->
<!-- <section class="py-16 bg-gradient-to-r from-amber-600 to-amber-500 text-white text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <h2 class="font-serif text-3xl sm:text-4xl font-bold">Start Your Dance Journey Today</h2>
        <p class="text-amber-100 text-sm max-w-xl mx-auto leading-relaxed">
            New training batches are now open across our Nikol and Bapunagar studios. Join our vibrant community of aspiring performers.
        </p>
        <div class="pt-2">
            <a href="/contact" class="inline-flex items-center justify-center px-8 py-3.5 bg-slate-950 hover:bg-slate-900 text-white font-bold text-sm rounded-xl shadow-lg transition-all transform hover:-translate-y-0.5">
                Contact Admissions Team
            </a>
        </div>
    </div>
</section> -->

<!-- Full-Width Hero Slider JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('hero-carousel-container');
    const track = document.getElementById('hero-slider-track');
    const prevBtn = document.getElementById('hero-prev-btn');
    const nextBtn = document.getElementById('hero-next-btn');
    const dotsContainer = document.getElementById('hero-pagination-dots');

    if (!container || !track) return;

    const slides = Array.from(track.getElementsByClassName('hero-slide'));
    const totalSlides = slides.length;
    if (totalSlides === 0) return;

    let currentIndex = 0;
    let autoPlayTimer = null;

    function renderDots() {
        if (!dotsContainer) return;
        dotsContainer.innerHTML = '';
        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'transition-all duration-300 rounded-full ' +
                (i === currentIndex
                    ? 'w-7 sm:w-8 h-2 sm:h-2.5 bg-amber-500 shadow-md'
                    : 'w-2 sm:w-2.5 h-2 sm:h-2.5 bg-white/60 hover:bg-white');
            dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
            dot.addEventListener('click', () => {
                goToSlide(i);
                restartAutoPlay();
            });
            dotsContainer.appendChild(dot);
        }
    }

    function updateSlideVisibility() {
        slides.forEach((slide, idx) => {
            if (idx === currentIndex) {
                slide.classList.remove('opacity-0', 'pointer-events-none');
                slide.classList.add('opacity-100', 'z-10', 'pointer-events-auto');
            } else {
                slide.classList.remove('opacity-100', 'z-10', 'pointer-events-auto');
                slide.classList.add('opacity-0', 'z-0', 'pointer-events-none');
            }
        });

        // Update dots styling
        if (dotsContainer) {
            const dots = dotsContainer.children;
            for (let i = 0; i < dots.length; i++) {
                if (i === currentIndex) {
                    dots[i].className = 'w-7 sm:w-8 h-2 sm:h-2.5 bg-amber-500 shadow-md transition-all duration-300 rounded-full';
                } else {
                    dots[i].className = 'w-2 sm:w-2.5 h-2 sm:h-2.5 bg-white/60 hover:bg-white transition-all duration-300 rounded-full';
                }
            }
        }
    }

    function goToSlide(index) {
        currentIndex = (index + totalSlides) % totalSlides;
        updateSlideVisibility();
    }

    function nextSlide() {
        goToSlide(currentIndex + 1);
    }

    function prevSlide() {
        goToSlide(currentIndex - 1);
    }

    function startAutoPlay() {
        stopAutoPlay();
        autoPlayTimer = setInterval(nextSlide, 2000);
    }

    function stopAutoPlay() {
        if (autoPlayTimer) {
            clearInterval(autoPlayTimer);
            autoPlayTimer = null;
        }
    }

    function restartAutoPlay() {
        stopAutoPlay();
        startAutoPlay();
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            prevSlide();
            restartAutoPlay();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            nextSlide();
            restartAutoPlay();
        });
    }

    container.addEventListener('mouseenter', stopAutoPlay);
    container.addEventListener('mouseleave', startAutoPlay);

    // Touch swipe support for mobile
    let touchStartX = 0;
    let touchEndX = 0;

    container.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
        stopAutoPlay();
    }, { passive: true });

    container.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        const diff = touchStartX - touchEndX;
        if (Math.abs(diff) > 40) {
            if (diff > 0) nextSlide();
            else prevSlide();
        }
        startAutoPlay();
    }, { passive: true });

    renderDots();
    updateSlideVisibility();
    startAutoPlay();
});

// Dynamic CMS Hero Heading Rotator (Fade / Slide-Fade / Slide-Up)
document.addEventListener('DOMContentLoaded', function() {
    const headingEl = document.getElementById('hero-rotating-heading');
    const phraseEl = document.getElementById('hero-dynamic-phrase');
    const wrapperEl = document.getElementById('hero-phrase-wrapper');
    if (!headingEl || !phraseEl) return;

    let phrases = [];
    try {
        phrases = JSON.parse(headingEl.dataset.phrases || '[]');
    } catch (e) {
        phrases = [];
    }

    // Clean & filter phrases
    phrases = phrases.map(p => typeof p === 'string' ? p.trim() : '').filter(p => p.length > 0);
    if (phrases.length <= 1) return; // Only 1 phrase: static display, no rotation required

    const durationSeconds = Math.max(2, Math.min(15, parseInt(headingEl.dataset.duration, 10) || 3));
    const intervalMs = durationSeconds * 1000;
    const transitionStyle = (headingEl.dataset.transition || 'slide-fade').toLowerCase();
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let currentIndex = 0;
    let rotationTimer = null;
    let isTransitioning = false;

    // Prevent layout jumps by providing fluid inline width transitions
    function syncWrapperWidth() {
        if (!wrapperEl || !phraseEl) return;
        const width = phraseEl.offsetWidth;
        if (width > 0) {
            wrapperEl.style.minWidth = width + 'px';
        }
    }
    syncWrapperWidth();
    window.addEventListener('resize', syncWrapperWidth, { passive: true });

    function rotateNextPhrase() {
        if (isTransitioning) return;
        isTransitioning = true;

        const nextIndex = (currentIndex + 1) % phrases.length;
        const nextPhrase = phrases[nextIndex];

        if (prefersReducedMotion) {
            // Respect reduced motion: subtle opacity crossfade
            phraseEl.style.transition = 'opacity 250ms ease';
            phraseEl.style.opacity = '0';
            setTimeout(() => {
                phraseEl.textContent = nextPhrase;
                currentIndex = nextIndex;
                syncWrapperWidth();
                phraseEl.style.opacity = '1';
                setTimeout(() => { isTransitioning = false; }, 250);
            }, 250);
            return;
        }

        // Animate out
        phraseEl.style.transition = 'opacity 260ms ease, transform 260ms cubic-bezier(0.4, 0, 0.2, 1)';
        if (transitionStyle === 'slide-fade') {
            phraseEl.style.opacity = '0';
            phraseEl.style.transform = 'translateY(-8px)';
        } else if (transitionStyle === 'slide-up') {
            phraseEl.style.opacity = '0';
            phraseEl.style.transform = 'translateY(-14px)';
        } else { // fade
            phraseEl.style.opacity = '0';
            phraseEl.style.transform = 'none';
        }

        setTimeout(() => {
            // Update text & position below before sliding in
            phraseEl.textContent = nextPhrase;
            currentIndex = nextIndex;
            syncWrapperWidth();

            phraseEl.style.transition = 'none';
            if (transitionStyle === 'slide-fade') {
                phraseEl.style.transform = 'translateY(8px)';
            } else if (transitionStyle === 'slide-up') {
                phraseEl.style.transform = 'translateY(14px)';
            } else {
                phraseEl.style.transform = 'none';
            }
            phraseEl.style.opacity = '0';

            // Force reflow
            void phraseEl.offsetHeight;

            // Animate in
            phraseEl.style.transition = 'opacity 320ms ease, transform 320ms cubic-bezier(0.16, 1, 0.3, 1)';
            phraseEl.style.opacity = '1';
            phraseEl.style.transform = 'translateY(0)';

            const fixedPart = headingEl.querySelector('.hero-fixed-heading')?.textContent || '';
            headingEl.setAttribute('aria-label', (fixedPart + ' ' + nextPhrase).trim());

            setTimeout(() => {
                isTransitioning = false;
            }, 320);
        }, 260);
    }

    function startTimer() {
        stopTimer();
        rotationTimer = setInterval(rotateNextPhrase, intervalMs);
    }

    function stopTimer() {
        if (rotationTimer) {
            clearInterval(rotationTimer);
            rotationTimer = null;
        }
    }

    // Pause on hover for desktop accessibility and comfortable reading
    headingEl.addEventListener('mouseenter', stopTimer);
    headingEl.addEventListener('mouseleave', startTimer);
    headingEl.addEventListener('focusin', stopTimer);
    headingEl.addEventListener('focusout', startTimer);

    startTimer();
});
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php';
