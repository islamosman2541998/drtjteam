<?php

namespace App\Models;

use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    use SiteContent;

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean'];
}
