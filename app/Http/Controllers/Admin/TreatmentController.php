<?php

namespace App\Http\Controllers\Admin;

use App\Models\Treatment;
use Illuminate\Database\Eloquent\Model;

class TreatmentController extends CrudController
{
    protected string $model = Treatment::class;

    protected string $name = 'treatments';

    protected string $icon = 'bi-heart-pulse';

    protected array $searchable = ['title', 'description'];

    protected bool $sortable = true;

    protected function columns(): array
    {
        return [
            ['key' => 'icon', 'label' => __('admin.f.icon'), 'type' => 'image'],
            ['key' => 'title', 'label' => __('admin.f.title'), 'type' => 'trans', 'sortable' => true, 'link' => true],
            ['key' => 'description', 'label' => __('admin.f.description'), 'type' => 'trans', 'limit' => 80],
            ['key' => 'sort', 'label' => __('admin.f.sort'), 'sortable' => true],
            $this->activeColumn(),
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'trans' => true, 'required' => true],
            ['name' => 'description', 'type' => 'textarea', 'trans' => true, 'rows' => 5],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'icon', 'type' => 'image', 'side' => true, 'help' => __('admin.help.treatment_icon')],
            ['name' => 'icon_hover', 'type' => 'image', 'side' => true, 'help' => __('admin.help.treatment_icon_hover')],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
        ];
    }

    protected function rules(?Model $item): array
    {
        return ['title.ar' => 'required|string|max:191', 'sort' => 'nullable|integer'];
    }

    protected function frontUrl(Model $item): ?string
    {
        return lurl().'#treatments';
    }
}
