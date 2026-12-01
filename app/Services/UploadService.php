<?php
namespace App\Services;

use App\Core\Logger;

class UploadService
{
    protected static array $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
        'image/svg+xml' => 'svg',
    ];

    protected static int $maxSizeBytes = 5242880; // 5MB

    public static function handleUpload(array $file, string $folder = 'uploads'): array
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['success' => false, 'error' => 'Invalid file upload parameters.'];
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                return ['success' => false, 'error' => 'No file was uploaded.'];
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return ['success' => false, 'error' => 'File exceeded maximum allowed size of 5MB.'];
            default:
                return ['success' => false, 'error' => 'Unknown upload error occurred.'];
        }

        if ($file['size'] > static::$maxSizeBytes) {
            return ['success' => false, 'error' => 'File exceeds maximum upload size (5MB).'];
        }

        // Validate MIME type
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        if (!array_key_exists($mime, static::$allowedMimes)) {
            return ['success' => false, 'error' => "Invalid file type: {$mime}. Only JPG, PNG, WEBP, GIF, and SVG are supported."];
        }

        // Extra security validation for SVG files against stored XSS
        if ($mime === 'image/svg+xml') {
            $svgContent = file_get_contents($file['tmp_name']);
            if ($svgContent !== false) {
                $dangerousPatterns = [
                    '/<script/i',
                    '/javascript\s*:/i',
                    '/data\s*:\s*text\/html/i',
                    '/onload\s*=/i',
                    '/onerror\s*=/i',
                    '/onclick\s*=/i',
                    '/<foreignobject/i',
                    '/xlink:href\s*=\s*["\']javascript/i',
                ];
                foreach ($dangerousPatterns as $pattern) {
                    if (preg_match($pattern, $svgContent)) {
                        return ['success' => false, 'error' => 'Security Error: Malicious scripts or event handlers detected in SVG upload.'];
                    }
                }
            }
        }

        $ext = static::$allowedMimes[$mime];
        $cleanFolder = trim(str_replace(['..', '/', '\\'], '', $folder));
        if (empty($cleanFolder)) {
            $cleanFolder = 'uploads';
        }

        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/' . $cleanFolder;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $uniqueName = bin2hex(random_bytes(16)) . '.' . $ext;
        $destination = $uploadDir . '/' . $uniqueName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            Logger::error("Failed to move uploaded file to: {$destination}");
            return ['success' => false, 'error' => 'Failed to save uploaded file to disk.'];
        }

        $publicUrl = '/uploads/' . $cleanFolder . '/' . $uniqueName;
        $imageInfo = @getimagesize($destination);

        return [
            'success' => true,
            'url' => $publicUrl,
            'original_filename' => basename($file['name'] ?? 'image.' . $ext),
            'filename' => $uniqueName,
            'format' => $ext,
            'bytes' => (int) $file['size'],
            'width' => $imageInfo ? (int) $imageInfo[0] : null,
            'height' => $imageInfo ? (int) $imageInfo[1] : null,
        ];
    }

    /**
     * Handle short Reel video uploads (MP4, WebM, MOV) up to 50MB.
     */
    public static function handleVideoUpload(array $file, string $folder = 'reels'): array
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['success' => false, 'error' => 'Invalid video upload parameters.'];
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                return ['success' => false, 'error' => 'No video file was uploaded.'];
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return ['success' => false, 'error' => 'Video file exceeded server upload limit.'];
            default:
                return ['success' => false, 'error' => 'Unknown video upload error occurred.'];
        }

        $maxVideoBytes = 52428800; // 50MB
        if ($file['size'] > $maxVideoBytes) {
            return ['success' => false, 'error' => 'Video file exceeds maximum size of 50MB.'];
        }

        $allowedVideoMimes = [
            'video/mp4' => 'mp4',
            'video/webm' => 'webm',
            'video/quicktime' => 'mov',
        ];

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!array_key_exists($mime, $allowedVideoMimes)) {
            return ['success' => false, 'error' => "Invalid video format ({$mime}). Supported: MP4, WebM, MOV."];
        }

        $ext = $allowedVideoMimes[$mime];
        $cleanFolder = trim(str_replace(['..', '/', '\\'], '', $folder)) ?: 'reels';
        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/' . $cleanFolder;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $uniqueName = bin2hex(random_bytes(16)) . '.' . $ext;
        $destination = $uploadDir . '/' . $uniqueName;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            Logger::error("Failed to move uploaded video file to: {$destination}");
            return ['success' => false, 'error' => 'Failed to save uploaded video to disk.'];
        }

        return [
            'success' => true,
            'url' => '/uploads/' . $cleanFolder . '/' . $uniqueName,
            'original_filename' => basename($file['name'] ?? 'reel.' . $ext),
            'format' => $ext,
            'bytes' => (int) $file['size'],
        ];
    }
}
