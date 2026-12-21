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

    public function href(): string
    {
        if ($this->page) {
            return $this->page->url();
        }
        $url = (string) $this->url;

        return preg_match('#^(https?:|mailto:|tel:|\#)#', $url) ? $url : lurl(ltrim($url, '/'));
    }

    /** Current-page highlighting, same classes as WordPress. */
    public function isCurrent(): bool
    {
        $href = rtrim(parse_url($this->href(), PHP_URL_PATH) ?? '/', '/');

        return rawurldecode($href) === rawurldecode(rtrim('/'.request()->path(), '/'));
    }
}
