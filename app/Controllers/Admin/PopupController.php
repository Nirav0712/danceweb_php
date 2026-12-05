<?php

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Services\ContentService;
use App\Services\UploadService;

class PopupController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->checkPermission('homepage:manage');
        $popup = ContentService::getWelcomePopup();

        return $this->render('admin.popup.index', [
            'title' => 'Startup Image Popup — Dynamice CMS',
            'popup' => $popup,
        ]);
    }

    public function update(Request $request): Response
    {
        $this->checkPermission('homepage:manage');

        $current = ContentService::getWelcomePopup();
        $data = $request->getBody();

        $imageUrl = trim((string)($data['image_url'] ?? $current['image_url']));
        if (!empty($data['remove_image'])) {
            $imageUrl = '';
        }

        if (!empty($_FILES['popup_image']['tmp_name'])) {
            $upload = UploadService::handleUpload($_FILES['popup_image'], 'popup');
            if (empty($upload['success'])) {
                return $this->redirect('/admin/popup', null, (string)($upload['error'] ?? 'Failed to upload popup image.'));
            }
            $imageUrl = (string)$upload['url'];
        }

        $isActive = !empty($data['is_active']);
        if ($isActive && $imageUrl === '') {
            return $this->redirect('/admin/popup', null, 'Please upload or enter a popup image URL before enabling the popup.');
        }

        $delaySeconds = isset($data['delay_seconds']) ? (int)$data['delay_seconds'] : 2;
        $delaySeconds = max(0, min(15, $delaySeconds));

        $payload = [
            'is_active' => $isActive,
            'image_url' => $imageUrl,
            'title' => trim((string)($data['title'] ?? '')),
            'link_url' => trim((string)($data['link_url'] ?? '')),
            'delay_ms' => $delaySeconds * 1000,
        ];

        ContentService::saveWelcomePopup($payload);
        $this->logAudit('UPDATE', 'WelcomePopup', null, $payload);

        return $this->redirect('/admin/popup', 'Startup Image Popup settings saved successfully.');
    }
}
