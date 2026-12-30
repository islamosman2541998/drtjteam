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

/*
 * SEO: fills the meta description of every page, article, news item and category (Arabic and English)
 * from database/data/seo_descriptions.php, gives content images without alt text the page title as alt,
 * and shortens the site-wide English description when it is over 160 characters.
 * Only empty descriptions, or ones that are just a copy of the site-wide description, are replaced:
 * a description written by hand in the dashboard is kept (unless --force).
 * Usage: php artisan seo:fill-descriptions --dry-run   (shows what would change)
 *        php artisan seo:fill-descriptions             (saves)
 */
Artisan::command('seo:fill-descriptions {--dry-run : Show what would change without saving} {--force : Also replace descriptions written by hand}', function () {
    $data = require database_path('data/seo_descriptions.php');
    $dry = (bool) $this->option('dry-run');
    $force = (bool) $this->option('force');
    $models = ['page' => \App\Models\Page::class, 'post' => \App\Models\Post::class, 'news' => \App\Models\News::class, 'category' => \App\Models\Category::class];
    $clean = fn ($text) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $text))));

    $site = \App\Models\Setting::where('key', 'seo_description')->value('value');
    $site = is_array($site) ? $site : ['ar' => (string) $site];
    $generic = array_values(array_filter(array_map($clean, $site)));

    $descriptions = 0;
    $alts = 0;
    $missing = [];

    foreach ($models as $type => $class) {
        foreach ($class::all() as $model) {
            $changed = false;

            // 1) Meta description
            $rows = $data[$type][$model->slug] ?? null;
            if ($rows === null) {
                $missing[] = $type.': '.$model->slug;
            } else {
                foreach (['ar', 'en'] as $locale) {
                    $current = $clean($model->getTranslation('meta_description', $locale, false));
                    $new = $rows[$locale] ?? '';
                    if ($new === '' || $current === $new) {
                        continue;
                    }
                    if ($force || $current === '' || in_array($current, $generic, true)) {
                        $model->setTranslation('meta_description', $locale, $new);
                        $changed = true;
                        $descriptions++;
                        $this->line("  {$type} {$model->slug} [{$locale}]");
                    }
                }
            }

            // 2) Alt text for images inside the content
            if (in_array('content', $model->translatable ?? [], true)) {
                foreach (['ar', 'en'] as $locale) {
                    $content = (string) $model->getTranslation('content', $locale, false);
                    if ($content === '' || stripos($content, '<img') === false) {
                        continue;
                    }
                    $title = $clean($model->getTranslation('title', $locale, false) ?: $model->getTranslation('title', 'ar', false));
                    $count = 0;
                    $content = preg_replace_callback('/<img\b[^>]*>/i', function ($m) use ($title, &$count) {
                        $tag = $m[0];
                        if ($title === '' || preg_match('/\salt\s*=\s*"[^"]*[^"\s][^"]*"/i', $tag)) {
                            return $tag;
                        }
                        $count++;
                        $tag = preg_replace('/\salt\s*=\s*(""|\'\')/i', '', $tag);

                        return preg_replace('/^<img\b/i', '<img alt="'.e($title).'"', $tag);
                    }, $content);
                    if ($count) {
                        $model->setTranslation('content', $locale, $content);
                        $changed = true;
                        $alts += $count;
                        $this->line("  {$type} {$model->slug} [{$locale}]: alt on {$count} image(s)");
                    }
                }
            }

            if ($changed && ! $dry) {
                $model->timestamps = false; // keep the dates shown in the sitemap
                $model->saveQuietly();
            }
        }
    }

    // 3) Site-wide English description: search results cut it after about 160 characters
    $siteChanged = false;
    if (! empty($data['site_en']) && ($force || mb_strlen($clean($site['en'] ?? '')) > 160 || $clean($site['en'] ?? '') === '')) {
        $siteChanged = true;
        $this->line('  site description [en]');
        if (! $dry) {
            \App\Support\Settings::set(['seo_description' => array_merge($site, ['en' => $data['site_en']])]);
        }
    }

    if ($missing) {
        $this->warn('No description written for: '.implode(', ', $missing));
    }
    $this->info(($dry ? '[dry run, nothing saved] ' : '')."Descriptions: {$descriptions}, image alt texts: {$alts}, site description: ".($siteChanged ? 'shortened' : 'unchanged').'.');

    if (! $dry && ($descriptions || $alts || $siteChanged)) {
        \App\Support\SiteCache::flush();
        $this->call('cache:clear');
    }
})->purpose('Fill SEO descriptions and image alt texts');
