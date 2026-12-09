
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeaturedItem extends Model
{
    protected $fillable = [
        'featured_section_id',
        'title',
        'slug',
        'subtitle',
        'description',
        'category',
        'badge_text',
        'image',
        'image_alt',
        'icon',
        'background_color',
        'title_color',
        'description_color',
        'icon_color',
        'show_button',
        'button_text',
        'button_url',
        'button_icon',
        'button_style',
        'button_new_tab',
        'is_active',
        'is_featured',
        'sort_order',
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
            FeaturedSection::class,
            'featured_section_id'
        );
    }
}
