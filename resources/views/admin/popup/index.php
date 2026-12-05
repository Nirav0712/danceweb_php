<?php ob_start();
$popup = $popup ?? ['is_active' => false, 'image_url' => '', 'title' => '', 'link_url' => '', 'delay_ms' => 2000];
$delaySeconds = (int)round(($popup['delay_ms'] ?? 2000) / 1000);
?>
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Startup Image Popup</h1>
            <p class="text-xs text-slate-500 mt-1">
                Manage the welcome image popup shown automatically <strong>2 seconds</strong> after opening the website.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1.5 rounded-full text-xs font-bold border <?= !empty($popup['is_active']) && !empty($popup['image_url']) ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                <?= !empty($popup['is_active']) && !empty($popup['image_url']) ? "Active ({$delaySeconds}s Delay)" : 'Disabled' ?>
            </span>
            <a href="/" target="_blank" class="px-3.5 py-2 border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-colors">
                <span>View Website ↗</span>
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

    <!-- Configuration Form & Live Preview -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-3 mb-5">
                Popup Image &amp; Timing Settings
            </h2>

            <form method="POST" action="/admin/popup" enctype="multipart/form-data" class="space-y-5 text-xs">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

                <label class="flex items-center gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" <?= !empty($popup['is_active']) ? 'checked' : '' ?> class="w-4 h-4 text-indigo-600 rounded border-slate-300">
                    <div>
                        <span class="block font-bold text-slate-900 text-sm">Enable Startup Popup on Website</span>
                        <span class="block text-[11px] text-slate-500">When checked, visitors see this image popup after the configured delay.</span>
                    </div>
                </label>

                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1.5">
                        Upload Popup Image (JPG / PNG / WebP — Max 5MB)
                    </label>
                    <input
                        type="file"
                        name="popup_image"
                        id="popupFileInput"
                        accept="image/*"
                        onchange="previewPopupFile(this)"
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-slate-50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white file:font-semibold hover:file:bg-indigo-700 cursor-pointer"
                    >
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1.5">
                        Or Image URL Path
                    </label>
                    <div class="flex gap-2">
                        <input
                            type="text"
                            name="image_url"
                            id="popupUrlInput"
                            value="<?= htmlspecialchars($popup['image_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            oninput="previewPopupUrl(this.value)"
                            placeholder="/uploads/popup/... or https://..."
                            class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>
                    <?php if (!empty($popup['image_url'])): ?>
                        <label class="inline-flex items-center gap-2 mt-2 text-rose-600 font-semibold cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-rose-300">
                            <span>Remove current image</span>
                        </label>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 uppercase mb-1.5">
                            Popup Delay (Seconds)
                        </label>
                        <input
                            type="number"
                            name="delay_seconds"
                            min="0"
                            max="15"
                            value="<?= $delaySeconds ?>"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                        <p class="text-[11px] text-slate-400 mt-1">Default: 2 seconds after page load.</p>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 uppercase mb-1.5">
                            Optional Caption / Title
                        </label>
                        <input
                            type="text"
                            name="title"
                            value="<?= htmlspecialchars($popup['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="e.g., Admissions Open 2026"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 uppercase mb-1.5">
                        Optional Click Link URL
                    </label>
                    <input
                        type="text"
                        name="link_url"
                        value="<?= htmlspecialchars($popup['link_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="e.g., /contact or https://..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                    <p class="text-[11px] text-slate-400 mt-1">Leave blank if the popup should just display the image.</p>
                </div>

                <div class="pt-2 flex justify-end">
                    <button
                        type="submit"
                        class="px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors cursor-pointer"
                    >
                        Save Popup Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- Live Preview Panel -->
        <div class="lg:col-span-5 bg-slate-900 rounded-2xl border border-slate-800 p-6 text-white flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-300">Live Popup Preview</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-[10px] font-semibold text-amber-300">Appears after <?= $delaySeconds ?>s</span>
                </div>

                <div class="relative rounded-2xl overflow-hidden bg-slate-950 border border-white/15 shadow-2xl min-h-[240px] flex items-center justify-center">
                    <span class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/70 text-white flex items-center justify-center text-xs font-bold border border-white/20">✕</span>
                    <img
                        id="popupPreviewImg"
                        src="<?= htmlspecialchars($popup['image_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        alt="Popup Preview"
                        class="<?= !empty($popup['image_url']) ? '' : 'hidden' ?> max-h-[340px] w-full object-contain"
                    >
                    <div id="popupPreviewEmpty" class="<?= !empty($popup['image_url']) ? 'hidden' : '' ?> text-center p-8 text-slate-400 text-xs">
                        Upload or paste an image URL on the left to preview the startup popup.
                    </div>
                </div>
            </div>

            <p class="mt-4 text-[11px] text-slate-400 leading-relaxed">
                When enabled, visitors will see this modal <strong><?= $delaySeconds ?> seconds</strong> after opening the website, with a one-click <strong>✕</strong> close button (remembers dismissal during their visit).
            </p>
        </div>
    </div>
</div>

<script>
function previewPopupFile(input) {
    if (!input.files || !input.files[0]) return;
    var reader = new FileReader();
    reader.onload = function (e) {
        var img = document.getElementById('popupPreviewImg');
        var empty = document.getElementById('popupPreviewEmpty');
        if (img && empty) {
            img.src = e.target.result;
            img.classList.remove('hidden');
            empty.classList.add('hidden');
        }
    };
    reader.readAsDataURL(input.files[0]);
}

function previewPopupUrl(val) {
    var img = document.getElementById('popupPreviewImg');
    var empty = document.getElementById('popupPreviewEmpty');
    if (!img || !empty) return;
    var clean = (val || '').trim();
    if (clean) {
        img.src = clean;
        img.classList.remove('hidden');
        empty.classList.add('hidden');
    } else {
        img.src = '';
        img.classList.add('hidden');
        empty.classList.remove('hidden');
    }
}
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
