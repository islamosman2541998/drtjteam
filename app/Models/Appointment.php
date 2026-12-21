<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    public const STATUSES = ['new', 'contacted', 'confirmed', 'done', 'cancelled'];

    protected $guarded = ['id'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /** Where the request came from: the ad campaign (utm_source), the website form, or added by hand in the dashboard. */
    public function sourceLabel(): string
    {
        if (filled($this->utm_source)) {
            return $this->utm_source;
        }

        return filled($this->source_url) || filled($this->ip) ? __('admin.source_website') : __('admin.source_dashboard');
    }

    /** Requests with no campaign source, sent from the website form ($website) or added in the dashboard. */
    public function scopeWithoutCampaign(Builder $query, bool $website): Builder
    {
        $query->where(fn ($q) => $q->whereNull('utm_source')->orWhere('utm_source', ''));

        return $website
            ? $query->where(fn ($q) => $q->whereNotNull('source_url')->where('source_url', '!=', '')->orWhereNotNull('ip'))
            : $query->where(fn ($q) => $q->whereNull('source_url')->orWhere('source_url', ''))->whereNull('ip');
    }

    public function statusColor(): string
    {
        return ['new' => 'primary', 'contacted' => 'info', 'confirmed' => 'success', 'done' => 'secondary', 'cancelled' => 'danger'][$this->status] ?? 'light';
    }
}
