<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/** Files uploaded from the dashboard go to public/uploads/YYYY/MM and are referenced by relative path. */
class Upload
{
    public const IMAGE_RULE = 'file|mimes:jpg,jpeg,png,gif,webp,svg,ico|max:8192';

    public const FILE_RULE = 'file|mimes:pdf,jpg,jpeg,png,gif,webp,svg,doc,docx,xls,xlsx,mp4|max:51200';

    public static function store(UploadedFile $file, string $folder = ''): string
    {
        // uploads/YYYY/MM, or uploads/<folder>/YYYY/MM
        $folder = trim($folder, '/');
        $dir = 'uploads/'.($folder !== '' ? $folder.'/' : '').date('Y/m');
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $name = Str::slug($name) ?: 'file';
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $final = $name.'-'.Str::lower(Str::random(6)).'.'.$ext;
        $file->move(public_path($dir), $final);
        static::makeWebp(public_path($dir.'/'.$final));

        return $dir.'/'.$final;
    }

    /**
     * Saves a lighter .webp copy next to a PNG/JPEG over 60 KB (the site shows it through media_img()).
     * The copy is dropped when it saves less than 10%. Returns true when a copy was made.
     */
    public static function makeWebp(string $path, bool $force = false): bool
    {
        if (! function_exists('imagewebp') || ! preg_match('/\.(png|jpe?g)$/i', $path) || ! is_file($path) || filesize($path) < 60 * 1024) {
            return false;
        }
        $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $path);
        if (! $force && is_file($webp) && filemtime($webp) >= filemtime($path)) {
            return false;
        }
        $size = @getimagesize($path);
        if (! $size || $size[0] * $size[1] > 40_000_000) {
            return false; // unreadable or too large to convert safely
        }
        $img = preg_match('/\.png$/i', $path) ? @imagecreatefrompng($path) : @imagecreatefromjpeg($path);
        if (! $img) {
            return false;
        }
        imagepalettetotruecolor($img);
        imagealphablending($img, true);
        imagesavealpha($img, true);
        $ok = imagewebp($img, $webp, 80);
        imagedestroy($img);
        clearstatcache(true, $webp);
        if (! $ok || ! is_file($webp) || filesize($webp) > filesize($path) * 0.9) {
            @unlink($webp);

            return false;
        }

        return true;
    }

    /** Slug that keeps Arabic letters: spaces and punctuation become dashes. */
    public static function slug(?string $text): string
    {
        $text = mb_strtolower(trim((string) $text));
        $text = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text);

        return trim(mb_substr(trim($text, '-'), 0, 180), '-');
    }
}
