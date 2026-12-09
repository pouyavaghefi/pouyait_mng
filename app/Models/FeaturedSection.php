
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeaturedSection extends Model
{
    protected $fillable = [
        'badge_text',
        'subtitle',
        'title',
        'highlighted_text',
        'description',
        'background_image',
        'background_image_mobile',
        'background_image_alt',
        'background_color',
        'background_position',
        'background_size',
        'background_repeat',
        'background_fixed',
        'enable_overlay',
        'overlay_color',
        'overlay_opacity',
        'title_color',
        'description_color',
        'highlight_color',
        'layout',
        'text_alignment',
        'columns',
        'padding_top',
        'padding_bottom',
        'enable_animation',
        'animation_type',
        'show_badge',
        'is_active',
        'sort_order',
        'section_id',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'background_fixed' => 'boolean',
            'enable_overlay' => 'boolean',
            'enable_animation' => 'boolean',
            'show_badge' => 'boolean',
            'is_active' => 'boolean',
            'overlay_opacity' => 'integer',
            'columns' => 'integer',
            'padding_top' => 'integer',
            'padding_bottom' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(FeaturedItem::class)
            ->orderBy('sort_order');
    }
}
