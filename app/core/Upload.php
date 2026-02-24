<?php

declare(strict_types=1);

final class Upload
{
    public static function removeStoredFile(?string $fileName): void
    {
        if (!$fileName) {
            return;
        }

        $uploadDir = (string) config('uploads_dir');
        if ($uploadDir === '') {
            return;
        }

        $path = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . basename($fileName);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    public static function image(array $file): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed.');
        }

        if (($file['size'] ?? 0) > (int) config('max_upload_size', 2097152)) {
            throw new RuntimeException('File must be below 2MB.');
        }

        $tmpName = $file['tmp_name'] ?? '';
        $extension = self::extensionFromName((string) ($file['name'] ?? ''));
        self::validateExtension($extension);
        $mime = self::detectMimeType($tmpName);

        if (!in_array($mime, (array) config('allowed_upload_mime_types', []), true)) {
            throw new RuntimeException('Invalid file type.');
        }

        $fileName = bin2hex(random_bytes(12)) . '.' . $extension;
        $uploadDir = (string) config('uploads_dir');

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $target = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fileName;

        if (!move_uploaded_file($tmpName, $target)) {
            throw new RuntimeException('Unable to store uploaded file.');
        }

        return $fileName;
    }

    public static function projectImage(array $file): ?string
    {
        return self::processedImage($file, 1280, 800, 'jpeg', 82);
    }

    public static function eventImage(array $file): ?string
    {
        return self::processedImage($file, 1280, 800, 'jpeg', 82);
    }

    public static function clientLogo(array $file): ?string
    {
        return self::processedImage($file, 960, 300, 'png', 0);
    }

    public static function profileImage(array $file, int $targetSize = 800, int $quality = 82): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed.');
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        $extension = self::extensionFromName((string) ($file['name'] ?? ''));
        self::validateExtension($extension);
        $mime = self::detectMimeType($tmpName);

        if (!in_array($mime, (array) config('allowed_upload_mime_types', []), true)) {
            throw new RuntimeException('Invalid file type.');
        }

        if (!extension_loaded('gd')) {
            return self::storeOriginal($tmpName, $extension);
        }

        $source = self::createImageResource($tmpName, $mime);
        if (!$source) {
            return self::storeOriginal($tmpName, $extension);
        }

        $width = imagesx($source);
        $height = imagesy($source);
        if ($width <= 0 || $height <= 0) {
            imagedestroy($source);
            throw new RuntimeException('Invalid image dimensions.');
        }

        $cropSize = min($width, $height);
        $srcX = (int) floor(($width - $cropSize) / 2);
        $srcY = (int) floor(($height - $cropSize) / 2);

        $target = imagecreatetruecolor($targetSize, $targetSize);
        $white = imagecolorallocate($target, 255, 255, 255);
        imagefill($target, 0, 0, $white);

        imagecopyresampled(
            $target,
            $source,
            0,
            0,
            $srcX,
            $srcY,
            $targetSize,
            $targetSize,
            $cropSize,
            $cropSize
        );

        $fileName = bin2hex(random_bytes(12)) . '.jpg';
        $uploadDir = (string) config('uploads_dir');

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $targetPath = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fileName;
        $saved = imagejpeg($target, $targetPath, max(60, min(95, $quality)));

        imagedestroy($source);
        imagedestroy($target);

        if (!$saved) {
            throw new RuntimeException('Unable to store processed profile image.');
        }

        return $fileName;
    }

    private static function processedImage(array $file, int $targetWidth, int $targetHeight, string $format, int $quality): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed.');
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        $extension = self::extensionFromName((string) ($file['name'] ?? ''));
        self::validateExtension($extension);
        $mime = self::detectMimeType($tmpName);

        if (!in_array($mime, (array) config('allowed_upload_mime_types', []), true)) {
            throw new RuntimeException('Invalid file type.');
        }

        if (!extension_loaded('gd')) {
            return self::storeOriginal($tmpName, $extension);
        }

        $source = self::createImageResource($tmpName, $mime);
        if (!$source) {
            return self::storeOriginal($tmpName, $extension);
        }

        $srcWidth = imagesx($source);
        $srcHeight = imagesy($source);
        if ($srcWidth <= 0 || $srcHeight <= 0) {
            imagedestroy($source);
            throw new RuntimeException('Invalid image dimensions.');
        }

        $scale = min($targetWidth / $srcWidth, $targetHeight / $srcHeight);
        $newWidth = max(1, (int) floor($srcWidth * $scale));
        $newHeight = max(1, (int) floor($srcHeight * $scale));
        $dstX = (int) floor(($targetWidth - $newWidth) / 2);
        $dstY = (int) floor(($targetHeight - $newHeight) / 2);

        $target = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($format === 'png') {
            imagealphablending($target, false);
            imagesavealpha($target, true);
            $transparent = imagecolorallocatealpha($target, 255, 255, 255, 127);
            imagefill($target, 0, 0, $transparent);
        } else {
            $white = imagecolorallocate($target, 255, 255, 255);
            imagefill($target, 0, 0, $white);
        }

        imagecopyresampled(
            $target,
            $source,
            $dstX,
            $dstY,
            0,
            0,
            $newWidth,
            $newHeight,
            $srcWidth,
            $srcHeight
        );

        $extensionOut = $format === 'png' ? 'png' : 'jpg';
        $fileName = bin2hex(random_bytes(12)) . '.' . $extensionOut;
        $uploadDir = (string) config('uploads_dir');

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $targetPath = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fileName;
        $saved = $format === 'png'
            ? imagepng($target, $targetPath, 6)
            : imagejpeg($target, $targetPath, max(60, min(95, $quality)));

        imagedestroy($source);
        imagedestroy($target);

        if (!$saved) {
            throw new RuntimeException('Unable to store processed image.');
        }

        return $fileName;
    }

    private static function storeOriginal(string $tmpName, string $extension): string
    {
        $fileName = bin2hex(random_bytes(12)) . '.' . $extension;
        $uploadDir = (string) config('uploads_dir');

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $targetPath = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fileName;
        if (!move_uploaded_file($tmpName, $targetPath)) {
            throw new RuntimeException('Unable to store uploaded file.');
        }

        return $fileName;
    }

    private static function extensionFromName(string $name): string
    {
        return strtolower(pathinfo($name, PATHINFO_EXTENSION));
    }

    private static function validateExtension(string $extension): void
    {
        if (!in_array($extension, (array) config('allowed_upload_extensions', []), true)) {
            throw new RuntimeException('Invalid file extension.');
        }
    }

    private static function detectMimeType(string $tmpName): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmpName) ?: '';
        finfo_close($finfo);
        return $mime;
    }

    private static function createImageResource(string $tmpName, string $mime): mixed
    {
        return match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($tmpName),
            'image/png' => imagecreatefrompng($tmpName),
            'image/webp' => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($tmpName) : false,
            default => false,
        };
    }
}
