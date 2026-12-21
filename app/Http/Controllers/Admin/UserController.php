<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends CrudController
{
    protected string $model = User::class;

    protected string $name = 'users';

    protected string $icon = 'bi-people';

    protected array $searchable = ['name', 'username', 'email'];

    protected array $withCount = ['posts'];

    protected function roles(): array
    {
        return collect(User::ROLES)->mapWithKeys(fn ($r) => [$r => __("admin.roles.$r")])->all();
    }

    protected function columns(): array
    {
        return [
            ['key' => 'avatar', 'label' => __('admin.f.avatar'), 'type' => 'image'],
            ['key' => 'name', 'label' => __('admin.f.name'), 'sortable' => true, 'link' => true],
            ['key' => 'username', 'label' => __('admin.f.username'), 'sortable' => true],
            ['key' => 'email', 'label' => __('admin.f.email'), 'sortable' => true],
            ['key' => 'role', 'label' => __('admin.f.role'), 'type' => 'badge', 'options' => $this->roles()],
            ['key' => 'posts_count', 'label' => __('admin.nav.posts')],
            ['key' => 'last_login_at', 'label' => __('admin.f.last_login_at'), 'type' => 'datetime', 'sortable' => true],
            $this->activeColumn(),
        ];
    }

    protected function filters(): array
    {
        return [['name' => 'role', 'label' => __('admin.f.role'), 'options' => $this->roles()], $this->activeFilter()];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'name', 'type' => 'text', 'required' => true, 'col' => 6],
            ['name' => 'username', 'type' => 'text', 'required' => true, 'col' => 6, 'dir' => 'ltr', 'help' => __('admin.help.username')],
            ['name' => 'email', 'type' => 'email', 'required' => true, 'col' => 6, 'dir' => 'ltr'],
            ['name' => 'password', 'type' => 'password', 'col' => 6, 'required' => ! $item, 'help' => $item ? __('admin.help.password_keep') : null],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'role', 'type' => 'select', 'side' => true, 'options' => $this->roles(), 'default' => 'editor', 'placeholder' => false, 'help' => __('admin.help.role')],
            ['name' => 'avatar', 'type' => 'image', 'side' => true],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => 'required|string|max:191',
            'username' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9_.-]+$/', Rule::unique('users', 'username')->ignore($item?->id)],
            'email' => ['required', 'email', 'max:191', Rule::unique('users', 'email')->ignore($item?->id)],
            'password' => [$item ? 'nullable' : 'required', Password::min(8)->letters()->numbers()],
            'role' => 'required|in:'.implode(',', User::ROLES),
        ];
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        // Never lock yourself out.
        if ($item->exists && $item->id === auth()->id()) {
            $item->is_active = true;
            $item->role = 'admin';
        }
    }

    public function toggle(Request $request, int $id, string $field)
    {
        if ($id === auth()->id()) {
            return response()->json(['ok' => false, 'message' => __('admin.cannot_self')], 422);
        }

        return parent::toggle($request, $id, $field);
    }

    protected function cannotDelete(Model $item): ?string
    {
        return $item->id === auth()->id() ? __('admin.cannot_self') : null;
    }

    protected function bulkCustom(Model $item, string $action): bool
    {
        return false;
    }

    public function bulk(Request $request)
    {
        $request->merge(['ids' => array_values(array_diff((array) $request->input('ids'), [auth()->id()]))]);

        return parent::bulk($request);
    }
}
