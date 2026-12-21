<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Meta tags with sensible fallbacks from the content itself. */
trait HasSeo
{
    public function seoTitle(): string
    {
        return $this->meta_title ?: strip_tags((string) $this->title);
    }

    public function seoDescription(): ?string
    {
        // On the English site, never describe a page with Arabic fallback text: the site default is used instead.
        $locale = app()->getLocale();
        $strict = $locale !== 'ar';
        $value = fn (string $field) => $strict ? $this->getTranslation($field, $locale, false) : $this->{$field};

        if ($meta = $value('meta_description')) {
            return $meta;
        }
        foreach (['excerpt', 'description', 'content'] as $field) {
            if (in_array($field, $this->translatable ?? [], true) && ($text = $value($field))) {
                $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text))));
                if ($text !== '') {
                    return Str::limit($text, 160, '…');
                }
            }
        }

        return null;
    }

    public function seoImage(): ?string
    {
        return $this->og_image ?: ($this->featured_image ?? $this->image ?? null);
    }
}
