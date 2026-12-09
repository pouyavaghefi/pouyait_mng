
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProcessSection extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'background_color',
        'background_image',
        'title_color',
        'description_color',
        'accent_color',
        'line_color',
        'layout',
        'text_alignment',
        'columns',
        'show_connector_line',
        'show_step_numbers',
        'show_icons',
        'enable_animation',
        'animation_type',
        'animation_duration',
        'padding_top',
        'padding_bottom',
        'is_active',
        'sort_order',
        'section_id',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'columns' => 'integer',
            'show_connector_line' => 'boolean',
            'show_step_numbers' => 'boolean',
            'show_icons' => 'boolean',
            'enable_animation' => 'boolean',
            'animation_duration' => 'integer',
            'padding_top' => 'integer',
            'padding_bottom' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function steps(): HasMany
    {
        return $this->hasMany(ProcessStep::class)
            ->orderBy('sort_order');
    }
}
