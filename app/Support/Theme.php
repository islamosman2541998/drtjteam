<?php

namespace App\Support;

/** Helpers that keep the original Phlox / Elementor markup working. */
class Theme
{
    protected static array $styles = [];

    public static function styleKeys(): array
    {
        return array_keys(static::data('styles'));
    }

    protected static function data(string $name): array
    {
        return static::$styles[$name] ??= json_decode(file_get_contents(resource_path("data/{$name}.json")), true);
    }

    /**
     * <link> tags of a page style set, adjusted to the language direction.
     * The flipbook styles are only sent to the page that shows the book, and a file is never linked twice.
     *
     * Speed: each run of consecutive files that every page uses is sent as ONE combined file
     * (public/assets/bundles), in the same order, so the browser makes about 8 requests instead of ~30
     * and keeps the shared bundles cached from page to page. Files only some pages use, and files over
     * 150 KB, stay as they are.
     * $extra: more local CSS files to add at the end (site.css).
     */
    public static function styles(?string $key, bool $book = true, array $extra = []): string
    {
        $all = static::data('styles');
        $links = static::filterLinks($all[$key] ?? $all['article'], $book);
        foreach ($extra as $href) {
            $links[] = '<link rel="stylesheet" href="'.$href.'">';
        }

        $common = static::commonHrefs();
        foreach ($extra as $href) {
            $common[$href] = true;
        }

        $base = rtrim(url('/'), '/');
        $html = [];
        $run = [];
        $flush = function () use (&$run, &$html, $base) {
            $bundle = count($run) > 1 ? static::bundle(array_column($run, 'href')) : null;
            if ($bundle) {
                $html[] = '<link rel="stylesheet" href="'.$base.$bundle.'">';
            } else {
                foreach ($run as $item) {
                    $html[] = $item['tag'];
                }
            }
            $run = [];
        };

        foreach ($links as $link) {
            $tag = preg_replace('/href=([\'"])\//', 'href=$1'.$base.'/', $link);
            $href = static::stylesheetHref($link);
            // Very large files (the theme's main.css) stay on their own: one huge stylesheet is parsed in a
            // single long task that blocks the page, several medium ones are not.
            $small = $href !== null && is_file(public_path($href)) && filesize(public_path($href)) <= 150 * 1024;
            if ($small && isset($common[$href]) && config('app.css_bundles', true)) {
                $run[] = ['href' => $href, 'tag' => $tag];

                continue;
            }
            $flush();
            $html[] = $tag;
        }
        $flush();

        return implode("\n", $html);
    }

    /** The links of a set without the flipbook (unless needed) and with the English (LTR) files on the English site. */
    protected static function filterLinks(array $links, bool $book): array
    {
        $out = [];
        foreach (array_unique($links) as $link) {
            if (! $book && str_contains($link, 'vendor/flipbook/')) {
                continue;
            }
            if (! is_rtl()) {
                if (str_contains($link, 'contact-form-7-rtl-css')) {
                    continue;
                }
                $link = str_replace('frontend-lite-rtl.min.css', 'frontend-lite.min.css', $link);
            }
            $out[] = $link;
        }

        return $out;
    }

    /** Local stylesheet address of a <link> tag (media "all" or none), or null for anything else. */
    protected static function stylesheetHref(string $link): ?string
    {
        if (! preg_match('/rel=([\'"])stylesheet\1/', $link) || ! preg_match('/href=([\'"])(\/[^\'"]+\.css)\1/', $link, $m)) {
            return null;
        }
        if (preg_match('/media=([\'"])([^\'"]*)\1/', $link, $media) && ! in_array(strtolower(trim($media[2])), ['', 'all'], true)) {
            return null;
        }

        return $m[2];
    }

    /** Stylesheets that every page style set uses (for the current direction): these are safe to combine. */
    protected static function commonHrefs(): array
    {
        static $cache = [];
        $dir = is_rtl() ? 'rtl' : 'ltr';
        if (isset($cache[$dir])) {
            return $cache[$dir];
        }
        $common = null;
        foreach (static::data('styles') as $links) {
            $hrefs = array_filter(array_map([static::class, 'stylesheetHref'], static::filterLinks($links, false)));
            $common = $common === null ? $hrefs : array_intersect($common, $hrefs);
        }

        return $cache[$dir] = array_fill_keys($common ?? [], true);
    }

