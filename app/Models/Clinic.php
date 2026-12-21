<?php

namespace App\Models;

use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Clinic extends Model
{
    use HasTranslations, SiteContent;

    public const TYPES = ['hospital', 'hotline'];

    protected $guarded = ['id'];

    public array $translatable = ['name', 'day', 'hours', 'note', 'app_label', 'phone_label'];

    protected $casts = ['is_active' => 'boolean'];
}
