<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * Speed: WebP copies of the large theme images and pre-compressed (.gz) copies of the theme/vendor
 * CSS and JS. public/.htaccess serves the .gz copy to browsers that accept gzip, and the site uses
 * the .webp copy of an image when it exists. Safe to run again (only missing or older copies are made).
 * Usage: php artisan assets:optimize
 */
Artisan::command('assets:optimize {--force : Rebuild every copy}', function () {
    $public = public_path();
    $made = 0;

    // 1) WebP copies of PNG/JPEG files over 60 KB in assets/media and uploads (originals stay untouched).
    foreach (['assets/media', 'uploads'] as $dir) {
        if (! is_dir("$public/$dir")) {
            continue;
        }
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$public/$dir", FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            $before = $file->getSize();
            if (\App\Support\Upload::makeWebp($file->getPathname(), (bool) $this->option('force'))) {
                $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $file->getPathname());
                $this->line(sprintf('webp  %s  %d KB -> %d KB', ltrim(str_replace([$public, '\\'], ['', '/'], $webp), '/'), $before / 1024, filesize($webp) / 1024));
                $made++;
            }
        }
    }

    // 2) .gz copies of CSS/JS that never change (theme, vendor, fonts, page CSS). site.css/site.js are left out on purpose.
    foreach (['assets/theme', 'assets/vendor', 'assets/fonts', 'assets/css'] as $dir) {
        if (! is_dir("$public/$dir")) {
            continue;
        }
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$public/$dir", FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            $path = $file->getPathname();
            if (! preg_match('/\.(css|js)$/i', $path) || $file->getSize() < 1024) {
                continue;
            }
            $gz = "$path.gz";
            if (! $this->option('force') && is_file($gz) && filemtime($gz) >= $file->getMTime()) {
                continue;
            }
            file_put_contents($gz, gzencode(file_get_contents($path), 9));
            touch($gz, $file->getMTime() + 1);
            $made++;
        }
    }

    $this->info("Done: $made files made.");
})->purpose('Make WebP images and gzip copies of static CSS/JS for faster pages');
