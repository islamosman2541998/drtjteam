<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends CrudController
{
    protected string $model = Category::class;

    protected string $name = 'categories';

    protected string $icon = 'bi-folder2-open';

    protected array $searchable = ['name', 'slug'];

    protected array $with = ['parent'];

    protected array $withCount = ['posts'];

    protected array $toggles = ['is_active', 'show_in_topics'];

    protected bool $seo = true;

    protected bool $sortable = true;

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => __('admin.f.image'), 'type' => 'image'],
            ['key' => 'name', 'label' => __('admin.f.name'), 'type' => 'trans', 'sortable' => true, 'link' => true],
            ['key' => 'slug', 'label' => __('admin.f.slug')],
            ['key' => 'parent', 'label' => __('admin.f.parent'), 'value' => fn ($c) => $c->parent?->name],
            ['key' => 'posts_count', 'label' => __('admin.nav.posts'), 'sortable' => true],
            ['key' => 'show_in_topics', 'label' => __('admin.f.show_in_topics'), 'type' => 'toggle'],
            $this->activeColumn(),
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'name', 'type' => 'text', 'trans' => true, 'required' => true],
            ['name' => 'slug', 'type' => 'slug', 'source' => 'name', 'help' => __('admin.help.slug')],
            ['name' => 'description', 'type' => 'textarea', 'trans' => true],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'show_in_topics', 'type' => 'toggle', 'side' => true, 'default' => true, 'help' => __('admin.help.show_in_topics')],
            ['name' => 'parent_id', 'type' => 'select', 'side' => true, 'label' => 'admin.f.parent',
                'options' => Category::query()->when($item, fn ($q) => $q->whereKeyNot($item->id))->get()->pluck('name', 'id')->all()],
            ['name' => 'landing_page_id', 'type' => 'select', 'side' => true, 'label' => 'admin.f.landing_page', 'help' => __('admin.help.landing_page'),
                'options' => Page::query()->get()->pluck('title', 'id')->all()],
            ['name' => 'image', 'type' => 'image', 'side' => true, 'help' => __('admin.help.category_image')],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name.ar' => 'required|string|max:191',
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('categories', 'slug')->ignore($item?->id)],
            'parent_id' => 'nullable|exists:categories,id',
            'landing_page_id' => 'nullable|exists:pages,id',
            'sort' => 'nullable|integer',
        ];
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        $this->slugFrom($item, $request, 'name');
        if ($item->parent_id && $item->parent_id == $item->id) {
            $item->parent_id = null;
        }
    }

    protected function cannotDelete(Model $item): ?string
    {
        return $item->children()->exists() ? __('admin.category_has_children') : null;
    }

    protected function frontUrl(Model $item): ?string
    {
        return $item->url();
    }
}
