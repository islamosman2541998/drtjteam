<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Post extends Model
{
    use HasSeo, HasTranslations, SiteContent;

    protected $guarded = ['id'];

    public array $translatable = ['title', 'excerpt', 'content', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $casts = [
        'published_at' => 'datetime', 'is_active' => 'boolean', 'allow_comments' => 'boolean', 'noindex' => 'boolean',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments()
    {
        return $this->hasMany(Comment::class)->where('is_approved', true)->oldest();
    }

    /** Active and already published. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('posts.is_active', true)->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function url(): string
    {
        return lurl($this->slug);
    }

    /** Short text for post grids: the manual excerpt, or the first characters of the article text (as the theme did). */
    public function gridExcerpt(int $length = 160): string
    {
        $text = trim(html_entity_decode(strip_tags((string) ($this->excerpt ?: $this->content)), ENT_QUOTES, 'UTF-8'));
        if ($text === '') {
            return '';
        }

        return mb_strlen($text) > $length ? rtrim(mb_substr($text, 0, $length)).' ...' : $text;
    }

    /** WordPress-style article classes the theme CSS relies on. */
    public function cssClasses(): string
    {
        $id = $this->wp_id ?: $this->id;

        return trim("post-{$id} post type-post status-publish format-standard hentry ".$this->categories->map(fn ($c) => 'category-'.$c->slug)->implode(' '));
    }
}
