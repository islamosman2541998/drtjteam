<?php

namespace App\Http\Controllers\Admin;

use App\Models\Clinic;
use Illuminate\Database\Eloquent\Model;

class ClinicController extends CrudController
{
    protected string $model = Clinic::class;

    protected string $name = 'clinics';

    protected string $icon = 'bi-hospital';

    protected array $searchable = ['name', 'phone', 'hours', 'day'];

    protected bool $sortable = true;

    protected function types(): array
    {
        return collect(Clinic::TYPES)->mapWithKeys(fn ($t) => [$t => __("admin.clinic_types.$t")])->all();
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => __('admin.f.name'), 'type' => 'trans', 'sortable' => true, 'link' => true],
            ['key' => 'type', 'label' => __('admin.f.type'), 'type' => 'badge', 'options' => $this->types()],
            ['key' => 'day', 'label' => __('admin.f.day'), 'type' => 'trans'],
            ['key' => 'hours', 'label' => __('admin.f.hours'), 'type' => 'trans'],
            ['key' => 'phone', 'label' => __('admin.f.phone')],
            ['key' => 'sort', 'label' => __('admin.f.sort'), 'sortable' => true],
            $this->activeColumn(),
        ];
    }

    protected function filters(): array
    {
        return [['name' => 'type', 'label' => __('admin.f.type'), 'options' => $this->types()], $this->activeFilter()];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'name', 'type' => 'text', 'trans' => true, 'required' => true],
            ['name' => 'day', 'type' => 'text', 'trans' => true, 'col' => 6],
            ['name' => 'hours', 'type' => 'text', 'trans' => true, 'col' => 6],
            ['name' => 'note', 'type' => 'textarea', 'trans' => true, 'rows' => 2],
            ['name' => 'map_url', 'type' => 'url', 'col' => 6, 'help' => __('admin.help.map_url')],
            ['name' => 'app_url', 'type' => 'url', 'col' => 6],
            ['name' => 'app_label', 'type' => 'text', 'trans' => true, 'col' => 6],
            ['name' => 'phone', 'type' => 'text', 'col' => 6],
            ['name' => 'phone_label', 'type' => 'text', 'trans' => true, 'col' => 6],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'type', 'type' => 'select', 'side' => true, 'options' => $this->types(), 'default' => 'hospital', 'placeholder' => false, 'help' => __('admin.help.clinic_type')],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name.ar' => 'required|string|max:191',
            'type' => 'required|in:'.implode(',', Clinic::TYPES),
            'map_url' => 'nullable|url|max:500',
            'app_url' => 'nullable|url|max:500',
            'phone' => 'nullable|string|max:40',
            'sort' => 'nullable|integer',
        ];
    }

    protected function frontUrl(Model $item): ?string
    {
        return lurl('contact-us');
    }
}
