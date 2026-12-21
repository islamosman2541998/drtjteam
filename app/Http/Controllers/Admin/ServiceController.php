<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use Illuminate\Database\Eloquent\Model;

class ServiceController extends CrudController
{
    protected string $model = Service::class;

    protected string $name = 'services';

    protected string $icon = 'bi-clipboard2-pulse';

    protected array $searchable = ['name'];

    protected array $withCount = ['appointments'];

    protected bool $sortable = true;

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => __('admin.f.name'), 'type' => 'trans', 'sortable' => true, 'link' => true],
            ['key' => 'appointments_count', 'label' => __('admin.nav.appointments'), 'sortable' => true],
            ['key' => 'sort', 'label' => __('admin.f.sort'), 'sortable' => true],
            $this->activeColumn(),
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'name', 'type' => 'text', 'trans' => true, 'required' => true, 'help' => __('admin.help.service')],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
        ];
    }

    protected function rules(?Model $item): array
    {
        return ['name.ar' => 'required|string|max:191', 'sort' => 'nullable|integer'];
    }

    protected function frontUrl(Model $item): ?string
    {
        return null;
    }
}
