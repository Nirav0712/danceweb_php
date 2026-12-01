<?php

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Database;
use App\Services\DisciplineService;
use App\Services\UploadService;

class DisciplinesController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->checkPermission('dance_forms:manage');
        DisciplineService::ensureTablesExist();

        $disciplines = DisciplineService::getAdminAll();
        $selectedSlug = trim((string)$request->query('tab', ''));

        $activeDiscipline = null;
        if (!empty($disciplines)) {
            foreach ($disciplines as $d) {
                if ($selectedSlug !== '' && $d['slug'] === $selectedSlug) {
                    $activeDiscipline = $d;
                    break;
                }
            }
            if (!$activeDiscipline) {
                $activeDiscipline = $disciplines[0];
            }
        }

        return $this->render('admin.curriculum.index', [
            'title' => 'Programs & Curriculum Setup — Dynamice CMS',
            'disciplines' => $disciplines,
            'activeDiscipline' => $activeDiscipline,
            'themePresets' => DisciplineService::THEME_PRESETS,
        ]);
    }

    public function storeDiscipline(Request $request): Response
    {
        $this->checkPermission('dance_forms:manage');
        DisciplineService::ensureTablesExist();

        $data = $request->getBody();
        $tabLabel = strtoupper(trim((string)($data['tab_label'] ?? '')));
        $title = trim((string)($data['title'] ?? ''));

        if ($tabLabel === '' && $title !== '') {
            $tabLabel = strtoupper($title);
        }
        if ($title === '' && $tabLabel !== '') {
            $title = ucwords(strtolower($tabLabel));
        }

        if ($tabLabel === '' || $title === '') {
            return $this->redirect('/admin/curriculum', null, 'Tab Label and Program Title are required.');
        }

        $baseSlug = DisciplineService::normalizeSlug((string)($data['slug'] ?? '') ?: $tabLabel);
        $slug = $baseSlug;
        $suffix = 2;
        while (Database::fetchOne("SELECT id FROM curriculum_disciplines WHERE slug = :slug LIMIT 1", ['slug' => $slug])) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        $themeKey = trim((string)($data['theme_key'] ?? 'rose'));
        $theme = DisciplineService::resolveTheme($themeKey);

        $imageUrl = trim((string)($data['hero_image_url'] ?? '')) ?: '/assets/gallery/1.jpg';
        if (!empty($_FILES['hero_image_file']['name'])) {
            $upload = UploadService::handleUpload($_FILES['hero_image_file'], 'curriculum');
            if (!$upload['success']) {
                return $this->redirect('/admin/curriculum', null, $upload['error']);
            }
            $imageUrl = $upload['url'];
        }

        $isDefault = !empty($data['is_default']) ? 1 : 0;
        if ($isDefault) {
            Database::query("UPDATE curriculum_disciplines SET is_default = 0");
        }

        Database::query(
            "INSERT INTO curriculum_disciplines
             (slug, tab_label, title, theme_key, pill_color, active_bg, hero_image_url, paragraphs, sub_items_header, cta_text, sort_order, is_active, is_default, created_at, updated_at)
             VALUES (:slug, :tab_label, :title, :theme_key, :pill_color, :active_bg, :hero_image_url, :paragraphs, :sub_items_header, :cta_text, :sort_order, :is_active, :is_default, NOW(), NOW())",
            [
                'slug' => $slug,
                'tab_label' => $tabLabel,
                'title' => $title,
                'theme_key' => $themeKey,
                'pill_color' => $theme['pillColor'],
                'active_bg' => $theme['activeBg'],
                'hero_image_url' => $imageUrl,
                'paragraphs' => trim((string)($data['paragraphs'] ?? '')),
                'sub_items_header' => trim((string)($data['sub_items_header'] ?? '')) ?: ($title . ' Highlights & Modules'),
                'cta_text' => trim((string)($data['cta_text'] ?? '')) ?: 'Enroll for Free Trial Session',
                'sort_order' => (int)($data['sort_order'] ?? 0),
                'is_active' => isset($data['is_active']) ? 1 : 0,
                'is_default' => $isDefault,
            ]
        );

        $newId = Database::lastInsertId();
        $this->logAudit('CREATE', 'CurriculumDiscipline', (string)$newId, ['slug' => $slug, 'tab_label' => $tabLabel]);
        return $this->redirect('/admin/curriculum?tab=' . urlencode($slug), "Program '{$tabLabel}' added successfully.");
    }

    public function updateDiscipline(Request $request, array $params): Response
    {
        $this->checkPermission('dance_forms:manage');
        DisciplineService::ensureTablesExist();

        $id = (int)($params['id'] ?? 0);
        $existing = Database::fetchOne("SELECT * FROM curriculum_disciplines WHERE id = :id LIMIT 1", ['id' => $id]);
        if (!$existing) {
            return $this->redirect('/admin/curriculum', null, 'Program not found.');
        }

        $data = $request->getBody();
        $tabLabel = strtoupper(trim((string)($data['tab_label'] ?? $existing['tab_label'])));
        $title = trim((string)($data['title'] ?? $existing['title']));

        if ($tabLabel === '' || $title === '') {
            return $this->redirect('/admin/curriculum?tab=' . urlencode($existing['slug']), null, 'Tab Label and Title are required.');
        }

        $themeKey = trim((string)($data['theme_key'] ?? $existing['theme_key']));
        $theme = DisciplineService::resolveTheme($themeKey);

        $imageUrl = trim((string)($data['hero_image_url'] ?? ''));
        if ($imageUrl === '') {
            $imageUrl = $existing['hero_image_url'] ?: '/assets/gallery/1.jpg';
        }
        if (!empty($_FILES['hero_image_file']['name'])) {
            $upload = UploadService::handleUpload($_FILES['hero_image_file'], 'curriculum');
            if (!$upload['success']) {
                return $this->redirect('/admin/curriculum?tab=' . urlencode($existing['slug']), null, $upload['error']);
            }
            $imageUrl = $upload['url'];
        }

        $isDefault = !empty($data['is_default']) ? 1 : 0;
        if ($isDefault) {
            Database::query("UPDATE curriculum_disciplines SET is_default = 0 WHERE id != :id", ['id' => $id]);
        }

        Database::query(
            "UPDATE curriculum_disciplines
             SET tab_label = :tab_label, title = :title, theme_key = :theme_key,
                 pill_color = :pill_color, active_bg = :active_bg, hero_image_url = :hero_image_url,
                 paragraphs = :paragraphs, sub_items_header = :sub_items_header, cta_text = :cta_text,
                 sort_order = :sort_order, is_active = :is_active, is_default = :is_default, updated_at = NOW()
             WHERE id = :id",
            [
                'id' => $id,
                'tab_label' => $tabLabel,
                'title' => $title,
                'theme_key' => $themeKey,
                'pill_color' => $theme['pillColor'],
                'active_bg' => $theme['activeBg'],
                'hero_image_url' => $imageUrl,
                'paragraphs' => trim((string)($data['paragraphs'] ?? '')),
                'sub_items_header' => trim((string)($data['sub_items_header'] ?? '')) ?: ($title . ' Highlights & Modules'),
                'cta_text' => trim((string)($data['cta_text'] ?? '')) ?: 'Enroll for Free Trial Session',
                'sort_order' => (int)($data['sort_order'] ?? 0),
                'is_active' => isset($data['is_active']) ? 1 : 0,
                'is_default' => $isDefault,
            ]
        );

        $this->logAudit('UPDATE', 'CurriculumDiscipline', (string)$id, ['tab_label' => $tabLabel]);
        return $this->redirect('/admin/curriculum?tab=' . urlencode($existing['slug']), "Program '{$tabLabel}' updated and synced to Homepage.");
    }

    public function deleteDiscipline(Request $request, array $params): Response
    {
        $this->checkPermission('dance_forms:manage');
        DisciplineService::ensureTablesExist();

        $id = (int)($params['id'] ?? 0);
        $total = (int)Database::fetchColumn("SELECT COUNT(*) FROM curriculum_disciplines");
        if ($total <= 1) {
            return $this->redirect('/admin/curriculum', null, 'Cannot delete the last remaining program tab.');
        }

        Database::query("DELETE FROM curriculum_disciplines WHERE id = :id", ['id' => $id]);
        $this->logAudit('DELETE', 'CurriculumDiscipline', (string)$id);
        return $this->redirect('/admin/curriculum', 'Program tab deleted successfully.');
    }

    public function storeModule(Request $request, array $params): Response
    {
        $this->checkPermission('dance_forms:manage');
        DisciplineService::ensureTablesExist();

        $disciplineId = (int)($params['id'] ?? 0);
        $disc = Database::fetchOne("SELECT * FROM curriculum_disciplines WHERE id = :id LIMIT 1", ['id' => $disciplineId]);
        if (!$disc) {
            return $this->redirect('/admin/curriculum', null, 'Parent program not found.');
        }

        $data = $request->getBody();
        $name = trim((string)($data['name'] ?? ''));
        if ($name === '') {
            return $this->redirect('/admin/curriculum?tab=' . urlencode($disc['slug']), null, 'Module name is required.');
        }

        $imageUrl = trim((string)($data['image_url'] ?? '')) ?: ($disc['hero_image_url'] ?: '/assets/gallery/1.jpg');
        if (!empty($_FILES['image_file']['name'])) {
            $upload = UploadService::handleUpload($_FILES['image_file'], 'curriculum');
            if (!$upload['success']) {
                return $this->redirect('/admin/curriculum?tab=' . urlencode($disc['slug']), null, $upload['error']);
            }
            $imageUrl = $upload['url'];
        }

        Database::query(
            "INSERT INTO curriculum_modules (discipline_id, name, detail, image_url, sort_order, is_active, created_at, updated_at)
             VALUES (:discipline_id, :name, :detail, :image_url, :sort_order, :is_active, NOW(), NOW())",
            [
                'discipline_id' => $disciplineId,
                'name' => $name,
                'detail' => trim((string)($data['detail'] ?? '')),
                'image_url' => $imageUrl,
                'sort_order' => (int)($data['sort_order'] ?? 0),
                'is_active' => isset($data['is_active']) ? 1 : 0,
            ]
        );

        $newId = Database::lastInsertId();
        $this->logAudit('CREATE', 'CurriculumModule', (string)$newId, ['discipline' => $disc['slug'], 'name' => $name]);
        return $this->redirect('/admin/curriculum?tab=' . urlencode($disc['slug']), "Module '{$name}' added under {$disc['tab_label']}.");
    }

    public function updateModule(Request $request, array $params): Response
    {
        $this->checkPermission('dance_forms:manage');
        DisciplineService::ensureTablesExist();

        $modId = (int)($params['id'] ?? 0);
        $mod = Database::fetchOne(
            "SELECT m.*, d.slug as disc_slug FROM curriculum_modules m
             JOIN curriculum_disciplines d ON m.discipline_id = d.id
             WHERE m.id = :id LIMIT 1",
            ['id' => $modId]
        );
        if (!$mod) {
            return $this->redirect('/admin/curriculum', null, 'Module not found.');
        }

        $data = $request->getBody();
        $name = trim((string)($data['name'] ?? $mod['name']));
        if ($name === '') {
            return $this->redirect('/admin/curriculum?tab=' . urlencode($mod['disc_slug']), null, 'Module name is required.');
        }

        $imageUrl = trim((string)($data['image_url'] ?? ''));
        if ($imageUrl === '') {
            $imageUrl = $mod['image_url'] ?: '/assets/gallery/1.jpg';
        }
        if (!empty($_FILES['image_file']['name'])) {
            $upload = UploadService::handleUpload($_FILES['image_file'], 'curriculum');
            if (!$upload['success']) {
                return $this->redirect('/admin/curriculum?tab=' . urlencode($mod['disc_slug']), null, $upload['error']);
            }
            $imageUrl = $upload['url'];
        }

        Database::query(
            "UPDATE curriculum_modules
             SET name = :name, detail = :detail, image_url = :image_url, sort_order = :sort_order, is_active = :is_active, updated_at = NOW()
             WHERE id = :id",
            [
                'id' => $modId,
                'name' => $name,
                'detail' => trim((string)($data['detail'] ?? '')),
                'image_url' => $imageUrl,
                'sort_order' => (int)($data['sort_order'] ?? 0),
                'is_active' => isset($data['is_active']) ? 1 : 0,
            ]
        );

        $this->logAudit('UPDATE', 'CurriculumModule', (string)$modId, ['name' => $name]);
        return $this->redirect('/admin/curriculum?tab=' . urlencode($mod['disc_slug']), "Module '{$name}' updated.");
    }

    public function deleteModule(Request $request, array $params): Response
    {
        $this->checkPermission('dance_forms:manage');
        DisciplineService::ensureTablesExist();

        $modId = (int)($params['id'] ?? 0);
        $mod = Database::fetchOne(
            "SELECT m.id, d.slug as disc_slug FROM curriculum_modules m
             JOIN curriculum_disciplines d ON m.discipline_id = d.id
             WHERE m.id = :id LIMIT 1",
            ['id' => $modId]
        );
        $tab = $mod['disc_slug'] ?? '';

        Database::query("DELETE FROM curriculum_modules WHERE id = :id", ['id' => $modId]);
        $this->logAudit('DELETE', 'CurriculumModule', (string)$modId);
        return $this->redirect('/admin/curriculum' . ($tab ? '?tab=' . urlencode($tab) : ''), 'Module removed.');
    }
}
