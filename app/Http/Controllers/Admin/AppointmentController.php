<?php

namespace App\Http\Controllers\Admin;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AppointmentController extends CrudController
{
    protected string $model = Appointment::class;

    protected string $name = 'appointments';

    protected string $icon = 'bi-calendar2-check';

    protected array $searchable = ['name', 'email', 'phone', 'message', 'service_name'];

    protected array $with = ['service'];

    protected array $toggles = [];

    protected function statuses(): array
    {
        return collect(Appointment::STATUSES)->mapWithKeys(fn ($s) => [$s => __("admin.statuses.$s")])->all();
    }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => __('admin.f.name'), 'sortable' => true, 'link' => true],
            ['key' => 'phone', 'label' => __('admin.f.phone'), 'type' => 'phone'],
            ['key' => 'email', 'label' => __('admin.f.email')],
            ['key' => 'service', 'label' => __('admin.f.service'), 'value' => fn ($a) => $a->service?->name ?? $a->service_name],
            ['key' => 'message', 'label' => __('admin.f.message'), 'limit' => 60],
            ['key' => 'status', 'label' => __('admin.f.status'), 'type' => 'status', 'options' => $this->statuses(), 'sortable' => true],
            ['key' => 'utm_source', 'label' => __('admin.f.source'), 'value' => fn ($a) => $a->sourceLabel()],
            ['key' => 'created_at', 'label' => __('admin.f.created_at'), 'type' => 'datetime', 'sortable' => true],
        ];
    }

    protected function exportColumns(): array
    {
        return array_merge(parent::exportColumns(), [
            ['key' => 'admin_notes', 'label' => __('admin.f.admin_notes')],
            ['key' => 'utm_medium', 'label' => __('admin.f.utm_medium')],
            ['key' => 'utm_campaign', 'label' => __('admin.f.utm_campaign')],
            ['key' => 'source_url', 'label' => __('admin.f.source_url')],
            ['key' => 'locale', 'label' => __('admin.f.locale')],
            ['key' => 'ip', 'label' => 'IP'],
        ]);
    }

    protected function filters(): array
    {
        return [
            ['name' => 'status', 'label' => __('admin.f.status'), 'options' => $this->statuses()],
            ['name' => 'service_id', 'label' => __('admin.f.service'), 'options' => Service::query()->ordered()->get()->pluck('name', 'id')->all()],
            ['name' => 'utm_source', 'label' => __('admin.f.source'),
                'options' => ['@website' => __('admin.source_website'), '@dashboard' => __('admin.source_dashboard')]
                    + Appointment::query()->whereNotNull('utm_source')->where('utm_source', '!=', '')->distinct()->pluck('utm_source', 'utm_source')->all(),
                'apply' => fn ($query, $value) => match ($value) {
                    '@website' => $query->withoutCampaign(true),
                    '@dashboard' => $query->withoutCampaign(false),
                    default => $query->where('utm_source', $value),
                }],
            ['name' => 'created_at', 'type' => 'date_range', 'label' => __('admin.f.created_at')],
        ];
    }

    protected function bulkActions(): array
    {
        return collect($this->statuses())->mapWithKeys(fn ($label, $s) => ["status:$s" => __('admin.mark_as', ['status' => $label])])->all();
    }

    protected function bulkCustom(Model $item, string $action): bool
    {
        if (str_starts_with($action, 'status:') && in_array($status = substr($action, 7), Appointment::STATUSES, true)) {
            $item->update(['status' => $status]);

            return true;
        }

        return false;
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'name', 'type' => 'text', 'required' => true, 'col' => 6],
            ['name' => 'phone', 'type' => 'text', 'required' => true, 'col' => 6],
            ['name' => 'email', 'type' => 'email', 'col' => 6],
            ['name' => 'service_id', 'type' => 'select', 'label' => 'admin.f.service', 'col' => 6,
                'options' => Service::query()->ordered()->get()->pluck('name', 'id')->all()],
            ['name' => 'message', 'type' => 'textarea', 'rows' => 4],
            ['name' => 'admin_notes', 'type' => 'textarea', 'rows' => 4, 'help' => __('admin.help.admin_notes')],
            ['name' => 'status', 'type' => 'select', 'side' => true, 'options' => $this->statuses(), 'default' => 'new', 'placeholder' => false],
            ['name' => 'details', 'type' => 'info', 'side' => true, 'virtual' => true, 'value' => fn ($a) => $a ? $this->details($a) : null],
        ];
    }

    protected function details(Appointment $a): array
    {
        return array_filter([
            __('admin.f.created_at') => $a->created_at?->format('Y-m-d H:i'),
            __('admin.f.locale') => strtoupper($a->locale),
            __('admin.f.source_url') => $a->source_url,
            'UTM' => trim(implode(' / ', array_filter([$a->utm_source, $a->utm_medium, $a->utm_campaign]))),
            'IP' => $a->ip,
        ]);
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:40',
            'email' => 'nullable|email|max:191',
            'service_id' => 'nullable|exists:services,id',
            'message' => 'nullable|string|max:5000',
            'admin_notes' => 'nullable|string|max:5000',
            'status' => 'required|in:'.implode(',', Appointment::STATUSES),
        ];
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        if ($item->service_id) {
            $item->service_name = Service::find($item->service_id)?->getTranslation('name', 'ar');
        }
        $item->locale = $item->locale ?: 'ar';
    }

    /** Quick status change from the list. */
    public function status(Request $request, int $id)
    {
        $request->validate(['status' => 'required|in:'.implode(',', Appointment::STATUSES)]);
        $item = $this->find($id);
        $item->update(['status' => $request->input('status')]);

        return response()->json(['ok' => true, 'message' => __('admin.status_changed'), 'color' => $item->statusColor()]);
    }

    protected function frontUrl(Model $item): ?string
    {
        return null;
    }
}
