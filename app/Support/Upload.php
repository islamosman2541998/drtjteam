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
        $dir = 'uploads/'.trim($folder ? $folder.'/' : '', '/').date('Y/m');
        $dir = rtrim(str_replace('//', '/', $dir), '/');
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $name = Str::slug($name) ?: 'file';
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $final = $name.'-'.Str::lower(Str::random(6)).'.'.$ext;
        $file->move(public_path($dir), $final);

        return $dir.'/'.$final;
    }

    /** Slug that keeps Arabic letters: spaces and punctuation become dashes. */
    public static function slug(?string $text): string
    {
        $text = mb_strtolower(trim((string) $text));
        $text = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text);

        return trim(mb_substr(trim($text, '-'), 0, 180), '-');
    }
}
