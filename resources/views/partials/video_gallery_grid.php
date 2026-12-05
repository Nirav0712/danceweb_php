<?php
/**
 * Reusable YouTube Video Gallery Grid Component
 * Expected variables:
 * - $videos (array of video rows)
 * - $videoTheme ('pink' | 'cyan' | 'purple')
 * - $emptyVideoTitle (string)
 * - $emptyVideoSubtitle (string)
 */
$videoTheme = $videoTheme ?? 'pink';
$topBarClass = match ($videoTheme) {
    'cyan' => 'from-cyan-500 via-teal-400 to-purple-500',
    'purple' => 'from-purple-500 via-pink-500 to-amber-500',
    default => 'from-pink-500 via-rose-400 to-purple-600',
};
$badgeClass = match ($videoTheme) {
    'cyan' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
    'purple' => 'bg-purple-50 text-purple-700 border-purple-200',
    default => 'bg-pink-50 text-pink-700 border-pink-200',
};
$emptyVideoTitle = $emptyVideoTitle ?? 'No Electronic Media Videos Published Yet';
$emptyVideoSubtitle = $emptyVideoSubtitle ?? 'YouTube videos added through the Admin Panel under Manage Videos will appear here automatically.';
?>

<?php if (empty($videos)): ?>
    <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-white/90 p-14 text-center max-w-2xl mx-auto shadow-xl">
        <div class="w-16 h-16 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mx-auto mb-4 border border-red-100">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
        </div>
        <h3 class="text-xl font-extrabold text-slate-900 mb-2"><?= htmlspecialchars($emptyVideoTitle, ENT_QUOTES, 'UTF-8') ?></h3>
        <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($emptyVideoSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($videos as $vid):
            $ytId = (string)($vid['youtube_video_id'] ?? '');
            $isIg = strncmp($ytId, 'ig:', 3) === 0;
            $igCode = $isIg ? substr($ytId, 3) : '';
            $rawUrl = (string)($vid['youtube_url'] ?? '');
            $isShort = !$isIg && stripos($rawUrl, '/shorts/') !== false;
            $thumbUrl = !empty($vid['thumbnail_url'])
                ? $vid['thumbnail_url']
                : ($isIg ? '/internatimg/Romania%202026/DSC03173.jpg.jpeg' : "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg");
            $vTitle = $vid['title'] ?? 'Video';
            $vDesc = $vid['description'] ?? '';
            $slotId = 'yt-slot-' . (int)$vid['id'];
        ?>
            <article class="bg-white/95 backdrop-blur-md rounded-3xl border border-white/90 overflow-hidden shadow-xl hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group relative">
                <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r <?= $isIg ? 'from-amber-500 via-pink-500 to-purple-600' : $topBarClass ?> z-20"></div>

                <div class="relative z-10 flex-1 flex flex-col">
                    <!-- Click-to-Play Thumbnail -> Inline Player -->
                    <div id="<?= $slotId ?>" class="aspect-video bg-slate-950 relative overflow-hidden border-b border-white/80">
                        <button
                            type="button"
                            onclick="<?= $isIg ? "playInlineInstagramReel('{$slotId}', '" . htmlspecialchars($igCode, ENT_QUOTES, 'UTF-8') . "', '" . htmlspecialchars(addslashes($vTitle), ENT_QUOTES, 'UTF-8') . "')" : "playInlineYoutubeVideo('{$slotId}', '" . htmlspecialchars($ytId, ENT_QUOTES, 'UTF-8') . "', '" . htmlspecialchars(addslashes($vTitle), ENT_QUOTES, 'UTF-8') . "')" ?>"
                            aria-label="Play <?= htmlspecialchars($vTitle, ENT_QUOTES, 'UTF-8') ?>"
                            class="w-full h-full relative block text-left cursor-pointer group/thumb focus:outline-none"
                        >
                            <img
                                src="<?= htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($vTitle, ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover/thumb:scale-105"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-950/20 to-transparent group-hover/thumb:bg-slate-950/45 transition-colors flex items-center justify-center">
                                <div class="w-16 h-16 rounded-full <?= $isIg ? 'bg-gradient-to-tr from-amber-500 via-pink-600 to-purple-600' : 'bg-red-600/95' ?> text-white flex items-center justify-center shadow-2xl group-hover/thumb:scale-110 transition-transform border-2 border-white/80">
                                    <svg class="w-7 h-7 fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            </div>
                            <?php if ($isIg): ?>
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-gradient-to-r from-pink-600 to-purple-600 text-white text-[10px] font-extrabold uppercase tracking-wider shadow">
                                    Instagram Reel
                                </span>
                            <?php elseif ($isShort): ?>
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-red-600 text-white text-[10px] font-extrabold uppercase tracking-wider shadow">
                                    YouTube Shorts
                                </span>
                            <?php endif; ?>
                            <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-slate-950/80 backdrop-blur-xs text-white text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5 border border-white/20">
                                <span class="text-red-400">▶</span>
                                <span>Click to Play</span>
                            </span>
                        </button>
                    </div>

                    <div class="p-6 space-y-3 flex-1 flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="inline-flex items-center gap-1.5 font-bold px-3 py-1 rounded-full border <?= $isIg ? 'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-200' : $badgeClass ?>">
                                    <span><?= $isIg ? '🎬 Instagram Reel' : '📺 Electronic Media' ?></span>
                                </span>
                                <button
                                    type="button"
                                    onclick="openTheaterVideoModal('<?= htmlspecialchars($ytId, ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars(addslashes($vTitle), ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars(addslashes($vDesc), ENT_QUOTES, 'UTF-8') ?>')"
                                    class="text-[11px] font-bold text-slate-500 hover:text-slate-900 cursor-pointer"
                                >
                                    ⛶ Expand
                                </button>
                            </div>

                            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 group-hover:text-pink-600 transition-colors leading-snug">
                                <?= htmlspecialchars($vTitle, ENT_QUOTES, 'UTF-8') ?>
                            </h2>

                            <?php if (!empty($vDesc)): ?>
                                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                                    <?= htmlspecialchars($vDesc, ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <?php if ($rawUrl !== ''): ?>
                            <div class="pt-3 border-t border-slate-100">
                                <a
                                    href="<?= htmlspecialchars($rawUrl, ENT_QUOTES, 'UTF-8') ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 text-xs font-bold text-slate-500 hover:text-pink-600 transition-colors"
                                >
                                    <span><?= $isIg ? 'Watch on Instagram' : 'Watch on YouTube' ?></span>
                                    <span aria-hidden="true">↗</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Theater Video Player Modal -->
<div id="theaterVideoModal" class="hidden fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4 sm:p-8" onclick="closeTheaterVideoModal()">
    <div onclick="event.stopPropagation()" class="w-full max-w-5xl bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-800">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800 text-white">
            <div class="pr-4">
                <h3 id="theaterVideoTitle" class="font-bold text-base sm:text-lg line-clamp-1"></h3>
                <p id="theaterVideoDesc" class="text-xs text-slate-400 line-clamp-1 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeTheaterVideoModal()" class="p-2 rounded-full bg-white/10 hover:bg-pink-600 text-white transition-colors cursor-pointer">✕</button>
        </div>
        <div class="aspect-video w-full bg-black">
            <iframe id="theaterVideoIframe" src="" class="w-full h-full border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>
</div>

<script>
function playInlineYoutubeVideo(slotId, videoId, title) {
    var slot = document.getElementById(slotId);
    if (!slot || !videoId) return;
    var iframe = document.createElement('iframe');
    iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(videoId) + '?autoplay=1&rel=0&modestbranding=1';
    iframe.title = title || 'YouTube Video Player';
    iframe.className = 'w-full h-full border-0';
    iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
    iframe.setAttribute('allowfullscreen', '');
    slot.innerHTML = '';
    slot.appendChild(iframe);
}

function playInlineInstagramReel(slotId, shortcode, title) {
    var slot = document.getElementById(slotId);
    if (!slot || !shortcode) return;
    var iframe = document.createElement('iframe');
    iframe.src = 'https://www.instagram.com/reel/' + encodeURIComponent(shortcode) + '/embed/captioned/';
    iframe.title = title || 'Instagram Reel Player';
    iframe.className = 'w-full h-full border-0 bg-white';
    iframe.setAttribute('allow', 'autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share');
    iframe.setAttribute('allowfullscreen', '');
    slot.innerHTML = '';
    slot.appendChild(iframe);
}

function openTheaterVideoModal(videoId, title, desc) {
    var modal = document.getElementById('theaterVideoModal');
    var iframe = document.getElementById('theaterVideoIframe');
    var tEl = document.getElementById('theaterVideoTitle');
    var dEl = document.getElementById('theaterVideoDesc');
    if (modal && iframe) {
        if (String(videoId).indexOf('ig:') === 0) {
            iframe.src = 'https://www.instagram.com/reel/' + encodeURIComponent(String(videoId).slice(3)) + '/embed/captioned/';
            iframe.className = 'w-full h-full border-0 bg-white';
        } else {
            iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(videoId) + '?autoplay=1&rel=0&modestbranding=1';
            iframe.className = 'w-full h-full border-0';
        }
        if (tEl) tEl.textContent = title || '';
        if (dEl) dEl.textContent = desc || '';
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function closeTheaterVideoModal() {
    var modal = document.getElementById('theaterVideoModal');
    var iframe = document.getElementById('theaterVideoIframe');
    if (iframe) iframe.src = '';
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}
</script>
