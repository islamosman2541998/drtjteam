<?php

namespace App\Http\Controllers\Admin;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Eloquent\Model;

class CommentController extends CrudController
{
    protected string $model = Comment::class;

    protected string $name = 'comments';

    protected string $icon = 'bi-chat-left-text';

    protected array $searchable = ['name', 'email', 'body'];

    protected array $with = ['post'];

    protected array $toggles = ['is_approved'];

    protected bool $canCreate = false;

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => __('admin.f.name'), 'sortable' => true, 'link' => true],
            ['key' => 'email', 'label' => __('admin.f.email')],
            ['key' => 'body', 'label' => __('admin.f.comment'), 'limit' => 90],
            ['key' => 'post', 'label' => __('admin.single.posts'), 'value' => fn ($c) => $c->post?->title],
            ['key' => 'created_at', 'label' => __('admin.f.created_at'), 'type' => 'datetime', 'sortable' => true],
            ['key' => 'is_approved', 'label' => __('admin.f.is_approved'), 'type' => 'toggle', 'sortable' => true],
        ];
    }

    protected function filters(): array
    {
        return [
            ['name' => 'is_approved', 'label' => __('admin.f.status'), 'options' => ['1' => __('admin.approved'), '0' => __('admin.pending')]],
            ['name' => 'post_id', 'label' => __('admin.single.posts'), 'options' => Post::query()->has('comments')->get()->pluck('title', 'id')->all()],
            ['name' => 'created_at', 'type' => 'date_range', 'label' => __('admin.f.created_at')],
        ];
    }

    protected function bulkActions(): array
    {
        return ['approve' => __('admin.bulk.approve'), 'unapprove' => __('admin.bulk.unapprove')];
    }

    protected function bulkCustom(Model $item, string $action): bool
    {
        if (in_array($action, ['approve', 'unapprove'], true)) {
            $item->update(['is_approved' => $action === 'approve']);

            return true;
        }

        return false;
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'name', 'type' => 'text', 'required' => true, 'col' => 6],
            ['name' => 'email', 'type' => 'email', 'required' => true, 'col' => 6],
            ['name' => 'website', 'type' => 'url'],
            ['name' => 'body', 'type' => 'textarea', 'label' => 'admin.f.comment', 'rows' => 6, 'required' => true],
            ['name' => 'is_approved', 'type' => 'toggle', 'side' => true],
            ['name' => 'details', 'type' => 'info', 'side' => true, 'virtual' => true, 'value' => fn ($c) => $c ? array_filter([
                __('admin.single.posts') => $c->post?->title,
                __('admin.f.created_at') => $c->created_at?->format('Y-m-d H:i'),
                'IP' => $c->ip,
            ]) : null],
        ];
    }

    protected function rules(?Model $item): array
    {
        return ['name' => 'required|string|max:191', 'email' => 'required|email|max:191', 'website' => 'nullable|url|max:255', 'body' => 'required|string|max:5000'];
    }

    protected function frontUrl(Model $item): ?string
    {
        return $item->post ? $item->post->url().'#comment-'.$item->id : null;
    }
}