    /**
     * One combined file for these stylesheets, made the first time it is needed. Its name changes when any
     * of the files changes, so browsers never keep an old copy. Returns its address, or null (the files are
     * then linked one by one) when a file is missing or the folder cannot be written.
     */
    protected static function bundle(array $hrefs): ?string
    {
        $public = public_path();
        $signature = '';
        foreach ($hrefs as $href) {
            $file = $public.$href;
            if (! is_file($file)) {
                return null;
            }
            $signature .= $href.'|'.filemtime($file).'|'.filesize($file).';';
        }
        $signature .= 'min1'; // bump when the way bundles are built changes
        $name = '/assets/bundles/'.substr(md5($signature), 0, 16).'.css';
        $path = $public.$name;
        if (is_file($path)) {
            return $name;
        }

        $dir = dirname($path);
        if (! is_dir($dir) && ! @mkdir($dir, 0755, true)) {
            return null;
        }

        $css = '@charset "UTF-8";'."\n";
        foreach ($hrefs as $href) {
            $content = (string) file_get_contents($public.$href);
            $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
            $content = preg_replace('/@charset\s+[\'"][^\'"]*[\'"]\s*;/i', '', $content);
            $content = static::rebaseUrls($content, $href);
            $css .= static::minify($content)."\n";
        }

        $tmp = $path.'.'.getmypid().'.tmp';
        if (@file_put_contents($tmp, $css) === false || ! @rename($tmp, $path)) {
            @unlink($tmp);

            return null;
        }
        @file_put_contents($path.'.gz', gzencode($css, 9));

        // Old bundles (from files that have changed since) are removed after two weeks.
        foreach (glob($dir.'/*.css*') ?: [] as $old) {
            if (filemtime($old) < time() - 14 * 86400) {
                @unlink($old);
            }
        }

        return $name;
    }

    /**
     * <link>s to the small widget stylesheets inside the page (assets/css/blocks, under 6 KB, no url())
     * become inline <style> tags; a repeated one is dropped. Bigger or missing files keep their link.
     */
    public static function inlineBlockCss(string $html): string
    {
        $seen = [];

        return preg_replace_callback('#<link rel=["\']stylesheet["\'] href=["\'][^"\']*/assets/css/blocks/([\w.-]+\.css)["\']\s*/?>#', function ($m) use (&$seen) {
            if (isset($seen[$m[1]])) {
                return '';
            }
            $file = public_path('assets/css/blocks/'.$m[1]);
            if (! is_file($file) || filesize($file) > 6 * 1024 || str_contains($css = (string) file_get_contents($file), 'url(')) {
                return $m[0];
            }
            $seen[$m[1]] = true;

            return '<style id="'.pathinfo($m[1], PATHINFO_FILENAME).'-css">'.static::minify(preg_replace('/^\xEF\xBB\xBF/', '', $css)).'</style>';
        }, $html) ?? $html;
    }

    /**
     * Safe CSS minify: drops comments and the spaces around { } ; , (text inside quotes is left alone).
     * Spaces next to other characters stay, so selectors like ".a :hover" and calc(1px + 2px) keep their meaning.
     */
    protected static function minify(string $css): string
    {
        $out = '';
        foreach (preg_split('/("(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'|\/\*.*?\*\/)/s', $css, -1, PREG_SPLIT_DELIM_CAPTURE) as $i => $part) {
            if ($i % 2) {
                $out .= str_starts_with($part, '/*') ? '' : $part; // a comment is dropped, a quoted string kept as is
                continue;
            }
            $part = preg_replace('/\s+/', ' ', $part);
            $out .= str_replace(';}', '}', preg_replace('/\s*([{};,])\s*/', '$1', $part));
        }

        return trim($out);
    }

    /** url(...) inside a stylesheet, rewritten so it still points to the same file from public/assets/bundles. */
    protected static function rebaseUrls(string $css, string $href): string
    {
        $from = dirname($href);

        return preg_replace_callback('/url\(\s*([\'"]?)([^\'")]+)\1\s*\)/i', function ($m) use ($from) {
            $url = trim($m[2]);
            if ($url === '' || preg_match('#^(data:|https?:|//|/|\#|about:)#i', $url)) {
                return $m[0];
            }
            $suffix = '';
            if (preg_match('/^([^?#]*)([?#].*)$/', $url, $parts)) {
                [$url, $suffix] = [$parts[1], $parts[2]];
            }
            $segments = [];
            foreach (explode('/', $from.'/'.$url) as $segment) {
                if ($segment === '' || $segment === '.') {
                    continue;
                }
                if ($segment === '..') {
                    array_pop($segments);
                } else {
                    $segments[] = $segment;
                }
            }

            return 'url("../../'.implode('/', $segments).$suffix.'")';
        }, $css);
    }

    /** Elementor frontend config with the current post. */
    public static function elementorConfig(?int $id = null, ?string $title = null): string
    {
        $config = static::data('elementor-config');
        $config['is_rtl'] = is_rtl();
        if ($id) {
            $config['post'] = ['id' => $id, 'title' => rawurlencode((string) $title), 'excerpt' => '', 'featuredImage' => false];
        }

        $json = json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $json = str_replace('@@root@@', rtrim(url('/'), '/').'/', $json);

        return str_replace('<', '\\u003c', $json);
    }

    /** Stored WordPress body classes, or a sensible default, with direction applied. */
    public static function bodyClass(?string $stored, string $fallback): string
    {
        $base = ' elementor-default elementor-kit-16 phlox aux-dom-unready aux-full-width aux-resp aux-hd aux-top-sticky aux-page-preload aux-page-animation-off _auxels';
        $class = trim($stored ?: $fallback.$base);
        $class = preg_replace('/^rtl\s+/', '', $class);
        if (! setting('preloader_enabled', true)) {
            $class = str_replace(' aux-page-preload', '', $class);
        }

        return (is_rtl() ? 'rtl ' : 'ltr ').$class;
    }
}
