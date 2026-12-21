<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PostController extends CrudController
{
    protected string $model = Post::class;

    protected string $name = 'posts';

    protected string $icon = 'bi-journal-text';

    protected array $searchable = ['title', 'slug', 'content'];

    protected array $with = ['categories', 'author'];

    protected array $withCount = ['comments'];

    protected string $defaultSort = 'published_at';

    protected array $toggles = ['is_active', 'allow_comments'];

    protected bool $seo = true;

    protected function columns(): array
    {
        return [
            ['key' => 'featured_image', 'label' => __('admin.f.image'), 'type' => 'image'],
            ['key' => 'title', 'label' => __('admin.f.title'), 'type' => 'trans', 'sortable' => true, 'link' => true],
            ['key' => 'categories', 'label' => __('admin.f.categories'), 'value' => fn ($p) => $p->categories->pluck('name')->implode('، ')],
            ['key' => 'author', 'label' => __('admin.f.author'), 'value' => fn ($p) => $p->author?->name],
            ['key' => 'comments_count', 'label' => __('admin.nav.comments'), 'sortable' => true],
            ['key' => 'views', 'label' => __('admin.f.views'), 'sortable' => true],
            ['key' => 'published_at', 'label' => __('admin.f.published_at'), 'type' => 'date', 'sortable' => true],
            ['key' => 'allow_comments', 'label' => __('admin.f.allow_comments'), 'type' => 'toggle'],
            $this->activeColumn(),
        ];
    }

    protected function filters(): array
    {
        return [
            ['name' => 'category', 'label' => __('admin.f.category'), 'options' => Category::query()->ordered()->get()->pluck('name', 'id')->all(),
                'apply' => fn ($q, $v) => $q->whereHas('categories', fn ($c) => $c->whereKey($v))],
            ['name' => 'author_id', 'label' => __('admin.f.author'), 'options' => User::query()->pluck('name', 'id')->all()],
            $this->activeFilter(),
            ['name' => 'published_at', 'type' => 'date_range', 'label' => __('admin.f.published_at')],
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'trans' => true, 'required' => true],
            ['name' => 'slug', 'type' => 'slug', 'source' => 'title', 'help' => __('admin.help.slug')],
            ['name' => 'content', 'type' => 'editor', 'trans' => true],
            ['name' => 'excerpt', 'type' => 'textarea', 'trans' => true, 'help' => __('admin.help.excerpt')],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'published_at', 'type' => 'datetime', 'side' => true, 'default' => now()],
            ['name' => 'author_id', 'type' => 'select', 'side' => true, 'label' => 'admin.f.author',
                'options' => User::query()->pluck('name', 'id')->all(), 'default' => auth()->id()],
            ['name' => 'categories', 'type' => 'multiselect', 'side' => true, 'virtual' => true,
                'options' => Category::query()->ordered()->get()->pluck('name', 'id')->all(),
                'value' => fn ($p) => $p?->categories->pluck('id')->all() ?? []],
            ['name' => 'allow_comments', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'featured_image', 'type' => 'image', 'side' => true],
            ['name' => 'style_key', 'type' => 'select', 'side' => true, 'advanced' => true, 'options' => $this->styleOptions(), 'default' => 'article'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'title.ar' => 'required|string|max:255',
            'title.en' => 'nullable|string|max:255',
            'slug' => ['nullable', 'string', 'max:180', $this->uniqueSlug($item)],
            'published_at' => 'nullable|date',
            'author_id' => 'nullable|exists:users,id',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'style_key' => 'nullable|string|max:191',
        ];
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        $this->slugFrom($item, $request);
        $item->style_key = $item->style_key ?: 'article';
        $item->published_at = $item->published_at ?: now();
    }

    protected function afterSave(Model $item, Request $request): void
    {
        $item->categories()->sync($request->input('categories', []));
    }

    protected function styleOptions(): array
    {
        $keys = array_keys(json_decode(file_get_contents(resource_path('data/styles.json')), true) ?: []);

        return array_combine($keys, $keys);
    }
}
