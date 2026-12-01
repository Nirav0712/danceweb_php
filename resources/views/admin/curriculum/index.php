<?php ob_start(); ?>
<div class="space-y-6">
    <!-- Top Header & Quick Actions -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-pink-50 text-pink-700 border border-pink-200">
                    Homepage Section 02 • Setup
                </span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                Programs &amp; Curriculum Setup (All <?= count($disciplines) ?> Tabs)
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Edit or add Homepage discipline tabs (Service, Dance, Gymnastics, Drama Speaking, Modeling, Drawing, Spiritual) and their showcase modules.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="/admin/dance-categories" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                Dance Genres
            </a>
            <a href="/admin/dance-forms" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                Dance Forms
            </a>
            <a href="/#curriculum-disciplines" target="_blank" class="px-3.5 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                Live Preview ↗
            </a>
            <button
                type="button"
                onclick="document.getElementById('createDisciplineModal').classList.remove('hidden')"
                class="px-4 py-2 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 hover:opacity-95 text-white text-xs font-bold shadow-sm cursor-pointer"
            >
                + Add New Program Tab
            </button>
        </div>
    </div>

    <?php if (!empty($flash_success)): ?>
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold rounded-xl">
            <?= htmlspecialchars($flash_success, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($flash_error)): ?>
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold rounded-xl">
            <?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <!-- Program Selector Pills (Shows ALL 7+ Programs: SERVICE, DANCE, GYMNASTICS, DRAMA SPEAKING, MODELING, DRAWING, SPIRITUAL...) -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">
            Select a Program Tab to Edit Content, Image &amp; Modules:
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <?php foreach ($disciplines as $d):
                $isCurrent = $activeDiscipline && ((int)$activeDiscipline['id'] === (int)$d['id']);
            ?>
                <a
                    href="/admin/curriculum?tab=<?= urlencode($d['slug']) ?>"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-extrabold tracking-wide transition-all <?= $isCurrent
                        ? 'bg-gradient-to-r ' . htmlspecialchars($d['active_bg'], ENT_QUOTES, 'UTF-8') . ' text-white shadow-md scale-105 ring-2 ring-offset-1 ring-pink-300'
                        : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200' ?>"
                >
                    <span><?= htmlspecialchars($d['tab_label'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] <?= $isCurrent ? 'bg-white/25 text-white' : 'bg-white text-slate-500' ?>">
                        <?= count($d['modules'] ?? []) ?>
                    </span>
                    <?php if (empty($d['is_active'])): ?>
                        <span class="text-[10px] opacity-75">(Hidden)</span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($activeDiscipline): ?>
    <!-- Selected Program Editor -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="h-2 w-full bg-gradient-to-r <?= htmlspecialchars($activeDiscipline['active_bg'], ENT_QUOTES, 'UTF-8') ?>"></div>

        <div class="p-6 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">
                        Edit Tab: <?= htmlspecialchars($activeDiscipline['tab_label'], ENT_QUOTES, 'UTF-8') ?>
                        <span class="ml-2 text-[11px] font-mono text-slate-400">(slug: <?= htmlspecialchars($activeDiscipline['slug'], ENT_QUOTES, 'UTF-8') ?>)</span>
                    </h2>
                    <p class="text-xs text-slate-500">Changes saved here update the public homepage tab immediately.</p>
                </div>
                <?php if (count($disciplines) > 1): ?>
                    <form method="POST" action="/admin/curriculum/<?= (int)$activeDiscipline['id'] ?>/delete" onsubmit="return confirm('Delete entire tab <?= htmlspecialchars(addslashes($activeDiscipline['tab_label']), ENT_QUOTES, 'UTF-8') ?> and its modules?');">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="px-3.5 py-1.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold cursor-pointer">
                            Delete Tab
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <form method="POST" action="/admin/curriculum/<?= (int)$activeDiscipline['id'] ?>/update" enctype="multipart/form-data" class="space-y-5 text-xs">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Pill Button Label *</label>
                        <input type="text" name="tab_label" required value="<?= htmlspecialchars($activeDiscipline['tab_label'], ENT_QUOTES, 'UTF-8') ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Main Section Title *</label>
                        <input type="text" name="title" required value="<?= htmlspecialchars($activeDiscipline['title'], ENT_QUOTES, 'UTF-8') ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">Color Theme Preset</label>
                        <select name="theme_key" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                            <?php foreach ($themePresets as $tKey => $tInfo): ?>
                                <option value="<?= htmlspecialchars($tKey, ENT_QUOTES, 'UTF-8') ?>" <?= ($activeDiscipline['theme_key'] === $tKey) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($tInfo['label'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
                    <div class="lg:col-span-2 space-y-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase mb-1">
                                Description Paragraphs
                                <span class="text-[10px] text-slate-400 font-normal normal-case">(Separate multiple paragraphs with a blank line)</span>
                            </label>
                            <textarea name="paragraphs" rows="7" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm leading-relaxed"><?= htmlspecialchars($activeDiscipline['paragraphs'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-slate-700 uppercase mb-1">Modules Grid Heading</label>
                                <input type="text" name="sub_items_header" value="<?= htmlspecialchars($activeDiscipline['sub_items_header'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 uppercase mb-1">CTA Button Text</label>
                                <input type="text" name="cta_text" value="<?= htmlspecialchars($activeDiscipline['cta_text'] ?? 'Enroll for Free Trial Session', ENT_QUOTES, 'UTF-8') ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-3">
                        <label class="block font-bold text-slate-700 uppercase">Featured Right-Side Photo</label>
                        <div class="aspect-video rounded-xl overflow-hidden bg-slate-200 border border-slate-200">
                            <img src="<?= htmlspecialchars($activeDiscipline['hero_image_url'] ?: '/assets/gallery/1.jpg', ENT_QUOTES, 'UTF-8') ?>" alt="" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Upload New Image</label>
                            <input type="file" name="hero_image_file" accept="image/*" class="w-full text-[11px] text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-pink-50 file:text-pink-700 file:font-bold">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Or Image URL</label>
                            <input type="text" name="hero_image_url" value="<?= htmlspecialchars($activeDiscipline['hero_image_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono">
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-slate-100">
                    <div class="flex flex-wrap items-center gap-6">
                        <div class="flex items-center gap-2">
                            <label class="font-bold text-slate-700 uppercase">Sort Order</label>
                            <input type="number" name="sort_order" min="0" value="<?= (int)$activeDiscipline['sort_order'] ?>" class="w-20 px-3 py-1.5 rounded-xl border border-slate-300 text-sm">
                        </div>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" <?= !empty($activeDiscipline['is_active']) ? 'checked' : '' ?> class="w-4 h-4 text-pink-600 rounded border-slate-300">
                            <span class="font-semibold text-slate-700">Visible on Homepage</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_default" value="1" <?= !empty($activeDiscipline['is_default']) ? 'checked' : '' ?> class="w-4 h-4 text-indigo-600 rounded border-slate-300">
                            <span class="font-semibold text-slate-700">Default Active Tab</span>
                        </label>
                    </div>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-bold shadow-sm cursor-pointer">
                        Save Changes to <?= htmlspecialchars($activeDiscipline['tab_label'], ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sub-Modules Setup & Showcase Cards for Selected Program -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">
                    <?= htmlspecialchars($activeDiscipline['tab_label'], ENT_QUOTES, 'UTF-8') ?> — Showcase Modules (<?= count($activeDiscipline['modules'] ?? []) ?>)
                </h3>
                <p class="text-xs text-slate-500">These cards appear in the bottom grid when visitors click the <?= htmlspecialchars($activeDiscipline['tab_label'], ENT_QUOTES, 'UTF-8') ?> tab.</p>
            </div>
        </div>

        <!-- Add New Module Inline Form -->
        <form method="POST" action="/admin/curriculum/<?= (int)$activeDiscipline['id'] ?>/modules" enctype="multipart/form-data" class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-4 text-xs">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <div class="font-bold text-slate-800 uppercase tracking-wide">+ Add New Module Card under <?= htmlspecialchars($activeDiscipline['tab_label'], ENT_QUOTES, 'UTF-8') ?></div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Module Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Basic Tumbling" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-600 mb-1">Short Description</label>
                    <input type="text" name="detail" placeholder="Short summary shown on the card..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm">
                </div>
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" min="0" value="<?= count($activeDiscipline['modules'] ?? []) + 1 ?>" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Upload Image (Optional)</label>
                    <input type="file" name="image_file" accept="image/*" class="w-full text-[11px] text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-bold">
                </div>
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Or Image URL</label>
                    <input type="text" name="image_url" placeholder="/assets/gallery/1.jpg" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-mono">
                </div>
                <div class="flex items-center justify-between gap-3">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-indigo-600 rounded border-slate-300">
                        <span class="font-semibold text-slate-700">Visible</span>
                    </label>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs cursor-pointer">
                        + Add Module
                    </button>
                </div>
            </div>
        </form>

        <!-- Existing Modules Grid -->
        <?php if (empty($activeDiscipline['modules'])): ?>
            <div class="text-center py-10 text-xs text-slate-400">
                No modules added for this tab yet. Add one using the form above.
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($activeDiscipline['modules'] as $mod): ?>
                    <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white flex flex-col justify-between shadow-2xs">
                        <div class="flex gap-3.5 p-3.5">
                            <img src="<?= htmlspecialchars($mod['image_url'] ?: '/assets/gallery/1.jpg', ENT_QUOTES, 'UTF-8') ?>" alt="" class="w-20 h-20 rounded-xl object-cover bg-slate-100 shrink-0 border border-slate-200">
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-mono text-slate-400">#<?= (int)$mod['sort_order'] ?></span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= !empty($mod['is_active']) ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                        <?= !empty($mod['is_active']) ? 'Visible' : 'Hidden' ?>
                                    </span>
                                </div>
                                <h4 class="font-bold text-slate-900 text-sm line-clamp-1"><?= htmlspecialchars($mod['name'], ENT_QUOTES, 'UTF-8') ?></h4>
                                <p class="text-xs text-slate-500 line-clamp-2"><?= htmlspecialchars($mod['detail'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>
                        <div class="px-3.5 py-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2 text-xs">
                            <button
                                type="button"
                                onclick='openEditModuleModal(<?= json_encode($mod, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>)'
                                class="px-3 py-1 rounded-lg border border-slate-200 bg-white text-slate-700 hover:text-indigo-600 font-semibold cursor-pointer"
                            >Edit</button>
                            <form method="POST" action="/admin/curriculum/modules/<?= (int)$mod['id'] ?>/delete" onsubmit="return confirm('Delete module <?= htmlspecialchars(addslashes($mod['name']), ENT_QUOTES, 'UTF-8') ?>?');" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="px-3 py-1 rounded-lg border border-rose-200 bg-white text-rose-600 hover:bg-rose-50 font-semibold cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Create New Program Tab Modal -->
<div id="createDisciplineModal" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
    <div onclick="event.stopPropagation()" class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="font-extrabold text-slate-900 text-base">+ Add New Homepage Program Tab</h3>
            <button type="button" onclick="document.getElementById('createDisciplineModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 cursor-pointer">✕</button>
        </div>
        <form method="POST" action="/admin/curriculum" enctype="multipart/form-data" class="space-y-4 text-xs">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Tab Pill Label *</label>
                    <input type="text" name="tab_label" required placeholder="e.g. MUSIC & VOCAL" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Section Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Music & Vocal" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Color Theme</label>
                    <select name="theme_key" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <?php foreach ($themePresets as $tKey => $tInfo): ?>
                            <option value="<?= htmlspecialchars($tKey, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($tInfo['label'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Sort Order</label>
                    <input type="number" name="sort_order" min="0" value="<?= count($disciplines) + 1 ?>" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Description Paragraphs</label>
                <textarea name="paragraphs" rows="4" placeholder="Enter program description (blank line separates paragraphs)..." class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Upload Featured Photo</label>
                    <input type="file" name="hero_image_file" accept="image/*" class="w-full text-[11px] text-slate-600">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Or Photo URL</label>
                    <input type="text" name="hero_image_url" placeholder="/assets/gallery/1.jpg" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                </div>
            </div>
            <div class="flex items-center gap-5">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-pink-600 rounded border-slate-300">
                    <span class="font-semibold text-slate-700">Visible on Homepage</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_default" value="1" class="w-4 h-4 text-indigo-600 rounded border-slate-300">
                    <span class="font-semibold text-slate-700">Set as Default Tab</span>
                </label>
            </div>
            <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('createDisciplineModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-pink-600 hover:bg-pink-700 text-white font-bold cursor-pointer">+ Create Program</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Module Modal -->
<div id="editModuleModal" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
    <div onclick="event.stopPropagation()" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="font-extrabold text-slate-900 text-base">Edit Showcase Module</h3>
            <button type="button" onclick="document.getElementById('editModuleModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 cursor-pointer">✕</button>
        </div>
        <form id="editModuleForm" method="POST" action="" enctype="multipart/form-data" class="space-y-4 text-xs">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Module Name *</label>
                <input type="text" name="name" id="editModName" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block font-bold text-slate-700 uppercase mb-1">Description</label>
                <textarea name="detail" id="editModDetail" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Upload New Image</label>
                    <input type="file" name="image_file" accept="image/*" class="w-full text-[11px] text-slate-600">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Or Image URL</label>
                    <input type="text" name="image_url" id="editModImageUrl" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                </div>
            </div>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Sort Order</label>
                    <input type="number" name="sort_order" id="editModSort" min="0" class="w-24 px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer pt-5">
                    <input type="checkbox" name="is_active" id="editModActive" value="1" class="w-4 h-4 text-indigo-600 rounded border-slate-300">
                    <span class="font-semibold text-slate-700">Visible</span>
                </label>
            </div>
            <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('editModuleModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold cursor-pointer">Update Module</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModuleModal(mod) {
    document.getElementById('editModuleForm').action = '/admin/curriculum/modules/' + mod.id + '/update';
    document.getElementById('editModName').value = mod.name || '';
    document.getElementById('editModDetail').value = mod.detail || '';
    document.getElementById('editModImageUrl').value = mod.image_url || '';
    document.getElementById('editModSort').value = mod.sort_order || 0;
    document.getElementById('editModActive').checked = Number(mod.is_active) === 1;
    document.getElementById('editModuleModal').classList.remove('hidden');
}
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
