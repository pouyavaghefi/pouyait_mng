
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavbarSetting extends Model
{
    protected $fillable = [
        'brand_name',
        'logo',
        'logo_dark',
        'icon',
        'logo_alt',
        'logo_width',
        'logo_height',
        'logo_url',
        'button_enabled',
        'button_text',
        'button_url',
        'button_icon',
        'button_style',
        'button_new_tab',
        'background_color',
        'text_color',
        'is_sticky',
        'is_transparent',
        'show_logo',
        'show_brand_name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'button_enabled' => 'boolean',
            'button_new_tab' => 'boolean',
            'is_sticky' => 'boolean',
            'is_transparent' => 'boolean',
            'show_logo' => 'boolean',
            'show_brand_name' => 'boolean',
            'is_active' => 'boolean',
            'logo_width' => 'integer',
            'logo_height' => 'integer',
        ];
    }
}
