
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanSection extends Model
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
        'layout',
        'columns',
        'text_alignment',
        'padding_top',
        'padding_bottom',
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
            'columns' => 'integer',
            'padding_top' => 'integer',
            'padding_bottom' => 'integer',
            'enable_animation' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function plans(): HasMany
    {
        return $this->hasMany(Plan::class)
            ->orderBy('sort_order');
    }
}
