<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    public const STATUSES = ['new', 'contacted', 'confirmed', 'done', 'cancelled'];

    protected $guarded = ['id'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function statusColor(): string
    {
        return ['new' => 'primary', 'contacted' => 'info', 'confirmed' => 'success', 'done' => 'secondary', 'cancelled' => 'danger'][$this->status] ?? 'light';
    }
}
