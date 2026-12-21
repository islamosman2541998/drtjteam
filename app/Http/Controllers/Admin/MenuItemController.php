<?php

namespace App\Http\Controllers\Admin;

use App\Models\MenuItem;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;

class MenuItemController extends CrudController
{
    protected string $model = MenuItem::class;

    protected string $name = 'menu-items';

    protected string $icon = 'bi-menu-button-wide';

    protected array $searchable = ['label', 'url'];

    protected array $with = ['page'];

    protected array $toggles = ['is_active', 'new_tab'];

    protected bool $sortable = true;

    protected function locations(): array
    {
        return collect(MenuItem::LOCATIONS)->mapWithKeys(fn ($l) => [$l => __("admin.menu_locations.$l")])->all();
    }

    protected function columns(): array
    {
        return [
            ['key' => 'label', 'label' => __('admin.f.label'), 'type' => 'trans', 'link' => true],
            ['key' => 'location', 'label' => __('admin.f.location'), 'type' => 'badge', 'options' => $this->locations(), 'sortable' => true],
            ['key' => 'href', 'label' => __('admin.f.link'), 'value' => fn ($m) => rawurldecode($m->href())],
            ['key' => 'sort', 'label' => __('admin.f.sort'), 'sortable' => true],
            ['key' => 'new_tab', 'label' => __('admin.f.new_tab'), 'type' => 'toggle'],
            $this->activeColumn(),
        ];
    }

    protected function filters(): array
    {
        return [['name' => 'location', 'label' => __('admin.f.location'), 'options' => $this->locations()], $this->activeFilter()];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'label', 'type' => 'text', 'trans' => true, 'required' => true],
            ['name' => 'page_id', 'type' => 'select', 'label' => 'admin.f.page', 'col' => 6, 'help' => __('admin.help.menu_page'),
                'options' => Page::query()->get()->pluck('title', 'id')->all()],
            ['name' => 'url', 'type' => 'text', 'col' => 6, 'label' => 'admin.f.link', 'help' => __('admin.help.menu_url')],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'location', 'type' => 'select', 'side' => true, 'options' => $this->locations(), 'default' => 'header', 'placeholder' => false],
            ['name' => 'new_tab', 'type' => 'toggle', 'side' => true],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'label.ar' => 'required|string|max:191',
            'page_id' => 'nullable|required_without:url|exists:pages,id',
            'url' => 'nullable|required_without:page_id|string|max:500',
            'location' => 'required|in:'.implode(',', MenuItem::LOCATIONS),
            'sort' => 'nullable|integer',
        ];
    }

    protected function frontUrl(Model $item): ?string
    {
        return $item->href();
    }
}
