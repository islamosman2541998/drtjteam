<?php

namespace App\Models;

use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class MenuItem extends Model
{
    use HasTranslations, SiteContent;

    public const LOCATIONS = ['header', 'footer'];

    protected $guarded = ['id'];

    public array $translatable = ['label'];

    protected $casts = ['is_active' => 'boolean', 'new_tab' => 'boolean'];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * The link of the item. A page plus a link that starts with # opens that part of the page
     * (page contact-us + "#booking" = /contact-us/#booking); a link like about-us#team works too.
     */
    public function href(): string
    {
        $url = trim((string) $this->url);
        if ($this->page) {
            return $this->page->url().(str_starts_with($url, '#') && strlen($url) > 1 ? $url : '');
        }
        if (preg_match('#^(https?:|mailto:|tel:|\#)#', $url)) {
            return $url;
        }
        [$path, $fragment] = array_pad(explode('#', $url, 2), 2, '');

        return lurl(ltrim($path, '/')).($fragment !== '' ? '#'.$fragment : '');
    }

    /** Current-page highlighting, same classes as WordPress. */
    public function isCurrent(): bool
    {
        $href = rtrim(parse_url($this->href(), PHP_URL_PATH) ?? '/', '/');

        return rawurldecode($href) === rawurldecode(rtrim('/'.request()->path(), '/'));
    }
}
