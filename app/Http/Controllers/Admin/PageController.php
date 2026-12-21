<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PageController extends CrudController
{
    protected string $model = Page::class;

    protected string $name = 'pages';

    protected string $icon = 'bi-file-earmark-richtext';

    protected array $searchable = ['title', 'slug'];

    protected array $toggles = ['is_active', 'show_in_sitemap'];

    protected bool $seo = true;

    protected bool $sortable = true;

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => __('admin.f.title'), 'type' => 'trans', 'sortable' => true, 'link' => true],
            ['key' => 'slug', 'label' => __('admin.f.slug')],
            ['key' => 'template', 'label' => __('admin.f.template'), 'type' => 'badge', 'options' => $this->templates()],
            ['key' => 'updated_at', 'label' => __('admin.f.updated_at'), 'type' => 'date', 'sortable' => true],
            ['key' => 'show_in_sitemap', 'label' => __('admin.f.show_in_sitemap'), 'type' => 'toggle'],
            $this->activeColumn(),
        ];
    }

    protected function filters(): array
    {
        return [
            ['name' => 'template', 'label' => __('admin.f.template'), 'options' => $this->templates()],
            $this->activeFilter(),
        ];
    }

    protected function templates(): array
    {
        return collect(Page::TEMPLATES)->mapWithKeys(fn ($t) => [$t => __("admin.templates.$t")])->all();
    }

    protected function fields(?Model $item): array
    {
        $template = $item?->template ?? 'default';

        return [
            ['name' => 'title', 'type' => 'text', 'trans' => true, 'required' => true],
            ['name' => 'heading', 'type' => 'text', 'trans' => true, 'help' => __('admin.help.heading')],
            ['name' => 'slug', 'type' => 'slug', 'source' => 'title', 'help' => __('admin.help.slug')],
            ['name' => 'content', 'type' => 'editor', 'trans' => true, 'help' => $template === 'default' ? null : __('admin.help.template_content')],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'show_in_sitemap', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'template', 'type' => 'select', 'side' => true, 'options' => $this->templates(), 'default' => 'default', 'placeholder' => false, 'help' => __('admin.help.template')],
            ['name' => 'category_id', 'type' => 'select', 'side' => true, 'label' => 'admin.f.category', 'help' => __('admin.help.page_category'),
                'options' => Category::query()->ordered()->get()->pluck('name', 'id')->all()],
            ['name' => 'banner_image', 'type' => 'image', 'side' => true, 'help' => __('admin.help.banner')],
            ['name' => 'file', 'type' => 'file', 'side' => true, 'help' => __('admin.help.book_file')],
            ['name' => 'file_thumb', 'type' => 'image', 'side' => true],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
            ['name' => 'style_key', 'type' => 'select', 'side' => true, 'advanced' => true, 'options' => $this->styleOptions(), 'default' => 'article-4'],
            ['name' => 'body_class', 'type' => 'text', 'side' => true, 'advanced' => true],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'title.ar' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:180', $this->uniqueSlug($item)],
            'template' => 'required|in:'.implode(',', Page::TEMPLATES),
            'category_id' => 'nullable|exists:categories,id',
            'sort' => 'nullable|integer',
        ];
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        $this->slugFrom($item, $request);
        $item->style_key = $item->style_key ?: 'article-4';
    }

    protected function styleOptions(): array
    {
        $keys = array_keys(json_decode(file_get_contents(resource_path('data/styles.json')), true) ?: []);

        return array_combine($keys, $keys);
    }
}
