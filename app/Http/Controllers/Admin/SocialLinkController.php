<?php

namespace App\Http\Controllers\Admin;

use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Model;

class SocialLinkController extends CrudController
{
    protected string $model = SocialLink::class;

    protected string $name = 'social-links';

    protected string $icon = 'bi-share';

    protected array $searchable = ['platform', 'url'];

    protected array $toggles = ['is_active', 'in_header', 'in_footer', 'in_doctor', 'in_treatments', 'in_booking'];

    protected bool $sortable = true;

    public const ICONS = [
        'fab fa-facebook-f' => 'Facebook', 'fab fa-facebook' => 'Facebook (circle)', 'fab fa-twitter' => 'Twitter / X', 'fab fa-instagram' => 'Instagram',
        'fab fa-snapchat' => 'Snapchat', 'fab fa-snapchat-ghost' => 'Snapchat (ghost)', 'fab fa-tiktok' => 'TikTok', 'fab fa-youtube' => 'YouTube',
        'fab fa-linkedin-in' => 'LinkedIn', 'fab fa-whatsapp' => 'WhatsApp', 'fab fa-telegram-plane' => 'Telegram', 'fas fa-envelope' => 'Email',
        'fas fa-phone' => 'Phone', 'fas fa-phone-alt' => 'Phone (alt)', 'fab fa-google' => 'Google', 'fas fa-map-marker-alt' => 'Map', 'fas fa-globe' => 'Website',
    ];

    protected function columns(): array
    {
        $cols = [
            ['key' => 'platform', 'label' => __('admin.f.platform'), 'sortable' => true, 'link' => true],
            ['key' => 'url', 'label' => __('admin.f.link'), 'limit' => 50],
        ];
        foreach (SocialLink::PLACES as $place) {
            $cols[] = ['key' => $place, 'label' => __("admin.f.$place"), 'type' => 'toggle'];
        }
        $cols[] = $this->activeColumn();

        return $cols;
    }

    protected function fields(?Model $item): array
    {
        $fields = [
            ['name' => 'platform', 'type' => 'text', 'required' => true, 'col' => 6],
            ['name' => 'icon', 'type' => 'select', 'col' => 6, 'options' => self::ICONS, 'required' => true, 'placeholder' => false],
            ['name' => 'url', 'type' => 'text', 'label' => 'admin.f.link', 'required' => true, 'help' => __('admin.help.social_url')],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
        ];
        foreach (SocialLink::PLACES as $place) {
            $fields[] = ['name' => $place, 'type' => 'toggle', 'side' => true];
        }
        $fields[] = ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0];
        $fields[] = ['name' => 'booking_sort', 'type' => 'number', 'side' => true, 'default' => 0];

        return $fields;
    }

    protected function rules(?Model $item): array
    {
        return [
            'platform' => 'required|string|max:60',
            'icon' => 'required|string|max:60',
            'url' => ['required', 'string', 'max:500', 'regex:#^(https?://|mailto:|tel:)#i'],
            'sort' => 'nullable|integer',
            'booking_sort' => 'nullable|integer',
        ];
    }

    protected function frontUrl(Model $item): ?string
    {
        return $item->url;
    }
}
