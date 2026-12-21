<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasSeo, HasTranslations, SiteContent;

    protected $guarded = ['id'];

    public array $translatable = ['name', 'description', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $casts = ['is_active' => 'boolean', 'show_in_topics' => 'boolean', 'noindex' => 'boolean'];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }

    public function landingPage()
    {
        return $this->belongsTo(Page::class, 'landing_page_id');
    }

    public function getTitleAttribute(): string
    {
        return (string) $this->name;
    }

    /** /category/اقسام/bariatric-surgery */
    public function path(): string
    {
        return 'category/'.($this->parent ? $this->parent->slug.'/' : '').$this->slug;
    }

    public function url(): string
    {
        return lurl($this->path());
    }

    /** Topics grid links to the landing page when there is one. */
    public function topicUrl(): string
    {
        return $this->landingPage && $this->landingPage->is_active ? $this->landingPage->url() : $this->url();
    }
}
