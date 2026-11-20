<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

/**
 * Item photos live directly in public/items/ as <ItemCode>.<ext>
 * (e.g. public/items/KA8760.jpg) - one file per item, no per-item folder.
 *
 * Photos uploaded before this change sit in public/items/<ItemCode>/<file>;
 * find() still falls back to that folder so they keep showing, and the next
 * upload for the item moves it to the flat layout (the old folder is removed).
 */
class ItemImageStore
{
    /** Extensions an item photo may have (validated upload: jpeg, png, jpg, gif). */
    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    public static function dir(): string
    {
        return public_path('items');
    }

    /** An item code that is safe to use as a file name (no path parts). */
    public static function isSafeCode(?string $code): bool
    {
        $code = (string) $code;

        return $code !== ''
            && ! str_contains($code, '..')
            && ! preg_match('#[\\\\/\x00]#', $code);
    }

    /** Absolute path of the item's photo, or null when it has none here. */
    public static function find(?string $code): ?string
    {
        if (! self::isSafeCode($code)) {
            return null;
        }

        foreach (self::flatCandidates($code) as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        // Old layout: public/items/<code>/<anything>
        $folder = self::dir().DIRECTORY_SEPARATOR.$code;
        if (is_dir($folder)) {
            foreach (scandir($folder) ?: [] as $name) {
                $path = $folder.DIRECTORY_SEPARATOR.$name;
                if ($name !== '.' && $name !== '..' && is_file($path)) {
                    return $path;
                }
            }
        }

        return null;
    }

    /**
     * A value that changes whenever the item's photo changes (its file's last-modified
     * time), for callers to append as a cache-busting query param on the image URL —
     * imageProxy() sends `Cache-Control: public, max-age=86400`, so without this the
     * browser keeps showing the old photo at the same URL for up to a day after a
     * re-upload, even though the file on disk has already been replaced. Null when the
     * item has no local photo (nothing to bust).
     */
    public static function version(?string $code): ?int
    {
        $path = self::find($code);

        return $path ? filemtime($path) ?: null : null;
    }

    /**
     * URL of a stored photo ([$path] from find()/save()), served straight by the
     * web server from public/ (e.g. http://host:84/items/KA8760.jpg) - no PHP
     * proxy and no login in between, so a browser, <img> tag or the mobile app
     * can all load it. With [$withVersion] it carries ?v=<mtime> so a replaced
     * photo isn't shown from the browser cache. Null when [$path] isn't under public/.
     */
    public static function publicUrl(?string $path, bool $withVersion = true): ?string
    {
        if (! $path) {
            return null;
        }

        $base = rtrim(str_replace('\\', '/', public_path()), '/').'/';
        $file = str_replace('\\', '/', $path);
        if (! str_starts_with($file, $base)) {
            return null;
        }

        $segments = array_map('rawurlencode', explode('/', substr($file, strlen($base))));
        $url = url(implode('/', $segments));

        return $withVersion && is_file($path) ? $url.'?v='.filemtime($path) : $url;
    }

    /**
     * Save [$image] as public/items/<code>.<ext>, replacing any earlier photo
     * of the item (flat or old folder). Returns the file name.
     */
    public static function save(string $code, UploadedFile $image): string
    {
        $dir = self::dir();
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        self::delete($code);

        // From the file's content, not the client's file name.
        $ext = strtolower((string) $image->guessExtension());
        if (! in_array($ext, self::EXTENSIONS, true)) {
            $ext = 'jpg';
        }

        $filename = $code.'.'.$ext;
        $image->move($dir, $filename);

        return $filename;
    }

    /** Remove every stored photo of the item, in both layouts. */
    public static function delete(string $code): void
    {
        if (! self::isSafeCode($code)) {
            return;
        }

        foreach (self::flatCandidates($code) as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $folder = self::dir().DIRECTORY_SEPARATOR.$code;
        if (is_dir($folder)) {
            foreach (scandir($folder) ?: [] as $name) {
                $path = $folder.DIRECTORY_SEPARATOR.$name;
                if ($name !== '.' && $name !== '..' && is_file($path)) {
                    @unlink($path);
                }
            }
            @rmdir($folder);
        }
    }

    /** @return string[] */
    private static function flatCandidates(string $code): array
    {
        $paths = [];
        foreach (self::EXTENSIONS as $ext) {
            $paths[] = self::dir().DIRECTORY_SEPARATOR.$code.'.'.$ext;
            $paths[] = self::dir().DIRECTORY_SEPARATOR.$code.'.'.strtoupper($ext);
        }

        return $paths;
    }
}