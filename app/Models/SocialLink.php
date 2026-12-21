<?php

namespace App\Models;

use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use SiteContent;

    public const PLACES = ['in_header', 'in_footer', 'in_doctor', 'in_treatments', 'in_booking'];

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean', 'in_header' => 'boolean', 'in_footer' => 'boolean',
        'in_doctor' => 'boolean', 'in_treatments' => 'boolean', 'in_booking' => 'boolean',
    ];

    /** Elementor class suffix, e.g. facebook-f */
    public function slug(): string
    {
        return preg_replace('/^(fab|fas|far|auxicon)\s+(fa-)?/', '', $this->icon);
    }
}
