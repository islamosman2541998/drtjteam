<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class News extends Model
{
    use HasSeo, HasTranslations, SiteContent;

    protected $table = 'news';

    protected $guarded = ['id'];

    public array $translatable = ['title', 'content', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $casts = [
        'published_at' => 'datetime', 'is_active' => 'boolean', 'show_on_home' => 'boolean', 'noindex' => 'boolean',
    ];

    public function url(): string
    {
        return lurl($this->slug);
    }

    public function scopeLatestFirst($query)
    {
        return $query->orderBy('sort')->orderByDesc('published_at');
    }
}
