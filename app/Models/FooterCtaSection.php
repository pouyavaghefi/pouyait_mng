
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FooterCtaSection extends Model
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
        'enable_overlay',
        'overlay_color',
        'overlay_opacity',
        'title_color',
        'description_color',
        'highlight_color',
        'layout',
        'text_alignment',
        'padding_top',
        'padding_bottom',
        'border_radius',
        'show_badge',
        'enable_animation',
        'animation_type',
        'is_active',
        'sort_order',
        'section_id',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'enable_overlay' => 'boolean',
            'overlay_opacity' => 'integer',
            'show_badge' => 'boolean',
            'enable_animation' => 'boolean',
            'is_active' => 'boolean',
            'padding_top' => 'integer',
            'padding_bottom' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function buttons(): HasMany
    {
        return $this->hasMany(FooterCtaButton::class)
            ->orderBy('sort_order');
    }
}
