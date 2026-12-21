<?php

namespace App\Http\Controllers\Admin;

use App\Models\News;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class NewsController extends CrudController
{
    protected string $model = News::class;

    protected string $name = 'news';

    protected string $icon = 'bi-newspaper';

    protected array $searchable = ['title', 'slug', 'content'];

    protected string $defaultSort = 'published_at';

    protected array $toggles = ['is_active', 'show_on_home'];

    protected bool $seo = true;

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => __('admin.f.image'), 'type' => 'image'],
            ['key' => 'title', 'label' => __('admin.f.title'), 'type' => 'trans', 'sortable' => true, 'link' => true],
            ['key' => 'published_at', 'label' => __('admin.f.published_at'), 'type' => 'date', 'sortable' => true],
            ['key' => 'sort', 'label' => __('admin.f.sort'), 'sortable' => true],
            ['key' => 'show_on_home', 'label' => __('admin.f.show_on_home'), 'type' => 'toggle'],
            $this->activeColumn(),
        ];
    }

    protected function filters(): array
    {
        return [
            $this->activeFilter(),
            ['name' => 'show_on_home', 'label' => __('admin.f.show_on_home'), 'options' => ['1' => __('admin.yes'), '0' => __('admin.no')]],
            ['name' => 'published_at', 'type' => 'date_range', 'label' => __('admin.f.published_at')],
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'trans' => true, 'required' => true],
            ['name' => 'slug', 'type' => 'slug', 'source' => 'title', 'help' => __('admin.help.slug')],
            ['name' => 'content', 'type' => 'editor', 'trans' => true],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'show_on_home', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'published_at', 'type' => 'datetime', 'side' => true, 'default' => now()],
            ['name' => 'image', 'type' => 'image', 'side' => true],
            ['name' => 'home_image', 'type' => 'image', 'side' => true, 'help' => __('admin.help.home_image')],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'title.ar' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:180', $this->uniqueSlug($item)],
            'published_at' => 'nullable|date',
            'sort' => 'nullable|integer',
        ];
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        $this->slugFrom($item, $request);
        $item->published_at = $item->published_at ?: now();
    }
}
