<?php ob_start();
$scopeMeta = [
    'NATIONAL' => ['label' => 'National — Electronic Media', 'class' => 'bg-pink-50 text-pink-700 border-pink-200'],
    'INTERNATIONAL' => ['label' => 'International — Electronic Media', 'class' => 'bg-cyan-50 text-cyan-700 border-cyan-200'],
    'GALLERY' => ['label' => 'Video Gallery Only', 'class' => 'bg-purple-50 text-purple-700 border-purple-200'],
    'TESTIMONIAL' => ['label' => 'Testimonial Video — Homepage', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
    'ALL' => ['label' => 'All Video Sections', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
];
?>
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Manage Videos</h1>
            <p class="text-xs text-slate-500 mt-1">
                Add YouTube videos for Electronic Media (National &amp; International News) and Instagram Reels for the Homepage.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/news/national/electronic-media" target="_blank" class="px-3.5 py-2 border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-colors">
                <span>National Videos ↗</span>
            </a>
            <a href="/news/international/electronic-media" target="_blank" class="px-3.5 py-2 border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-colors">
                <span>International Videos ↗</span>
            </a>
        </div>
    </div>

    <?php if (!empty($flash_success)): ?>
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span><?= htmlspecialchars($flash_success, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>
    <?php if (!empty($flash_error)): ?>
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-xl flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span><?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <!-- Platform Switcher Tabs -->
    <div class="flex flex-wrap items-center gap-3">
        <a
            href="/admin/videos?tab=youtube"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold transition-all border <?= $activeTab === 'youtube' ? 'bg-red-600 text-white border-red-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>"
        >
            <span>▶ YouTube Videos — Electronic Media (<?= count($videos) ?>)</span>
        </a>
        <a
            href="/admin/videos?tab=instagram"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold transition-all border <?= $activeTab === 'instagram' ? 'bg-gradient-to-r from-pink-600 to-purple-600 text-white border-pink-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>"
        >
            <span>🎬 Instagram Reels — Homepage (<?= count($reels) ?>)</span>
        </a>
    </div>

    <?php if ($activeTab === 'youtube'): ?>
    <!-- =========================================================================
        1. ADD NEW YOUTUBE VIDEO FORM
        ========================================================================= -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-5">
            <div>
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Add Electronic Media Video</h2>
                <p class="text-xs text-slate-500 mt-0.5">Paste any YouTube, YouTube Shorts, or Instagram Reel URL — ID &amp; preview are extracted automatically.</p>
            </div>
        </div>

        <form method="POST" action="/admin/videos" onsubmit="return validateCreateYoutubeForm(this)" class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

            <div class="lg:col-span-8 space-y-4">
                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1">
                        Video URL (YouTube or Instagram Reel) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="youtube_url"
                        id="createYoutubeUrl"
                        required
                        oninput="updateLiveYoutubePreview(this.value, 'create')"
                        placeholder="https://youtu.be/... or https://youtube.com/shorts/... or https://www.instagram.com/reel/..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                    <p id="createYoutubeStatus" class="mt-1.5 text-[11px] font-semibold hidden"></p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 uppercase mb-1">
                            Video Title <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="title"
                            required
                            placeholder="e.g., TV9 Coverage of London World Record Tour"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 uppercase mb-1">
                            Display Section (News / Gallery)
                        </label>
                        <select
                            name="scope"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                            <option value="NATIONAL">National News — Electronic Media</option>
                            <option value="INTERNATIONAL">International News — Electronic Media</option>
                            <option value="GALLERY">Video Gallery Only</option>
                            <option value="TESTIMONIAL">Testimonial Video — Homepage</option>
                            <option value="ALL">All Sections (National, International &amp; Gallery)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1">
                        Video Description
                    </label>
                    <textarea
                        name="description"
                        rows="3"
                        placeholder="Add context about the news broadcast, channel name, festival, or performance..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    ></textarea>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                    <div class="flex items-center gap-5">
                        <div>
                            <label class="block font-semibold text-slate-700 uppercase mb-1">Sort Order</label>
                            <input
                                type="number"
                                name="sort_order"
                                min="0"
                                value="<?= count($videos) + 1 ?>"
                                class="w-24 px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            >
                        </div>
                        <label class="inline-flex items-center gap-2 cursor-pointer pt-5">
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-indigo-600 rounded border-slate-300">
                            <span class="font-semibold text-slate-700">Published / Visible on Website</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors cursor-pointer"
                    >
                        <span>Save Video</span>
                    </button>
                </div>
            </div>

            <!-- Live Auto-Generated Thumbnail Preview -->
            <div class="lg:col-span-4 bg-slate-50 rounded-2xl border border-slate-200/80 p-4 flex flex-col justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">
                        Auto-Generated Thumbnail Preview
                    </p>
                    <div class="aspect-video rounded-xl overflow-hidden bg-slate-200 border border-slate-300 flex items-center justify-center relative">
                        <img id="createThumbImg" src="" alt="Preview" class="hidden w-full h-full object-cover">
                        <div id="createThumbPlaceholder" class="text-center p-4 text-slate-400">
                            <p class="text-[11px] font-medium">Paste a YouTube URL to preview its auto-generated thumbnail</p>
                        </div>
                    </div>
                </div>
                <p class="mt-3 text-[11px] text-slate-500">
                    Videos added under <strong>National</strong> or <strong>International</strong> appear under <strong>News &rarr; Electronic Media</strong>; <strong>Testimonial Video</strong> appears on the <strong>Homepage</strong> below Instagram Reels.
                </p>
            </div>
        </form>
    </div>

    <!-- Scope Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="/admin/videos" class="px-3.5 py-1.5 rounded-lg font-semibold <?= $scopeFilter === '' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">All (<?= count($videos) ?>)</a>
            <a href="/admin/videos?scope=NATIONAL" class="px-3.5 py-1.5 rounded-lg font-semibold <?= $scopeFilter === 'NATIONAL' ? 'bg-pink-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">National Electronic Media</a>
            <a href="/admin/videos?scope=INTERNATIONAL" class="px-3.5 py-1.5 rounded-lg font-semibold <?= $scopeFilter === 'INTERNATIONAL' ? 'bg-cyan-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">International Electronic Media</a>
            <a href="/admin/videos?scope=GALLERY" class="px-3.5 py-1.5 rounded-lg font-semibold <?= $scopeFilter === 'GALLERY' ? 'bg-purple-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">Video Gallery</a>
            <a href="/admin/videos?scope=TESTIMONIAL" class="px-3.5 py-1.5 rounded-lg font-semibold <?= $scopeFilter === 'TESTIMONIAL' ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">Testimonial Videos</a>
        </div>
        <span class="text-xs text-slate-500">Showing <strong><?= count($videos) ?></strong> videos</span>
    </div>

    <!-- Saved YouTube Videos Grid -->
    <?php if (empty($videos)): ?>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-14 text-center text-slate-400 text-xs">
            <p class="font-semibold text-slate-700 text-sm mb-1">No YouTube videos added yet</p>
            <p>Paste a YouTube link in the form above and click <strong>Save Video</strong>.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($videos as $v):
                $sMeta = $scopeMeta[$v['scope'] ?? 'NATIONAL'] ?? $scopeMeta['NATIONAL'];
                $thumb = !empty($v['thumbnail_url']) ? $v['thumbnail_url'] : "https://img.youtube.com/vi/{$v['youtube_video_id']}/hqdefault.jpg";
            ?>
                <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div
                            onclick="openAdminVideoPreview('<?= htmlspecialchars($v['youtube_video_id'], ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars(addslashes($v['title']), ENT_QUOTES, 'UTF-8') ?>')"
                            class="aspect-video bg-slate-900 relative overflow-hidden cursor-pointer group"
                        >
                            <img src="<?= htmlspecialchars($thumb, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($v['title'], ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-slate-950/35 group-hover:bg-slate-950/50 transition-colors flex items-center justify-center">
                                <div class="w-12 h-12 rounded-full bg-red-600 text-white flex items-center justify-center shadow-xl">
                                    ▶
                                </div>
                            </div>
                            <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded bg-slate-950/80 text-white font-mono text-[10px]">
                                ID: <?= htmlspecialchars($v['youtube_video_id'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>

                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border <?= $sMeta['class'] ?>">
                                    <?= htmlspecialchars($sMeta['label'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= !empty($v['is_active']) ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                    <?= !empty($v['is_active']) ? 'Published' : 'Hidden' ?>
                                </span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2">
                                <?= htmlspecialchars($v['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>
                            <?php if (!empty($v['description'])): ?>
                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                    <?= htmlspecialchars($v['description'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-xs">
                        <a href="<?= htmlspecialchars($v['youtube_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer" class="text-slate-500 hover:text-slate-900 font-medium">
                            Open Link ↗
                        </a>
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                onclick='openEditVideoModal(<?= json_encode($v, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>)'
                                class="px-3 py-1.5 rounded-lg text-slate-700 hover:text-indigo-600 hover:bg-white border border-slate-200 font-semibold cursor-pointer"
                            >
                                Edit
                            </button>
                            <form method="POST" action="/admin/videos/<?= (int)$v['id'] ?>/delete" onsubmit="return confirm('Delete this video permanently?');" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-red-600 hover:bg-red-50 border border-red-200 font-semibold cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php else: ?>
    <!-- =========================================================================
        TAB 2: INSTAGRAM REELS (HOMEPAGE)
        ========================================================================= -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
        <div class="border-b border-slate-100 pb-4 mb-5">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Add Instagram / Vertical Reel for Homepage</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Upload an <strong>MP4/WebM Reel video</strong> (always plays directly in website) OR paste an <strong>Instagram Reel URL</strong> / <strong>YouTube Shorts URL</strong>.
            </p>
        </div>

        <form method="POST" action="/admin/videos/reels" enctype="multipart/form-data" onsubmit="return validateCreateReelForm(this)" class="space-y-4 text-xs">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1">
                        Instagram Reel URL or YouTube Shorts Link
                    </label>
                    <input
                        type="text"
                        name="reel_url"
                        id="createReelUrl"
                        oninput="updateLiveReelPreview(this.value)"
                        placeholder="https://www.instagram.com/reel/... or https://youtube.com/shorts/..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-pink-500"
                    >
                    <p id="createReelStatus" class="mt-1.5 text-[11px] font-semibold hidden"></p>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1">
                        Or Upload Reel Video File (MP4 / WebM — Max 50MB)
                    </label>
                    <input
                        type="file"
                        name="reel_video_file"
                        id="createReelFile"
                        accept="video/mp4,video/webm,video/quicktime"
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-slate-50 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-pink-600 file:text-white file:font-semibold hover:file:bg-pink-700 cursor-pointer"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1">
                        Reel Title <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="title"
                        required
                        placeholder="e.g., Garba Practice Highlights — Nikol Studio"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-pink-500"
                    >
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1">Short Caption (Optional)</label>
                    <input
                        type="text"
                        name="caption"
                        placeholder="Optional caption shown below the reel..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-pink-500"
                    >
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                <div class="flex items-center gap-5">
                    <div>
                        <label class="block font-semibold text-slate-700 uppercase mb-1">Sort Order</label>
                        <input type="number" name="sort_order" min="0" value="<?= count($reels) + 1 ?>" class="w-24 px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <label class="inline-flex items-center gap-2 cursor-pointer pt-5">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-pink-600 rounded border-slate-300">
                        <span class="font-semibold text-slate-700">Show on Homepage</span>
                    </label>
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-pink-600 to-purple-600 hover:opacity-95 shadow-sm cursor-pointer">
                    + Save Instagram Reel
                </button>
            </div>
        </form>
    </div>

    <?php if (empty($reels)): ?>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-14 text-center text-slate-400 text-xs">
            <p class="font-semibold text-slate-700 text-sm mb-1">No Instagram Reels added yet</p>
            <p>Add your academy Instagram Reel links above to showcase live reels on the Homepage above Reviews.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($reels as $r):
                $mType = $r['media_type'] ?? 'INSTAGRAM';
                $rUrl = $r['reel_url'] ?? '';
                $vUrl = $r['video_url'] ?? '';
                $sCode = $r['shortcode'] ?? '';
            ?>
                <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="min-h-[420px] bg-slate-100 border-b border-slate-100 overflow-y-auto flex items-center justify-center">
                            <?php if ($mType === 'VIDEO_FILE' && !empty($vUrl)): ?>
                                <video src="<?= htmlspecialchars($vUrl, ENT_QUOTES, 'UTF-8') ?>" controls playsinline preload="metadata" class="w-full aspect-[9/16] object-cover bg-black"></video>
                            <?php elseif ($mType === 'YOUTUBE_SHORT' && !empty($sCode)): ?>
                                <iframe
                                    src="https://www.youtube.com/embed/<?= htmlspecialchars($sCode, ENT_QUOTES, 'UTF-8') ?>?rel=0"
                                    title="<?= htmlspecialchars($r['title'], ENT_QUOTES, 'UTF-8') ?>"
                                    class="w-full aspect-[9/16] border-0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                ></iframe>
                            <?php else: ?>
                                <div class="w-full p-2">
                                    <blockquote
                                        class="instagram-media"
                                        data-instgrm-permalink="https://www.instagram.com/reel/<?= htmlspecialchars($sCode, ENT_QUOTES, 'UTF-8') ?>/"
                                        data-instgrm-version="14"
                                        style="margin:0 auto; width:100%; min-width:100%; max-width:100%;"
                                    ></blockquote>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-4 space-y-1.5">
                            <div class="flex items-center justify-between text-[10px]">
                                <span class="font-mono text-pink-600 bg-pink-50 px-2 py-0.5 rounded font-bold">
                                    <?= htmlspecialchars($mType === 'VIDEO_FILE' ? 'MP4 VIDEO' : ($mType === 'YOUTUBE_SHORT' ? 'YT SHORT' : '/' . $sCode), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span class="px-2 py-0.5 rounded-full font-bold <?= !empty($r['is_active']) ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                    <?= !empty($r['is_active']) ? 'Visible' : 'Hidden' ?>
                                </span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm line-clamp-1"><?= htmlspecialchars($r['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <?php if (!empty($r['caption'])): ?>
                                <p class="text-xs text-slate-500 line-clamp-2"><?= htmlspecialchars($r['caption'], ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-xs">
                        <a href="<?= htmlspecialchars($vUrl ?: $rUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer" class="text-pink-600 hover:underline font-medium">Open ↗</a>
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                onclick='openEditReelModal(<?= json_encode($r, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>)'
                                class="px-2.5 py-1 rounded-lg border border-slate-200 text-slate-700 hover:text-indigo-600 font-semibold cursor-pointer"
                            >Edit</button>
                            <form method="POST" action="/admin/videos/reels/<?= (int)$r['id'] ?>/delete" onsubmit="return confirm('Delete this Instagram Reel?');" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="px-2.5 py-1 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 font-semibold cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<!-- YouTube Video Preview Modal -->
<div id="adminVideoPreviewModal" class="hidden fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-4" onclick="closeAdminVideoPreview()">
    <div onclick="event.stopPropagation()" class="w-full max-w-4xl bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-800">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800 text-white">
            <h3 id="adminVideoPreviewTitle" class="font-bold text-base"></h3>
            <button type="button" onclick="closeAdminVideoPreview()" class="p-2 rounded-full bg-white/10 hover:bg-white/20 text-white cursor-pointer">✕</button>
        </div>
        <div class="aspect-video w-full bg-black">
            <iframe id="adminVideoPreviewIframe" src="" class="w-full h-full border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>
</div>

<!-- Edit YouTube Video Modal -->
<div id="editVideoModal" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="font-bold text-slate-900 text-base">Edit YouTube Video</h3>
            <button type="button" onclick="document.getElementById('editVideoModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 cursor-pointer">✕</button>
        </div>
        <form id="editVideoForm" method="POST" action="" class="space-y-4 text-xs">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <div>
                <label class="block font-semibold text-slate-700 uppercase mb-1">YouTube Video URL</label>
                <input type="text" name="youtube_url" id="editYoutubeUrl" required oninput="updateLiveYoutubePreview(this.value, 'edit')" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                <p id="editYoutubeStatus" class="mt-1 text-[11px] font-semibold hidden"></p>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase mb-1">Video Title</label>
                <input type="text" name="title" id="editVideoTitle" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase mb-1">Display Section</label>
                <select name="scope" id="editVideoScope" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="NATIONAL">National News — Electronic Media</option>
                    <option value="INTERNATIONAL">International News — Electronic Media</option>
                    <option value="GALLERY">Video Gallery Only</option>
                    <option value="TESTIMONIAL">Testimonial Video — Homepage</option>
                    <option value="ALL">All Sections</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase mb-1">Description</label>
                <textarea name="description" id="editVideoDesc" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm"></textarea>
            </div>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1">Sort Order</label>
                    <input type="number" name="sort_order" id="editVideoSort" class="w-24 px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer pt-4">
                    <input type="checkbox" name="is_active" id="editVideoActive" value="1" class="w-4 h-4 text-indigo-600 rounded border-slate-300">
                    <span class="font-semibold text-slate-700">Published</span>
                </label>
            </div>
            <div class="pt-3 flex justify-end gap-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('editVideoModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 cursor-pointer">Update Video</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Instagram Reel Modal -->
<div id="editReelModal" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="font-bold text-slate-900 text-base">Edit Instagram Reel</h3>
            <button type="button" onclick="document.getElementById('editReelModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 cursor-pointer">✕</button>
        </div>
        <form id="editReelForm" method="POST" action="" enctype="multipart/form-data" class="space-y-4 text-xs">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <div>
                <label class="block font-semibold text-slate-700 uppercase mb-1">Instagram Reel URL / YouTube Shorts / MP4 Path</label>
                <input type="text" name="reel_url" id="editReelUrl" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase mb-1">Or Replace with MP4/WebM Video File</label>
                <input type="file" name="reel_video_file" accept="video/mp4,video/webm,video/quicktime" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-slate-50">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase mb-1">Reel Title</label>
                <input type="text" name="title" id="editReelTitle" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 uppercase mb-1">Caption</label>
                <input type="text" name="caption" id="editReelCaption" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1">Sort Order</label>
                    <input type="number" name="sort_order" id="editReelSort" class="w-24 px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer pt-4">
                    <input type="checkbox" name="is_active" id="editReelActive" value="1" class="w-4 h-4 text-pink-600 rounded border-slate-300">
                    <span class="font-semibold text-slate-700">Show on Homepage</span>
                </label>
            </div>
            <div class="pt-3 flex justify-end gap-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('editReelModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-pink-600 text-white font-bold hover:bg-pink-700 cursor-pointer">Update Reel</button>
            </div>
        </form>
    </div>
</div>

<script>
function extractYouTubeIdClient(raw) {
    if (!raw || !raw.trim()) return null;
    try {
        var val = /^https?:\/\//i.test(raw.trim()) ? raw.trim() : 'https://' + raw.trim();
        var u = new URL(val);
        var host = u.hostname.toLowerCase();
        var allowed = ['youtu.be','www.youtu.be','youtube.com','www.youtube.com','m.youtube.com','youtube-nocookie.com','www.youtube-nocookie.com'];
        if (allowed.indexOf(host) === -1) return null;
        var vid = null;
        if (host.endsWith('youtu.be')) {
            vid = u.pathname.split('/').filter(Boolean)[0] || null;
        } else if (u.searchParams.get('v')) {
            vid = u.searchParams.get('v');
        } else {
            var segs = u.pathname.split('/').filter(Boolean);
            if (segs.length >= 2 && ['shorts','embed','live','v'].indexOf(segs[0]) !== -1) {
                vid = segs[1];
            }
        }
        return (vid && /^[a-zA-Z0-9_-]{11}$/.test(vid)) ? vid : null;
    } catch (e) {
        return null;
    }
}

function updateLiveYoutubePreview(val, mode) {
    var statusEl = document.getElementById(mode + 'YoutubeStatus');
    var vid = extractYouTubeIdClient(val);
    var igCode = extractInstagramShortcodeClient(val);
    if (statusEl) {
        if (!val.trim()) {
            statusEl.classList.add('hidden');
        } else if (vid) {
            statusEl.className = 'mt-1.5 text-[11px] font-semibold text-emerald-700';
            statusEl.textContent = 'Valid YouTube URL • Video ID: ' + vid;
        } else if (igCode) {
            statusEl.className = 'mt-1.5 text-[11px] font-semibold text-fuchsia-700';
            statusEl.textContent = 'Valid Instagram Reel URL • Shortcode: ' + igCode;
        } else {
            statusEl.className = 'mt-1.5 text-[11px] font-semibold text-red-600';
            statusEl.textContent = 'Invalid URL (use youtube.com/watch?v=..., youtu.be/..., /shorts/..., or instagram.com/reel/...)';
        }
    }
    if (mode === 'create') {
        var img = document.getElementById('createThumbImg');
        var ph = document.getElementById('createThumbPlaceholder');
        if (vid && img && ph) {
            img.src = 'https://img.youtube.com/vi/' + vid + '/hqdefault.jpg';
            img.classList.remove('hidden');
            ph.classList.add('hidden');
        } else if (igCode && img && ph) {
            img.src = '/internatimg/Romania%202026/DSC03173.jpg.jpeg';
            img.classList.remove('hidden');
            ph.classList.add('hidden');
        } else if (img && ph) {
            img.src = '';
            img.classList.add('hidden');
            ph.classList.remove('hidden');
        }
    }
}

function validateCreateYoutubeForm(form) {
    var vid = extractYouTubeIdClient(form.youtube_url.value);
    var igCode = extractInstagramShortcodeClient(form.youtube_url.value);
    if (!vid && !igCode) {
        alert('Please enter a valid YouTube or Instagram Reel URL before saving.');
        return false;
    }
    return true;
}

function extractInstagramShortcodeClient(raw) {
    if (!raw || !raw.trim()) return null;
    try {
        var val = /^https?:\/\//i.test(raw.trim()) ? raw.trim() : 'https://' + raw.trim();
        var u = new URL(val);
        var host = u.hostname.toLowerCase();
        if (['instagram.com','www.instagram.com','m.instagram.com'].indexOf(host) === -1) return null;
        var m = u.pathname.match(/^\/(?:[A-Za-z0-9._]+\/)?(reel|reels|p|tv)\/([A-Za-z0-9_-]+)/);
        return m ? m[2] : null;
    } catch (e) {
        return null;
    }
}

function updateLiveReelPreview(val) {
    var el = document.getElementById('createReelStatus');
    if (!el) return;
    if (!val.trim()) { el.classList.add('hidden'); return; }
    var code = extractInstagramShortcodeClient(val);
    var yt = extractYouTubeIdClient(val);
    if (code) {
        el.className = 'mt-1.5 text-[11px] font-semibold text-emerald-700';
        el.textContent = 'Valid Instagram Reel URL • Shortcode: ' + code;
    } else if (yt) {
        el.className = 'mt-1.5 text-[11px] font-semibold text-emerald-700';
        el.textContent = 'Valid YouTube Shorts URL • Video ID: ' + yt;
    } else if (/\.(mp4|webm|mov)(\?.*)?$/i.test(val.trim())) {
        el.className = 'mt-1.5 text-[11px] font-semibold text-emerald-700';
        el.textContent = 'Valid Direct Video URL';
    } else {
        el.className = 'mt-1.5 text-[11px] font-semibold text-red-600';
        el.textContent = 'Paste an Instagram Reel URL, YouTube Shorts URL, or upload an MP4 file on the right.';
    }
}

function validateCreateReelForm(form) {
    var fileInput = document.getElementById('createReelFile');
    var hasFile = fileInput && fileInput.files && fileInput.files.length > 0;
    var urlVal = (form.reel_url.value || '').trim();
    if (hasFile) return true;
    if (!urlVal) {
        alert('Please paste a Reel URL or select an MP4 video file.');
        return false;
    }
    if (!extractInstagramShortcodeClient(urlVal) && !extractYouTubeIdClient(urlVal) && !/\.(mp4|webm|mov)(\?.*)?$/i.test(urlVal)) {
        alert('Please enter a valid Instagram Reel URL, YouTube Shorts URL, or upload an MP4 file.');
        return false;
    }
    return true;
}

function openAdminVideoPreview(videoId, title) {
    var modal = document.getElementById('adminVideoPreviewModal');
    var iframe = document.getElementById('adminVideoPreviewIframe');
    var h3 = document.getElementById('adminVideoPreviewTitle');
    if (modal && iframe) {
        if (String(videoId).indexOf('ig:') === 0) {
            iframe.src = 'https://www.instagram.com/reel/' + encodeURIComponent(String(videoId).slice(3)) + '/embed/captioned/';
        } else {
            iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(videoId) + '?autoplay=1&rel=0';
        }
        if (h3) h3.textContent = title || 'Video Preview';
        modal.classList.remove('hidden');
    }
}

function closeAdminVideoPreview() {
    var modal = document.getElementById('adminVideoPreviewModal');
    var iframe = document.getElementById('adminVideoPreviewIframe');
    if (iframe) iframe.src = '';
    if (modal) modal.classList.add('hidden');
}

function openEditVideoModal(v) {
    document.getElementById('editVideoForm').action = '/admin/videos/' + v.id + '/update';
    document.getElementById('editYoutubeUrl').value = v.youtube_url || '';
    document.getElementById('editVideoTitle').value = v.title || '';
    document.getElementById('editVideoScope').value = v.scope || 'NATIONAL';
    document.getElementById('editVideoDesc').value = v.description || '';
    document.getElementById('editVideoSort').value = v.sort_order || 0;
    document.getElementById('editVideoActive').checked = Number(v.is_active) === 1;
    updateLiveYoutubePreview(v.youtube_url || '', 'edit');
    document.getElementById('editVideoModal').classList.remove('hidden');
}

function openEditReelModal(r) {
    document.getElementById('editReelForm').action = '/admin/videos/reels/' + r.id + '/update';
    document.getElementById('editReelUrl').value = r.reel_url || '';
    document.getElementById('editReelTitle').value = r.title || '';
    document.getElementById('editReelCaption').value = r.caption || '';
    document.getElementById('editReelSort').value = r.sort_order || 0;
    document.getElementById('editReelActive').checked = Number(r.is_active) === 1;
    document.getElementById('editReelModal').classList.remove('hidden');
}
</script>
<script async src="https://www.instagram.com/embed.js" onload="if(window.instgrm&&window.instgrm.Embeds){window.instgrm.Embeds.process();}"></script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
