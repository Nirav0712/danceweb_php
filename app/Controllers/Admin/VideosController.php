<?php
namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Database;
use App\Services\VideoService;
use App\Services\UploadService;

class VideosController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->checkPermission('videos:manage');
        VideoService::ensureTablesExist();
        VideoService::ensureInternationalMediaSeeded();

        $activeTab = $request->query('tab', 'youtube') === 'instagram' ? 'instagram' : 'youtube';
        $scopeFilter = strtoupper(trim((string)$request->query('scope', '')));

        if ($scopeFilter && in_array($scopeFilter, VideoService::SCOPES, true)) {
            $videos = Database::fetchAll(
                "SELECT * FROM videos WHERE scope = :scope ORDER BY sort_order ASC, id DESC",
                ['scope' => $scopeFilter]
            );
        } else {
            $videos = Database::fetchAll("SELECT * FROM videos ORDER BY sort_order ASC, id DESC");
            $scopeFilter = '';
        }

        $reels = Database::fetchAll("SELECT * FROM instagram_reels ORDER BY sort_order ASC, id DESC");

        return $this->render('admin.videos.index', [
            'title' => 'Manage Videos — Dynamice CMS',
            'videos' => $videos,
            'reels' => $reels,
            'activeTab' => $activeTab,
            'scopeFilter' => $scopeFilter,
        ]);
    }

    public function store(Request $request): Response
    {
        $this->checkPermission('videos:manage');
        VideoService::ensureTablesExist();

        $data = $request->getBody();
        $youtubeUrl = trim((string)($data['youtube_url'] ?? ''));
        $title = trim((string)($data['title'] ?? ''));
        $description = trim((string)($data['description'] ?? ''));
        $scope = strtoupper(trim((string)($data['scope'] ?? 'NATIONAL')));
        $sortOrder = (int)($data['sort_order'] ?? 0);
        $isActive = !empty($data['is_active']) ? 1 : 0;

        if (!in_array($scope, VideoService::SCOPES, true)) {
            $scope = 'NATIONAL';
        }

        $media = VideoService::resolveMediaEntry($youtubeUrl);
        if (!$media) {
            return $this->redirect('/admin/videos', null, 'Invalid video URL. Please paste a valid YouTube or Instagram Reel link.');
        }

        if ($title === '') {
            return $this->redirect('/admin/videos', null, 'Video title is required.');
        }

        if (!preg_match('#^https?://#i', $youtubeUrl)) {
            $youtubeUrl = 'https://' . $youtubeUrl;
        }
        $videoId = $media['media_id'];
        $thumbnailUrl = $media['thumbnail_url'];

        Database::query(
            "INSERT INTO videos (title, description, youtube_url, youtube_video_id, thumbnail_url, scope, sort_order, is_active, created_at, updated_at)
             VALUES (:title, :desc, :url, :vid, :thumb, :scope, :sort, :active, NOW(), NOW())",
            [
                'title' => $title,
                'desc' => $description !== '' ? $description : null,
                'url' => $youtubeUrl,
                'vid' => $videoId,
                'thumb' => $thumbnailUrl,
                'scope' => $scope,
                'sort' => $sortOrder,
                'active' => $isActive,
            ]
        );

        $newId = Database::lastInsertId();
        $this->logAudit('CREATE', 'Video', (string)$newId, ['title' => $title, 'youtube_video_id' => $videoId, 'scope' => $scope]);
        return $this->redirect('/admin/videos', "YouTube video '{$title}' saved and published.");
    }

    public function update(Request $request, array $params): Response
    {
        $this->checkPermission('videos:manage');
        VideoService::ensureTablesExist();

        $id = (int)($params['id'] ?? 0);
        $existing = Database::fetchOne("SELECT * FROM videos WHERE id = :id LIMIT 1", ['id' => $id]);
        if (!$existing) {
            return $this->redirect('/admin/videos', null, 'Video not found.');
        }

        $data = $request->getBody();
        $youtubeUrl = trim((string)($data['youtube_url'] ?? $existing['youtube_url']));
        $title = trim((string)($data['title'] ?? $existing['title']));
        $description = trim((string)($data['description'] ?? ''));
        $scope = strtoupper(trim((string)($data['scope'] ?? $existing['scope'])));
        $sortOrder = (int)($data['sort_order'] ?? $existing['sort_order']);
        $isActive = isset($data['is_active']) ? 1 : 0;

        if (!in_array($scope, VideoService::SCOPES, true)) {
            $scope = $existing['scope'];
        }

        $media = VideoService::resolveMediaEntry($youtubeUrl);
        if (!$media) {
            return $this->redirect('/admin/videos', null, 'Invalid video URL provided. Use a valid YouTube or Instagram Reel link.');
        }

        if ($title === '') {
            return $this->redirect('/admin/videos', null, 'Video title is required.');
        }

        if (!preg_match('#^https?://#i', $youtubeUrl)) {
            $youtubeUrl = 'https://' . $youtubeUrl;
        }
        $videoId = $media['media_id'];
        $thumbnailUrl = $media['thumbnail_url'];

        Database::query(
            "UPDATE videos
             SET title = :title, description = :desc, youtube_url = :url, youtube_video_id = :vid,
                 thumbnail_url = :thumb, scope = :scope, sort_order = :sort, is_active = :active, updated_at = NOW()
             WHERE id = :id",
            [
                'id' => $id,
                'title' => $title,
                'desc' => $description !== '' ? $description : null,
                'url' => $youtubeUrl,
                'vid' => $videoId,
                'thumb' => $thumbnailUrl,
                'scope' => $scope,
                'sort' => $sortOrder,
                'active' => $isActive,
            ]
        );

        $this->logAudit('UPDATE', 'Video', (string)$id, ['title' => $title, 'youtube_video_id' => $videoId, 'scope' => $scope]);
        return $this->redirect('/admin/videos', "Video '{$title}' updated successfully.");
    }

    public function delete(Request $request, array $params): Response
    {
        $this->checkPermission('videos:manage');
        VideoService::ensureTablesExist();

        $id = (int)($params['id'] ?? 0);
        Database::query("DELETE FROM videos WHERE id = :id", ['id' => $id]);
        $this->logAudit('DELETE', 'Video', (string)$id);
        return $this->redirect('/admin/videos', 'YouTube video deleted successfully.');
    }

    // ==================== INSTAGRAM / VERTICAL REELS ====================

    public function storeReel(Request $request): Response
    {
        $this->checkPermission('videos:manage');
        VideoService::ensureTablesExist();

        $data = $request->getBody();
        $reelUrl = trim((string)($data['reel_url'] ?? ''));
        $title = trim((string)($data['title'] ?? ''));
        $caption = trim((string)($data['caption'] ?? ''));
        $sortOrder = (int)($data['sort_order'] ?? 0);
        $isActive = !empty($data['is_active']) ? 1 : 0;

        if ($title === '') {
            return $this->redirect('/admin/videos?tab=instagram', null, 'Reel title is required.');
        }

        $mediaType = 'INSTAGRAM';
        $shortcode = null;
        $videoUrl = null;

        // 1. Check direct uploaded MP4/WebM/MOV video file
        if (!empty($_FILES['reel_video_file']['name'])) {
            $upload = UploadService::handleVideoUpload($_FILES['reel_video_file'], 'reels');
            if (!$upload['success']) {
                return $this->redirect('/admin/videos?tab=instagram', null, $upload['error']);
            }
            $mediaType = 'VIDEO_FILE';
            $videoUrl = $upload['url'];
            $reelUrl = $upload['url'];
        } elseif ($reelUrl !== '') {
            // 2. Check YouTube Shorts / YouTube URL
            $ytId = VideoService::extractYouTubeVideoId($reelUrl);
            if ($ytId) {
                $mediaType = 'YOUTUBE_SHORT';
                $shortcode = $ytId;
                $videoUrl = "https://www.youtube.com/shorts/{$ytId}";
            } elseif (preg_match('/\.(mp4|webm|mov)(\?.*)?$/i', $reelUrl)) {
                // 3. Direct MP4/WebM URL
                $mediaType = 'VIDEO_FILE';
                $videoUrl = $reelUrl;
            } else {
                // 4. Instagram Reel / Post URL (clean tracking query parameters)
                $shortcode = VideoService::extractInstagramShortcode($reelUrl);
                if (!$shortcode) {
                    return $this->redirect(
                        '/admin/videos?tab=instagram',
                        null,
                        'Please upload a video file (MP4/WebM) or paste a valid Instagram Reel URL or YouTube Shorts link.'
                    );
                }
                $reelUrl = "https://www.instagram.com/reel/{$shortcode}/";
            }
        } else {
            return $this->redirect('/admin/videos?tab=instagram', null, 'Please paste a Reel URL or upload a Reel video file.');
        }

        Database::query(
            "INSERT INTO instagram_reels (title, caption, media_type, reel_url, shortcode, video_url, sort_order, is_active, created_at, updated_at)
             VALUES (:title, :caption, :mtype, :url, :code, :vurl, :sort, :active, NOW(), NOW())",
            [
                'title' => $title,
                'caption' => $caption !== '' ? $caption : null,
                'mtype' => $mediaType,
                'url' => $reelUrl,
                'code' => $shortcode,
                'vurl' => $videoUrl,
                'sort' => $sortOrder,
                'active' => $isActive,
            ]
        );

        $newId = Database::lastInsertId();
        $this->logAudit('CREATE', 'InstagramReel', (string)$newId, ['title' => $title, 'media_type' => $mediaType, 'shortcode' => $shortcode]);
        return $this->redirect('/admin/videos?tab=instagram', "Reel '{$title}' saved to Homepage.");
    }

    public function updateReel(Request $request, array $params): Response
    {
        $this->checkPermission('videos:manage');
        VideoService::ensureTablesExist();

        $id = (int)($params['id'] ?? 0);
        $existing = Database::fetchOne("SELECT * FROM instagram_reels WHERE id = :id LIMIT 1", ['id' => $id]);
        if (!$existing) {
            return $this->redirect('/admin/videos?tab=instagram', null, 'Reel not found.');
        }

        $data = $request->getBody();
        $reelUrl = trim((string)($data['reel_url'] ?? ($existing['reel_url'] ?? '')));
        $title = trim((string)($data['title'] ?? $existing['title']));
        $caption = trim((string)($data['caption'] ?? ''));
        $sortOrder = (int)($data['sort_order'] ?? $existing['sort_order']);
        $isActive = isset($data['is_active']) ? 1 : 0;

        if ($title === '') {
            return $this->redirect('/admin/videos?tab=instagram', null, 'Reel title is required.');
        }

        $mediaType = $existing['media_type'] ?? 'INSTAGRAM';
        $shortcode = $existing['shortcode'] ?? null;
        $videoUrl = $existing['video_url'] ?? null;

        if (!empty($_FILES['reel_video_file']['name'])) {
            $upload = UploadService::handleVideoUpload($_FILES['reel_video_file'], 'reels');
            if (!$upload['success']) {
                return $this->redirect('/admin/videos?tab=instagram', null, $upload['error']);
            }
            $mediaType = 'VIDEO_FILE';
            $videoUrl = $upload['url'];
            $reelUrl = $upload['url'];
            $shortcode = null;
        } elseif ($reelUrl !== '') {
            $ytId = VideoService::extractYouTubeVideoId($reelUrl);
            if ($ytId) {
                $mediaType = 'YOUTUBE_SHORT';
                $shortcode = $ytId;
                $videoUrl = "https://www.youtube.com/shorts/{$ytId}";
            } elseif (preg_match('/\.(mp4|webm|mov)(\?.*)?$/i', $reelUrl) || str_starts_with($reelUrl, '/uploads/')) {
                $mediaType = 'VIDEO_FILE';
                $videoUrl = $reelUrl;
                $shortcode = null;
            } else {
                $code = VideoService::extractInstagramShortcode($reelUrl);
                if (!$code) {
                    return $this->redirect('/admin/videos?tab=instagram', null, 'Invalid Reel URL.');
                }
                $mediaType = 'INSTAGRAM';
                $shortcode = $code;
                $reelUrl = "https://www.instagram.com/reel/{$code}/";
                $videoUrl = null;
            }
        }

        Database::query(
            "UPDATE instagram_reels
             SET title = :title, caption = :caption, media_type = :mtype, reel_url = :url,
                 shortcode = :code, video_url = :vurl, sort_order = :sort, is_active = :active, updated_at = NOW()
             WHERE id = :id",
            [
                'id' => $id,
                'title' => $title,
                'caption' => $caption !== '' ? $caption : null,
                'mtype' => $mediaType,
                'url' => $reelUrl,
                'code' => $shortcode,
                'vurl' => $videoUrl,
                'sort' => $sortOrder,
                'active' => $isActive,
            ]
        );

        $this->logAudit('UPDATE', 'InstagramReel', (string)$id, ['title' => $title, 'media_type' => $mediaType]);
        return $this->redirect('/admin/videos?tab=instagram', "Reel '{$title}' updated.");
    }

    public function deleteReel(Request $request, array $params): Response
    {
        $this->checkPermission('videos:manage');
        VideoService::ensureTablesExist();

        $id = (int)($params['id'] ?? 0);
        Database::query("DELETE FROM instagram_reels WHERE id = :id", ['id' => $id]);
        $this->logAudit('DELETE', 'InstagramReel', (string)$id);
        return $this->redirect('/admin/videos?tab=instagram', 'Instagram Reel removed.');
    }
}
