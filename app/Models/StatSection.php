
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatSection extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'background_color',
        'title_color',
        'description_color',
        'accent_color',
        'background_image',
        'text_alignment',
        'columns',
        'layout',
        'show_underline',
        'underline_width',
        'enable_animation',
        'animation_duration',
        'is_active',
        'sort_order',
        'section_id',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'show_underline' => 'boolean',
            'enable_animation' => 'boolean',
            'is_active' => 'boolean',
            'columns' => 'integer',
            'sort_order' => 'integer',
            'animation_duration' => 'integer',
        ];
    }

    public function stats(): HasMany
    {
        return $this->hasMany(Stat::class)
            ->orderBy('sort_order');
    }
}
