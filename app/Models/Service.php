<?php

namespace App\Models;

use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Service extends Model
{
    use HasTranslations, SiteContent;

    protected $guarded = ['id'];

    public array $translatable = ['name'];

    protected $casts = ['is_active' => 'boolean'];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
