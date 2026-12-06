<?php
declare(strict_types=1);

/**
 * Safe file uploads.
 *  - checks the PHP upload error code and that the file really was uploaded
 *  - enforces a maximum size
 *  - detects the MIME type from the file contents (finfo), not from the browser or the file name
 *  - stores the file outside the web root under a random, server-generated name
 */
final class Upload
{
    /**
     * @return array{0: ?array, 1: ?string} [stored file info or null, error message or null]
     *         Stored file info: ['file' => random name, 'name' => original name, 'mime' => detected type]
     */
    public static function store(?array $file, string $subdir): array
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return [null, null]; // optional field left empty
        $cfg = config('uploads');
        $maxMb = $cfg['max_bytes'] / 1024 / 1024;

        if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $file['size'] > $cfg['max_bytes']) {
            return [null, "The attachment is too large. The maximum size is {$maxMb} MB."];
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return [null, 'The attachment could not be uploaded. Please try again.'];
        }
        if ($file['size'] === 0) return [null, 'The attachment is empty.'];

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) ?: '';
        if (!isset($cfg['types'][$mime])) {
            return [null, 'Attachments must be a PDF, JPG or PNG file.'];
        }

        $dir = $cfg['dir'] . '/' . $subdir;
        if (!is_dir($dir) && !mkdir($dir, 0750, true)) {
            error_log("Upload: cannot create $dir");
            return [null, 'The attachment could not be saved. Please try again later.'];
        }
        $stored = bin2hex(random_bytes(16)) . '.' . $cfg['types'][$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $stored)) {
            error_log("Upload: move_uploaded_file failed for $dir/$stored");
            return [null, 'The attachment could not be saved. Please try again later.'];
        }
        $original = mb_substr(basename((string) $file['name']), 0, 200);
        return [['file' => $stored, 'name' => $original, 'mime' => $mime], null];
    }

    /** Absolute path of a stored file, or null if the name is not one we generated. */
    public static function path(string $subdir, ?string $stored): ?string
    {
        if (!$stored || !preg_match('/^[a-f0-9]{32}\.(pdf|jpg|png)$/', $stored)) return null;
        $path = config('uploads')['dir'] . '/' . $subdir . '/' . $stored;
        return is_file($path) ? $path : null;
    }

    /** Stream a stored file to the browser as a download. */
    public static function send(string $path, string $mime, string $downloadName): never
    {
        $safeName = preg_replace('/[^A-Za-z0-9._ -]/', '_', $downloadName) ?: 'attachment';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        header('Content-Disposition: attachment; filename="' . $safeName . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    public static function delete(string $subdir, ?string $stored): void
    {
        $p = self::path($subdir, $stored);
        if ($p) @unlink($p);
    }
}
