<?php
ob_start();

use App\Services\InternationalGalleryService;

$esc = static fn($v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$sections = $sections ?? [];
$events = $events ?? [];
$intlGallery = $intlGallery ?? InternationalGalleryService::getCombinedPublicData($events);
$intlEvents = $intlGallery['events'] ?? [];
$presentCountries = $intlGallery['countries'] ?? [];
$intlVideos = InternationalGalleryService::getFeaturedMedia();

$heroHeading = $sections['intl_hero']['heading'] ?? ($page['title'] ?? 'International Journey');
$heroSubheading = $sections['intl_hero']['subheading'] ?? 'UNESCO Accredited Global Cultural Diplomacy';
$heroContent = $sections['intl_hero']['content'] ?? 'Explore our international journey through world dance festivals, cultural exchange programs, and global performances representing Indian folk heritage.';

$defaultSelectedKey = $intlEvents[0]['key'] ?? '';
?>

<style>
  @keyframes fadeSlideUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .intl-reveal { animation: fadeSlideUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) both; }
  .intl-row {
    transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
  }
  .intl-row.is-selected {
    background: linear-gradient(90deg, rgba(225, 29, 116, 0.08) 0%, rgba(255, 255, 255, 0.96) 100%);
    box-shadow: inset 4px 0 0 #d83b72;
  }
  .intl-photo-card {
    transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.32s ease;
  }
  .intl-photo-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 36px -12px rgba(15, 23, 42, 0.22);
  }
</style>

<!-- ── 1. Compact Header Banner ── -->
<section class="relative overflow-hidden bg-slate-950 text-white pt-16 pb-14 px-4 sm:px-6 lg:px-8 border-b border-white/10">
  <div class="pointer-events-none absolute -top-24 left-1/4 w-[28rem] h-[28rem] rounded-full bg-rose-600/15 blur-3xl"></div>
  <div class="pointer-events-none absolute bottom-0 right-1/4 w-80 h-80 rounded-full bg-amber-500/10 blur-3xl"></div>

  <div class="max-w-6xl mx-auto text-center relative z-10 intl-reveal">
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-md mb-5">
      <span class="w-2 h-2 rounded-full bg-rose-400 animate-pulse"></span>
      <span class="text-[11px] font-bold uppercase tracking-widest text-rose-200"><?= $esc($heroSubheading) ?></span>
    </div>

    <h1 class="font-display text-3xl sm:text-5xl font-black tracking-tight text-white mb-4">
      <?= $esc($heroHeading) ?>
    </h1>
    <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
      <?= $esc($heroContent) ?>
    </p>

    <div class="mt-7 inline-flex flex-wrap items-center justify-center gap-4 px-5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-xs font-bold tracking-wider uppercase text-slate-200">
      <span><strong class="text-rose-400">CIOFF®</strong> UNESCO Partner</span>
      <span class="text-slate-600">•</span>
      <span><strong class="text-sky-400">IOV</strong> World</span>
      <span class="text-slate-600">•</span>
      <span><strong class="text-emerald-400">IAF</strong> Accredited</span>
      <span class="text-slate-600">•</span>
      <span><strong class="text-amber-300"><?= count($intlEvents) ?></strong> Tours Documented</span>
    </div>
  </div>
</section>

