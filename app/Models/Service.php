
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = [
        'service_section_id',
        'title',
        'slug',
        'description',
        'icon',
        'icon_image',
        'background_color',
        'title_color',
        'description_color',
        'icon_color',
        'icon_background_color',
        'show_button',
        'button_text',
        'button_url',
        'button_icon',
        'button_color',
        'button_new_tab',
        'sort_order',
        'is_active',
        'is_featured',
        'css_class',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'show_button' => 'boolean',
            'button_new_tab' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(
            ServiceSection::class,
            'service_section_id'
        );
    }
}
