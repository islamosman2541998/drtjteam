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
     */
    public static function styles(?string $key, bool $book = true): string
    {
        $all = static::data('styles');
        $links = array_unique($all[$key] ?? $all['article']);
        $base = rtrim(url('/'), '/');
        $html = [];
        foreach ($links as $link) {
            if (! $book && str_contains($link, 'vendor/flipbook/')) {
                continue;
            }
            if (! is_rtl()) {
                if (str_contains($link, 'contact-form-7-rtl-css')) {
                    continue;
                }
                $link = str_replace('frontend-lite-rtl.min.css', 'frontend-lite.min.css', $link);
            }
            $html[] = preg_replace('/href=([\'"])\//', 'href=$1'.$base.'/', $link);
        }

        return implode("\n", $html);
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