<!-- ── 2. Present Countries Strip + International Events & Performances Table ── -->
<section class="py-14 px-4 sm:px-6 lg:px-8 bg-[#f8fafc] min-h-[70vh]">
  <div class="max-w-6xl mx-auto">

    <!-- Section Heading -->
    <div class="text-center mb-10 intl-reveal">
      <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
        International Events &amp; Performances
      </h2>
      <p class="mt-2.5 text-sm sm:text-base text-slate-500 max-w-2xl mx-auto">
        Explore our international journey through world dance festivals, cultural exchange programs, and global performances.
      </p>
    </div>

    <!-- Country Filter Pills (strictly derived from uploaded folders & active events — no unused countries/maps) -->
    <?php if (!empty($presentCountries)): ?>
      <div id="intl-country-filters" class="flex flex-wrap items-center justify-center gap-2.5 mb-8">
        <button
          type="button"
          data-country-filter="ALL"
          class="intl-country-pill inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-extrabold uppercase tracking-wider transition-all shadow-sm bg-[#d83b72] text-white"
        >
          <span>All</span>
          <span class="px-1.5 py-0.5 rounded-full bg-white/20 text-[10px]"><?= count($intlEvents) ?></span>
        </button>

        <?php foreach ($presentCountries as $country): ?>
          <button
            type="button"
            data-country-filter="<?= $esc($country['key']) ?>"
            class="intl-country-pill inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-extrabold uppercase tracking-wider transition-all bg-white text-slate-700 border border-slate-200 hover:border-[#d83b72]/50 hover:text-[#d83b72] shadow-sm"
          >
            <img
              src="<?= $esc($country['flag']) ?>"
              alt="<?= $esc($country['name']) ?> flag"
              class="w-5 h-3.5 rounded-[2px] object-cover border border-slate-200"
            />
            <span><?= $esc($country['name']) ?></span>
            <span class="px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px]"><?= (int)$country['count'] ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- International Events & Performances Table Card -->
    <div class="bg-white rounded-3xl shadow-[0_10px_40px_rgba(15,23,42,0.06)] border border-slate-100 overflow-hidden mb-14">
      <?php if (empty($intlEvents)): ?>
        <div class="p-12 text-center text-slate-500">
          No international events or folders found yet in <code class="px-2 py-0.5 rounded bg-slate-100 text-slate-700">/public/internatimg/</code>.
        </div>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse" id="intl-events-table">
            <thead>
              <tr class="border-b border-slate-100 bg-slate-50/70">
                <th class="py-4 px-5 sm:px-7 text-xs sm:text-sm font-bold text-slate-700 w-32 sm:w-36">Year</th>
                <th class="py-4 px-4 sm:px-6 text-xs sm:text-sm font-bold text-slate-700 w-24 sm:w-28">Flags</th>
                <th class="py-4 px-4 sm:px-6 text-xs sm:text-sm font-bold text-slate-700 w-36 sm:w-44">Country</th>
                <th class="py-4 px-5 sm:px-7 text-xs sm:text-sm font-bold text-slate-700">Festival Name</th>
                <th class="py-4 px-5 text-xs sm:text-sm font-bold text-slate-700 text-right w-32 hidden sm:table-cell">Photos</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($intlEvents as $idx => $ev): ?>
                <?php $isSelected = ($ev['key'] === $defaultSelectedKey); ?>
                <tr
                  tabindex="0"
                  role="button"
                  aria-pressed="<?= $isSelected ? 'true' : 'false' ?>"
                  data-event-key="<?= $esc($ev['key']) ?>"
                  data-country-key="<?= $esc(strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', (string)$ev['country']))) ?>"
                  class="intl-row cursor-pointer hover:bg-rose-50/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#d83b72] <?= $isSelected ? 'is-selected' : '' ?>"
                >
                  <td class="py-4 px-5 sm:px-7 whitespace-nowrap">
                    <span class="inline-flex items-center justify-center min-w-[78px] px-4 py-1.5 rounded-lg bg-[#d83b72] text-white text-xs font-extrabold tracking-wide shadow-sm">
                      <?= $esc((string)$ev['year']) ?>
                    </span>
                  </td>
                  <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                    <img
                      src="<?= $esc($ev['flag']) ?>"
                      alt="<?= $esc($ev['country']) ?> flag"
                      class="w-7 h-5 rounded-[3px] object-cover border border-slate-200 shadow-xs"
                    />
                  </td>
                  <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                    <span class="text-xs sm:text-sm font-extrabold uppercase tracking-wide text-[#d83b72]">
                      <?= $esc($ev['country']) ?>
                    </span>
                  </td>
                  <td class="py-4 px-5 sm:px-7">
                    <div class="text-xs sm:text-sm font-bold uppercase tracking-wide text-slate-800">
                      <?= $esc($ev['festival']) ?>
                    </div>
                  </td>
                  <td class="py-4 px-5 text-right whitespace-nowrap hidden sm:table-cell">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">
                      <span><?= count($ev['photos']) ?></span>
                      <span>Photos</span>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <!-- ── 3. Dynamic Event Gallery Section (Opens Selected Country-Year Folder Photos) ── -->
    <div id="intl-event-gallery-anchor" class="scroll-mt-24">
      <div class="relative flex items-center justify-center mb-9">
        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 border-t border-slate-200" aria-hidden="true"></div>
        <div class="relative z-10 inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-white border border-slate-200 shadow-sm">
          <span class="text-sm sm:text-base font-bold text-slate-700">Event Gallery:</span>
          <span id="intl-gallery-active-label" class="text-sm sm:text-base font-extrabold uppercase tracking-wide text-[#d83b72]">
            <?= $esc($intlEvents[0]['label'] ?? 'SELECT AN EVENT') ?>
          </span>
        </div>
      </div>

      <div id="intl-gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php if (!empty($intlEvents[0]['photos'])): ?>
          <?php foreach ($intlEvents[0]['photos'] as $pIdx => $photoUrl): ?>
            <button
              type="button"
              data-gallery-index="<?= $pIdx ?>"
              class="intl-photo-card group relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-slate-200 border border-slate-200/80 shadow-sm text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#d83b72]"
            >
              <img
                src="<?= $esc($photoUrl) ?>"
                alt="<?= $esc($intlEvents[0]['label'] . ' photo ' . ($pIdx + 1)) ?>"
                loading="<?= $pIdx < 6 ? 'eager' : 'lazy' ?>"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
              />
              <span class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/55 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-between p-4">
                <span class="text-white text-xs font-bold tracking-wider uppercase"><?= $esc($intlEvents[0]['label']) ?></span>
                <span class="px-2.5 py-1 rounded-full bg-white/90 text-slate-900 text-[11px] font-bold">View</span>
              </span>
            </button>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <p id="intl-gallery-empty" class="hidden text-center text-sm text-slate-500 py-10">
        No photos uploaded in this event folder yet.
      </p>
    </div>

    <!-- ── 4. International Performance & Media Videos (YouTube + Instagram Reel) ── -->
    <?php if (!empty($intlVideos)): ?>
      <div id="intl-videos-section" class="mt-20">
        <div class="relative flex items-center justify-center mb-4">
          <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 border-t border-slate-200" aria-hidden="true"></div>
          <div class="relative z-10 inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-white border border-slate-200 shadow-sm">
            <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
            <span class="text-sm sm:text-base font-bold text-slate-700">Festival Coverage &amp;</span>
            <span class="text-sm sm:text-base font-extrabold uppercase tracking-wide text-[#d83b72]">Videos</span>
          </div>
        </div>
        <p class="text-center text-sm text-slate-500 max-w-2xl mx-auto mb-10">
          Watch media telecasts, stage performances, and highlights from our international festival tours.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($intlVideos as $vIdx => $vid): ?>
            <?php
              $isIg = ($vid['type'] ?? 'YOUTUBE') === 'INSTAGRAM';
              $slotId = 'intl-media-slot-' . $vIdx;
              $vTitle = $vid['title'] ?? 'International Tour Video';
              $vUrl = $vid['url'] ?? '#';
            ?>
            <article class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_8px_30px_rgba(15,23,42,0.05)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between group">
              <div>
                <div id="<?= $esc($slotId) ?>" class="aspect-video bg-slate-950 relative overflow-hidden border-b border-slate-100">
                  <?php if ($isIg): ?>
                    <button
                      type="button"
                      onclick="playIntlInstagram('<?= $esc($slotId) ?>', '<?= $esc($vid['shortcode'] ?? '') ?>', '<?= $esc(addslashes($vTitle)) ?>')"
                      aria-label="Play <?= $esc($vTitle) ?>"
                      class="w-full h-full relative block text-left cursor-pointer group/thumb focus:outline-none"
                    >
                      <img
                        src="<?= $esc($vid['thumbnail'] ?? '/internatimg/Romania%202026/DSC03173.jpg.jpeg') ?>"
                        alt="<?= $esc($vTitle) ?>"
                        loading="lazy"
                        class="w-full h-full object-cover opacity-85 transition-transform duration-500 group-hover/thumb:scale-105"
                      />
                      <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-fuchsia-950/35 to-transparent flex items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-amber-500 via-pink-600 to-purple-600 text-white flex items-center justify-center shadow-2xl border-2 border-white/80 group-hover/thumb:scale-110 transition-transform">
                          <svg class="w-7 h-7 fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                      </div>
                      <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-gradient-to-r from-pink-600 to-purple-600 text-white text-[10px] font-extrabold uppercase tracking-wider shadow">
                        Instagram Reel
                      </span>
                    </button>
                  <?php else: ?>
                    <button
                      type="button"
                      onclick="playIntlYoutube('<?= $esc($slotId) ?>', '<?= $esc($vid['video_id'] ?? '') ?>', '<?= $esc(addslashes($vTitle)) ?>')"
                      aria-label="Play <?= $esc($vTitle) ?>"
                      class="w-full h-full relative block text-left cursor-pointer group/thumb focus:outline-none"
                    >
                      <img
                        src="<?= $esc($vid['thumbnail'] ?? '') ?>"
                        alt="<?= $esc($vTitle) ?>"
                        loading="lazy"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover/thumb:scale-105"
                      />
                      <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/15 to-transparent group-hover/thumb:bg-slate-950/45 transition-colors flex items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-red-600/95 text-white flex items-center justify-center shadow-2xl border-2 border-white/85 group-hover/thumb:scale-110 transition-transform">
                          <svg class="w-7 h-7 fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                      </div>
                      <?php if (!empty($vid['is_short'])): ?>
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-red-600 text-white text-[10px] font-extrabold uppercase tracking-wider shadow">
                          YouTube Shorts
                        </span>
                      <?php endif; ?>
                      <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-slate-950/80 text-white text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5 border border-white/20">
                        <span class="text-red-400">▶</span>
                        <span>Click to Play</span>
                      </span>
                    </button>
                  <?php endif; ?>
                </div>

                <div class="p-5">
                  <div class="flex items-center justify-between gap-2 mb-2.5">
                    <?php if ($isIg): ?>
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-fuchsia-50 text-fuchsia-700 border border-fuchsia-200 text-[11px] font-bold">
                        Instagram Reel
                      </span>
                      <button
                        type="button"
                        onclick="openIntlVideoModal('INSTAGRAM', '<?= $esc($vid['shortcode'] ?? '') ?>', '<?= $esc(addslashes($vTitle)) ?>')"
                        class="text-[11px] font-bold text-slate-500 hover:text-[#d83b72] cursor-pointer"
                      >
                        ⛶ Expand
                      </button>
                    <?php else: ?>
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 text-[#d83b72] border border-rose-200 text-[11px] font-bold">
                        YouTube
                      </span>
                      <button
                        type="button"
                        onclick="openIntlVideoModal('YOUTUBE', '<?= $esc($vid['video_id'] ?? '') ?>', '<?= $esc(addslashes($vTitle)) ?>')"
                        class="text-[11px] font-bold text-slate-500 hover:text-[#d83b72] cursor-pointer"
                      >
                        ⛶ Expand
                      </button>
                    <?php endif; ?>
                  </div>

                  <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug line-clamp-3 group-hover:text-[#d83b72] transition-colors">
                    <?= $esc($vTitle) ?>
                  </h3>
                </div>
              </div>

              <div class="px-5 pb-4 pt-1 flex items-center justify-between border-t border-slate-50 text-xs">
                <a
                  href="<?= $esc($vUrl) ?>"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="inline-flex items-center gap-1 font-bold text-slate-500 hover:text-[#d83b72] transition-colors"
                >
                  <span><?= $isIg ? 'Watch on Instagram' : 'Watch on YouTube' ?></span>
                  <span aria-hidden="true">↗</span>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>

<!-- ── Theater Video Modal (YouTube + Instagram Reel) ── -->
<div id="intlVideoModal" class="hidden fixed inset-0 z-[105] bg-slate-950/92 backdrop-blur-xl flex items-center justify-center p-4 sm:p-8" onclick="closeIntlVideoModal()" role="dialog" aria-modal="true" aria-label="Video Player">
  <div onclick="event.stopPropagation()" class="w-full max-w-4xl bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-800">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800 text-white">
      <h3 id="intlVideoModalTitle" class="font-bold text-sm sm:text-base line-clamp-1 pr-4"></h3>
      <button type="button" onclick="closeIntlVideoModal()" aria-label="Close video player" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#d83b72] text-white flex items-center justify-center transition-colors shrink-0 cursor-pointer">✕</button>
    </div>
    <div id="intlVideoModalBody" class="aspect-video w-full bg-black flex items-center justify-center"></div>
  </div>
</div>

<script>
  function playIntlYoutube(slotId, videoId, title) {
    var slot = document.getElementById(slotId);
    if (!slot || !videoId) return;
    var iframe = document.createElement('iframe');
    iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(videoId) + '?autoplay=1&rel=0&modestbranding=1';
    iframe.title = title || 'YouTube Video';
    iframe.className = 'w-full h-full border-0';
    iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
    iframe.setAttribute('allowfullscreen', '');
    slot.innerHTML = '';
    slot.appendChild(iframe);
  }

  function playIntlInstagram(slotId, shortcode, title) {
    var slot = document.getElementById(slotId);
    if (!slot || !shortcode) return;
    var iframe = document.createElement('iframe');
    iframe.src = 'https://www.instagram.com/reel/' + encodeURIComponent(shortcode) + '/embed/captioned/';
    iframe.title = title || 'Instagram Reel';
    iframe.className = 'w-full h-full border-0 bg-white';
    iframe.setAttribute('allow', 'autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share');
    iframe.setAttribute('allowfullscreen', '');
    slot.innerHTML = '';
    slot.appendChild(iframe);
  }

  function openIntlVideoModal(type, id, title) {
    var modal = document.getElementById('intlVideoModal');
    var body = document.getElementById('intlVideoModalBody');
    var tEl = document.getElementById('intlVideoModalTitle');
    if (!modal || !body) return;
    if (tEl) tEl.textContent = title || '';
    var iframe = document.createElement('iframe');
    if (type === 'INSTAGRAM') {
      iframe.src = 'https://www.instagram.com/reel/' + encodeURIComponent(id) + '/embed/captioned/';
      iframe.className = 'w-full max-w-md h-[70vh] border-0 bg-white';
    } else {
      iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0&modestbranding=1';
      iframe.className = 'w-full h-full border-0';
    }
    iframe.title = title || 'Video Player';
    iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
    iframe.setAttribute('allowfullscreen', '');
    body.innerHTML = '';
    body.appendChild(iframe);
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeIntlVideoModal() {
    var modal = document.getElementById('intlVideoModal');
    var body = document.getElementById('intlVideoModalBody');
    if (modal) modal.classList.add('hidden');
    if (body) body.innerHTML = '';
    document.body.style.overflow = '';
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeIntlVideoModal();
  });
</script>

<!-- ── Lightbox Modal ── -->
<div id="tourLightboxModal" class="hidden fixed inset-0 z-[100] bg-slate-950/92 backdrop-blur-xl flex items-center justify-center p-4 sm:p-8 opacity-0 transition-opacity duration-300" role="dialog" aria-modal="true" aria-label="Event Gallery Viewer">
  <button
    type="button"
    id="tourLbCloseBtn"
    aria-label="Close gallery"
    class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white flex items-center justify-center transition-colors z-30"
  >
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>
  </button>

  <button
    type="button"
    id="tourLbPrevBtn"
    aria-label="Previous photo"
    class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white flex items-center justify-center transition-colors z-30"
  >
    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
  </button>

  <button
    type="button"
    id="tourLbNextBtn"
    aria-label="Next photo"
    class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white flex items-center justify-center transition-colors z-30"
  >
    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
  </button>

  <div class="max-w-5xl w-full flex flex-col items-center">
    <img id="tourLbImg" src="" alt="" class="max-h-[78vh] max-w-full w-auto rounded-2xl object-contain shadow-2xl border border-white/10" />
    <div class="mt-4 flex flex-wrap items-center justify-center gap-3 text-center">
      <span id="tourLbTitle" class="text-white font-bold text-sm sm:text-base tracking-wide uppercase"></span>
      <span id="tourLbCounter" class="px-3 py-1 rounded-full bg-white/10 text-slate-200 text-xs font-bold"></span>
    </div>
  </div>
</div>

<script>
  (function () {
    const eventsData = <?= json_encode(array_values($intlEvents), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const eventByKey = Object.create(null);
    eventsData.forEach((ev) => { eventByKey[ev.key] = ev; });

    const tableRows = Array.from(document.querySelectorAll('#intl-events-table tbody tr[data-event-key]'));
    const countryPills = Array.from(document.querySelectorAll('#intl-country-filters [data-country-filter]'));
    const galleryLabelEl = document.getElementById('intl-gallery-active-label');
    const galleryGridEl = document.getElementById('intl-gallery-grid');
    const galleryEmptyEl = document.getElementById('intl-gallery-empty');
    const galleryAnchorEl = document.getElementById('intl-event-gallery-anchor');

    const lbModal = document.getElementById('tourLightboxModal');
    const lbImg = document.getElementById('tourLbImg');
    const lbTitle = document.getElementById('tourLbTitle');
    const lbCounter = document.getElementById('tourLbCounter');
    const lbCloseBtn = document.getElementById('tourLbCloseBtn');
    const lbPrevBtn = document.getElementById('tourLbPrevBtn');
    const lbNextBtn = document.getElementById('tourLbNextBtn');

    let activeEventKey = <?= json_encode($defaultSelectedKey) ?>;
    let activePhotos = (eventByKey[activeEventKey] && eventByKey[activeEventKey].photos) ? eventByKey[activeEventKey].photos : [];
    let lbIndex = 0;

    function selectEvent(key, scrollToGallery) {
      const ev = eventByKey[key];
      if (!ev) return;

      activeEventKey = key;
      activePhotos = Array.isArray(ev.photos) ? ev.photos : [];

      tableRows.forEach((row) => {
        const selected = row.getAttribute('data-event-key') === key;
        row.classList.toggle('is-selected', selected);
        row.setAttribute('aria-pressed', selected ? 'true' : 'false');
      });

      if (galleryLabelEl) {
        galleryLabelEl.textContent = ev.label || '';
      }

      if (galleryGridEl) {
        galleryGridEl.innerHTML = '';
        if (activePhotos.length === 0) {
          galleryEmptyEl && galleryEmptyEl.classList.remove('hidden');
        } else {
          galleryEmptyEl && galleryEmptyEl.classList.add('hidden');
          const frag = document.createDocumentFragment();
          activePhotos.forEach((photoUrl, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('data-gallery-index', String(idx));
            btn.className = 'intl-photo-card group relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-slate-200 border border-slate-200/80 shadow-sm text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#d83b72]';

            const img = document.createElement('img');
            img.src = photoUrl;
            img.alt = (ev.label || 'Event') + ' photo ' + (idx + 1);
            img.loading = idx < 6 ? 'eager' : 'lazy';
            img.className = 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-105';

            const overlay = document.createElement('span');
            overlay.className = 'pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/55 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-between p-4';

            const caption = document.createElement('span');
            caption.className = 'text-white text-xs font-bold tracking-wider uppercase';
            caption.textContent = ev.label || '';

            const badge = document.createElement('span');
            badge.className = 'px-2.5 py-1 rounded-full bg-white/90 text-slate-900 text-[11px] font-bold';
            badge.textContent = 'View';

            overlay.appendChild(caption);
            overlay.appendChild(badge);
            btn.appendChild(img);
            btn.appendChild(overlay);
            frag.appendChild(btn);
          });
          galleryGridEl.appendChild(frag);
        }
      }

      if (scrollToGallery && galleryAnchorEl) {
        galleryAnchorEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    function filterByCountry(countryKey) {
      countryPills.forEach((pill) => {
        const isActive = pill.getAttribute('data-country-filter') === countryKey;
        pill.classList.toggle('bg-[#d83b72]', isActive);
        pill.classList.toggle('text-white', isActive);
        pill.classList.toggle('bg-white', !isActive);
        pill.classList.toggle('text-slate-700', !isActive);
      });

      let firstVisibleKey = null;
      let activeStillVisible = false;

      tableRows.forEach((row) => {
        const matches = countryKey === 'ALL' || row.getAttribute('data-country-key') === countryKey;
        row.style.display = matches ? '' : 'none';
        if (matches) {
          const rowKey = row.getAttribute('data-event-key');
          if (!firstVisibleKey) firstVisibleKey = rowKey;
          if (rowKey === activeEventKey) activeStillVisible = true;
        }
      });

      if (!activeStillVisible && firstVisibleKey) {
        selectEvent(firstVisibleKey, false);
      }
    }

    function renderLightboxFrame() {
      if (!activePhotos.length || !lbImg) return;
      const ev = eventByKey[activeEventKey];
      lbImg.src = activePhotos[lbIndex];
      lbImg.alt = (ev ? ev.label : 'Event') + ' photo ' + (lbIndex + 1);
      if (lbTitle) lbTitle.textContent = ev ? (ev.label + (ev.festival ? ' — ' + ev.festival : '')) : '';
      if (lbCounter) lbCounter.textContent = (lbIndex + 1) + ' / ' + activePhotos.length;
    }

    function openLightbox(index) {
      if (!activePhotos.length || !lbModal) return;
      lbIndex = (index + activePhotos.length) % activePhotos.length;
      renderLightboxFrame();
      lbModal.classList.remove('hidden');
      requestAnimationFrame(() => lbModal.classList.remove('opacity-0'));
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      if (!lbModal) return;
      lbModal.classList.add('opacity-0');
      setTimeout(() => {
        lbModal.classList.add('hidden');
        document.body.style.overflow = '';
      }, 220);
    }

    tableRows.forEach((row) => {
      const key = row.getAttribute('data-event-key');
      row.addEventListener('click', () => selectEvent(key, true));
      row.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          selectEvent(key, true);
        }
      });
    });

    countryPills.forEach((pill) => {
      pill.addEventListener('click', () => filterByCountry(pill.getAttribute('data-country-filter')));
    });

    if (galleryGridEl) {
      galleryGridEl.addEventListener('click', (e) => {
        const card = e.target.closest('button[data-gallery-index]');
        if (!card) return;
        openLightbox(parseInt(card.getAttribute('data-gallery-index') || '0', 10));
      });
    }

    lbCloseBtn && lbCloseBtn.addEventListener('click', closeLightbox);
    lbPrevBtn && lbPrevBtn.addEventListener('click', () => {
      lbIndex = (lbIndex - 1 + activePhotos.length) % activePhotos.length;
      renderLightboxFrame();
    });
    lbNextBtn && lbNextBtn.addEventListener('click', () => {
      lbIndex = (lbIndex + 1) % activePhotos.length;
      renderLightboxFrame();
    });
    lbModal && lbModal.addEventListener('click', (e) => {
      if (e.target === lbModal) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
      if (!lbModal || lbModal.classList.contains('hidden')) return;
      if (e.key === 'Escape') closeLightbox();
      else if (e.key === 'ArrowLeft') {
        lbIndex = (lbIndex - 1 + activePhotos.length) % activePhotos.length;
        renderLightboxFrame();
      } else if (e.key === 'ArrowRight') {
        lbIndex = (lbIndex + 1) % activePhotos.length;
        renderLightboxFrame();
      }
    });

    // Apply optional ?country= or ?event= URL params
    const params = new URLSearchParams(window.location.search);
    const paramCountry = params.get('country');
    const paramEvent = params.get('event');
    if (paramCountry) {
      const matchPill = countryPills.find((p) => p.getAttribute('data-country-filter')?.toUpperCase() === paramCountry.toUpperCase());
      if (matchPill) filterByCountry(matchPill.getAttribute('data-country-filter'));
    }
    if (paramEvent && eventByKey[paramEvent]) {
      selectEvent(paramEvent, false);
    }
  })();
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php';
