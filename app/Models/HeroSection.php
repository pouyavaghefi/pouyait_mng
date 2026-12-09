
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HeroSection extends Model
{
    protected $fillable = [
        'badge_text',
        'subtitle',
        'title',
        'highlighted_text',
        'description',
        'image',
        'image_alt',
        'background_image',
        'background_video',
        'layout',
        'text_alignment',
        'image_position',
        'background_color',
        'text_color',
        'highlight_color',
        'overlay_color',
        'overlay_opacity',
        'show_badge',
        'show_image',
        'is_active',
        'sort_order',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'show_badge' => 'boolean',
            'show_image' => 'boolean',
            'is_active' => 'boolean',
            'overlay_opacity' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function ctas(): HasMany
    {
        return $this->hasMany(HeroCta::class)
            ->orderBy('sort_order');
    }
}
