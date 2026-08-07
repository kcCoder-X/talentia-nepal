<?php
declare(strict_types=1);

namespace Talentia;

final class Uploader
{
    /**
     * @return array{path:string, public:string, size:int}
     * @throws \RuntimeException
     */
    public static function video(array $file): array
    {
        self::guardError($file);
        $max = (int) config('uploads.max_bytes');
        if ($file['size'] > $max) {
            throw new \RuntimeException('Video exceeds the 100 MB limit.');
        }
        $allowed = (array) config('uploads.allowed_video_mimes');
        $mime = self::sniffMime($file['tmp_name']);
        if (!in_array($mime, $allowed, true)) {
            throw new \RuntimeException('Only MP4 videos are allowed.');
        }
        $ext = strtolower((string) pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext !== 'mp4') {
            throw new \RuntimeException('File must have a .mp4 extension.');
        }
        $name = bin2hex(random_bytes(12)) . '.mp4';
        $dir  = rtrim((string) config('uploads.dir'), '/') . '/videos';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $dest = $dir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new \RuntimeException('Failed to store uploaded video.');
        }
        return [
            'path'   => $dest,
            'public' => config('uploads.public_path') . '/videos/' . $name,
            'size'   => (int)$file['size'],
        ];
    }

    public static function image(array $file, string $bucket): array
    {
        self::guardError($file);
        if ($file['size'] > 8 * 1024 * 1024) {
            throw new \RuntimeException('Image must be ≤ 8 MB.');
        }
        $allowed = (array) config('uploads.allowed_image_mimes');
        $mime = self::sniffMime($file['tmp_name']);
        if (!in_array($mime, $allowed, true)) {
            throw new \RuntimeException('Only JPG, PNG, or WEBP images are allowed.');
        }
        $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $name = bin2hex(random_bytes(10)) . '.' . $extMap[$mime];
        $dir  = rtrim((string)config('uploads.dir'), '/') . '/' . $bucket;
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $dest = $dir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new \RuntimeException('Failed to store image.');
        }
        return [
            'path'   => $dest,
            'public' => config('uploads.public_path') . '/' . $bucket . '/' . $name,
        ];
    }

    public static function thumbnail(string $videoPath): ?string
    {
        $dir = rtrim((string)config('uploads.dir'), '/') . '/thumbnails';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $name = bin2hex(random_bytes(10)) . '.jpg';
        $out  = $dir . '/' . $name;

        $ffmpeg = self::which('ffmpeg');
        if ($ffmpeg) {
            $cmd = escapeshellcmd($ffmpeg) . ' -y -ss 00:00:01 -i ' . escapeshellarg($videoPath)
                 . ' -frames:v 1 -vf scale=640:-1 ' . escapeshellarg($out) . ' 2>/dev/null';
            @shell_exec($cmd);
            if (file_exists($out)) {
                return config('uploads.public_path') . '/thumbnails/' . $name;
            }
        }
        return null; // fallback handled in view
    }

    private static function guardError(array $file): void
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Upload failed (error code ' . (int)($file['error'] ?? -1) . ').');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new \RuntimeException('Invalid upload.');
        }
    }

    private static function sniffMime(string $path): string
    {
        $f = new \finfo(FILEINFO_MIME_TYPE);
        return (string) $f->file($path);
    }

    private static function which(string $bin): ?string
    {
        $out = @shell_exec('command -v ' . escapeshellarg($bin) . ' 2>/dev/null');
        $out = trim((string)$out);
        return $out !== '' ? $out : null;
    }
}
