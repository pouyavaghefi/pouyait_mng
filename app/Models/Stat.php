
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stat extends Model
{
    protected $fillable = [
        'stat_section_id',
        'label',
        'value',
        'prefix',
        'suffix',
        'decimal_places',
        'description',
        'icon',
        'icon_image',
        'background_color',
        'value_color',
        'label_color',
        'icon_color',
        'icon_background_color',
        'show_icon',
        'show_description',
        'enable_counter',
        'counter_duration',
        'sort_order',
        'is_active',
        'css_class',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'decimal_places' => 'integer',
            'show_icon' => 'boolean',
            'show_description' => 'boolean',
            'enable_counter' => 'boolean',
            'counter_duration' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(
            StatSection::class,
            'stat_section_id'
        );
    }
}
