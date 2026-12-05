<?php
// Initialize SEO metadata from SeoService if not already provided
if (!isset($seo) || !is_array($seo)) {
    $seo = \App\Services\SeoService::resolve($_SERVER['REQUEST_URI'] ?? '/', [
        'title' => $title ?? null,
        'metaTitle' => $metaTitle ?? null,
        'metaDescription' => $metaDescription ?? null,
        'canonicalUrl' => $canonicalUrl ?? null,
        'ogImage' => $ogImage ?? null,
    ]);
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($seo['title'] ?? 'Dynamice Children Academy — Dance Institute', ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($seo['metaDescription'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="<?= htmlspecialchars($seo['metaRobots'] ?? 'index, follow', ENT_QUOTES, 'UTF-8') ?>">
    <?php if (!empty($seo['googleSiteVerification'])): ?>
    <meta name="google-site-verification" content="<?= htmlspecialchars($seo['googleSiteVerification'], ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <link rel="canonical" href="<?= htmlspecialchars($seo['canonicalUrl'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    <!-- OpenGraph Metadata -->
    <meta property="og:title" content="<?= htmlspecialchars($seo['ogTitle'] ?? $seo['metaTitle'], ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($seo['ogDescription'] ?? $seo['metaDescription'], ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:type" content="<?= htmlspecialchars($seo['ogType'] ?? 'website', ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($seo['canonicalUrl'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars($seo['siteName'] ?? 'Dynamice Children Academy', ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($seo['ogImage'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <!-- Twitter Card Metadata -->
    <meta name="twitter:card" content="<?= htmlspecialchars($seo['twitterCard'] ?? 'summary_large_image', ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:title" content="<?= htmlspecialchars($seo['ogTitle'] ?? $seo['metaTitle'], ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($seo['ogDescription'] ?? $seo['metaDescription'], ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($seo['ogImage'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <!-- Structured Data (JSON-LD) -->
    <?= $seo['jsonLdHtml'] ?? '' ?>

    <!-- CSS & Typography -->
    <link rel="stylesheet" href="/assets/index-TmExv8Sz.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', Georgia, serif; }
    </style>
    <?php if (!empty($seo['googleAnalyticsId'])): ?>
    <!-- Google Analytics (GA4) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars($seo['googleAnalyticsId'], ENT_QUOTES, 'UTF-8') ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?= htmlspecialchars($seo['googleAnalyticsId'], ENT_QUOTES, 'UTF-8') ?>');
    </script>
    <?php endif; ?>
</head>
<body class="bg-white text-slate-800 antialiased flex flex-col min-h-screen">

    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="flex-1">
        <?= $content ?? '' ?>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>

    <?php
    $welcomePopup = \App\Services\ContentService::getWelcomePopup();
    if (!empty($welcomePopup['is_active']) && !empty($welcomePopup['image_url'])):
        $popupDelayMs = (int)($welcomePopup['delay_ms'] ?? 2000);
        $popupTitle = (string)($welcomePopup['title'] ?? '');
        $popupImg = (string)$welcomePopup['image_url'];
        $popupLink = (string)($welcomePopup['link_url'] ?? '');
    ?>
    <!-- Startup Welcome Image Popup (2-second delayed, Admin-managed via /admin/popup) -->
    <div id="dcaWelcomePopupModal" class="hidden fixed inset-0 z-[120] bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300" role="dialog" aria-modal="true" aria-label="<?= htmlspecialchars($popupTitle !== '' ? $popupTitle : 'Academy Welcome Announcement', ENT_QUOTES, 'UTF-8') ?>">
        <div id="dcaWelcomePopupCard" class="relative max-w-lg sm:max-w-xl w-full rounded-3xl overflow-hidden shadow-2xl border border-white/20 bg-white transform scale-95 transition-transform duration-300">
            <button
                type="button"
                id="dcaWelcomePopupClose"
                aria-label="Close popup"
                class="absolute top-3 right-3 z-20 w-9 h-9 rounded-full bg-slate-950/80 hover:bg-rose-600 text-white flex items-center justify-center shadow-lg border border-white/25 transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <?php if ($popupLink !== ''): ?>
                <a href="<?= htmlspecialchars($popupLink, ENT_QUOTES, 'UTF-8') ?>" class="block bg-slate-950">
                    <img src="<?= htmlspecialchars($popupImg, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($popupTitle !== '' ? $popupTitle : 'Welcome Announcement', ENT_QUOTES, 'UTF-8') ?>" class="w-full max-h-[80vh] object-contain mx-auto">
                </a>
            <?php else: ?>
                <div class="bg-slate-950">
                    <img src="<?= htmlspecialchars($popupImg, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($popupTitle !== '' ? $popupTitle : 'Welcome Announcement', ENT_QUOTES, 'UTF-8') ?>" class="w-full max-h-[80vh] object-contain mx-auto">
                </div>
            <?php endif; ?>

            <?php if ($popupTitle !== ''): ?>
                <div class="px-5 py-3 bg-white border-t border-slate-100 text-center">
                    <p class="text-sm font-bold text-slate-900"><?= htmlspecialchars($popupTitle, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script>
    (function () {
        var modal = document.getElementById('dcaWelcomePopupModal');
        var card = document.getElementById('dcaWelcomePopupCard');
        var closeBtn = document.getElementById('dcaWelcomePopupClose');
        if (!modal) return;

        try {
            if (window.sessionStorage && window.sessionStorage.getItem('dca_welcome_popup_closed') === '1') {
                return;
            }
        } catch (e) {}

        function hidePopup() {
            modal.classList.add('opacity-0');
            if (card) card.classList.add('scale-95');
            setTimeout(function () {
                modal.classList.add('hidden');
            }, 220);
            try {
                if (window.sessionStorage) window.sessionStorage.setItem('dca_welcome_popup_closed', '1');
            } catch (e) {}
        }

        function showPopup() {
            modal.classList.remove('hidden');
            requestAnimationFrame(function () {
                modal.classList.remove('opacity-0');
                if (card) card.classList.remove('scale-95');
            });
        }

        if (closeBtn) closeBtn.addEventListener('click', hidePopup);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) hidePopup();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) hidePopup();
        });

        setTimeout(showPopup, <?= $popupDelayMs ?>);
    })();
    </script>
    <?php endif; ?>

</body>
</html>
