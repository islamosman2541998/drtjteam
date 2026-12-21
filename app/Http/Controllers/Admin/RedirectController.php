<?php

namespace App\Http\Controllers\Admin;

use App\Models\Redirect;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RedirectController extends CrudController
{
    protected string $model = Redirect::class;

    protected string $name = 'redirects';

    protected string $icon = 'bi-signpost-split';

    protected array $searchable = ['from_path', 'to_url'];

    protected function columns(): array
    {
        return [
            ['key' => 'from_path', 'label' => __('admin.f.from_path'), 'sortable' => true, 'link' => true],
            ['key' => 'to_url', 'label' => __('admin.f.to_url')],
            ['key' => 'code', 'label' => __('admin.f.code'), 'type' => 'badge', 'options' => [301 => '301', 302 => '302'], 'sortable' => true],
            ['key' => 'hits', 'label' => __('admin.f.hits'), 'sortable' => true],
            $this->activeColumn(),
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'from_path', 'type' => 'text', 'required' => true, 'help' => __('admin.help.from_path'), 'dir' => 'ltr'],
            ['name' => 'to_url', 'type' => 'text', 'required' => true, 'help' => __('admin.help.to_url'), 'dir' => 'ltr'],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'code', 'type' => 'select', 'side' => true, 'options' => [301 => __('admin.redirect_301'), 302 => __('admin.redirect_302')], 'default' => 301, 'placeholder' => false],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'from_path' => ['required', 'string', 'max:191', Rule::unique('redirects', 'from_path')->ignore($item?->id)],
            'to_url' => 'required|string|max:500',
            'code' => 'required|in:301,302',
        ];
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        $path = rawurldecode(parse_url(trim($item->from_path), PHP_URL_PATH) ?: '/');
        $item->from_path = '/'.trim($path, '/');
        $item->code = (int) $item->code;
    }

    protected function frontUrl(Model $item): ?string
    {
        return url($item->from_path);
    }
}
