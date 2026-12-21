<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasSeo, HasTranslations, SiteContent;

    public const TEMPLATES = ['default', 'contact', 'news', 'topics', 'category', 'book'];

    protected $guarded = ['id'];

    public array $translatable = ['title', 'heading', 'content', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $casts = [
        'layout' => 'array', 'is_active' => 'boolean', 'show_in_sitemap' => 'boolean', 'noindex' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function url(): string
    {
        return lurl($this->slug);
    }

    public function layoutValue(string $key, $default = null)
    {
        return data_get($this->layout, $key, $default);
    }
}
