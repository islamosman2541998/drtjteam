<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class Seo
{
    /** [width, height] of a local image, cached. */
    /** Wide (1200x630) picture with the doctor's photo, shown when a page link is shared. */
    public const SHARE_IMAGE = 'assets/media/share/dr-tariq-jaber.jpg';

    /**
     * The site-wide share picture: the one chosen in the dashboard, or the wide default.
     * The old small portrait (the WordPress default) counts as "not chosen", since apps show it badly or not at all.
     */
    public static function shareImage(?string $path = null): string
    {
        $path = trim((string) ($path ?? Settings::get('seo_og_image')));

        return ($path === '' || $path === 'assets/media/2022/08/image.png') ? self::SHARE_IMAGE : $path;
    }

    public static function imageSize(?string $path): ?array
    {
        if (! $path || preg_match('#^(https?:)?//#', $path)) {
            return null;
        }
        $file = public_path(ltrim(parse_url($path, PHP_URL_PATH), '/'));

        return Cache::rememberForever('imgsize.'.md5($file), function () use ($file) {
            $size = is_file($file) ? @getimagesize($file) : false;

            return $size ? [$size[0], $size[1]] : null;
        });
    }

    /** Structured data graph: WebSite, Physician, page, breadcrumbs, article. */
    public static function jsonLd(array $seo, string $title, ?string $description, string $image, string $url): string
    {
        $home = lurl();
        $name = Settings::trans('site_name', 'Dr Tariq Jaber');
        $socials = SiteData::socials()->filter(fn ($s) => str_starts_with($s->url, 'http'))->pluck('url')->values()->all();
        $graph = [
            [
                '@type' => 'WebSite',
                '@id' => $home.'#website',
                'url' => $home,
                'name' => $name,
                'inLanguage' => app()->getLocale(),
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => ['@type' => 'EntryPoint', 'urlTemplate' => lurl('search').'?s={search_term_string}'],
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            array_filter([
                '@type' => Settings::get('schema_type', 'Physician'),
                '@id' => $home.'#doctor',
                'name' => Settings::trans('schema_name', $name),
                'url' => $home,
                'logo' => media(Settings::get('logo'), 'assets/media/2022/08/logo.png'),
                'image' => media(Settings::get('doctor_image'), 'assets/media/2022/08/image.png'),
                'description' => Settings::trans('seo_description'),
                'telephone' => Settings::get('contact_phone'),
                'email' => Settings::get('contact_email'),
                'medicalSpecialty' => ['Surgical', 'Gastroenterologic'],
                'address' => array_filter([
                    '@type' => 'PostalAddress',
                    'streetAddress' => Settings::trans('address_street'),
                    'addressLocality' => Settings::trans('address_city', 'Jeddah'),
                    'addressCountry' => Settings::get('address_country', 'SA'),
                ]),
                'sameAs' => $socials,
            ]),
            array_filter([
                '@type' => $seo['schema_type'] ?? (($seo['type'] ?? '') === 'article' ? 'MedicalWebPage' : 'WebPage'),
                '@id' => $url.'#webpage',
                'url' => $url,
                'name' => $title,
                'description' => $description,
                'inLanguage' => app()->getLocale(),
                'isPartOf' => ['@id' => $home.'#website'],
                'about' => ['@id' => $home.'#doctor'],
                'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $image],
                'datePublished' => $seo['published'] ?? null,
                'dateModified' => $seo['modified'] ?? null,
            ]),
        ];

        if (! empty($seo['breadcrumbs'])) {
            $items = [['@type' => 'ListItem', 'position' => 1, 'name' => __('site.home'), 'item' => $home]];
            foreach ($seo['breadcrumbs'] as $i => [$label, $link]) {
                $items[] = array_filter(['@type' => 'ListItem', 'position' => $i + 2, 'name' => $label, 'item' => $link]);
            }
            $graph[] = ['@type' => 'BreadcrumbList', '@id' => $url.'#breadcrumb', 'itemListElement' => $items];
        }

        if (($seo['type'] ?? '') === 'article') {
            $graph[] = array_filter([
                '@type' => 'Article',
                '@id' => $url.'#article',
                'headline' => strip_tags($seo['title'] ?? $title),
                'description' => $description,
                'image' => [$image],
                'datePublished' => $seo['published'] ?? null,
                'dateModified' => $seo['modified'] ?? null,
                'articleSection' => $seo['section'] ?? null,
                'inLanguage' => app()->getLocale(),
                'mainEntityOfPage' => ['@id' => $url.'#webpage'],
                'author' => ['@id' => $home.'#doctor'],
                'publisher' => ['@id' => $home.'#doctor'],
            ]);
        }

        return json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    }
}
