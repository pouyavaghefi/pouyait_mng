
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContactSetting extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'company_name',
        'contact_person',
        'email',
        'support_email',
        'sales_email',
        'phone',
        'phone_secondary',
        'whatsapp',
        'street_address',
        'address_line_2',
        'postal_code',
        'city',
        'province',
        'country',
        'google_maps_url',
        'google_maps_embed',
        'latitude',
        'longitude',
        'kvk_number',
        'vat_number',
        'opening_hours',
        'timezone',
        'background_color',
        'background_image',
        'title_color',
        'text_color',
        'accent_color',
        'show_email',
        'show_phone',
        'show_address',
        'show_map',
        'show_opening_hours',
        'show_social_links',
        'show_contact_form',
        'form_title',
        'form_recipient_email',
        'form_success_message',
        'is_active',
        'section_id',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'opening_hours' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'show_email' => 'boolean',
            'show_phone' => 'boolean',
            'show_address' => 'boolean',
            'show_map' => 'boolean',
            'show_opening_hours' => 'boolean',
            'show_social_links' => 'boolean',
            'show_contact_form' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(ContactSocialLink::class)
            ->orderBy('sort_order');
    }
}
