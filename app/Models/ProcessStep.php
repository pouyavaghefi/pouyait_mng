
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessStep extends Model
{
    protected $fillable = [
        'process_section_id',
        'step_number',
        'title',
        'description',
        'subtitle',
        'duration',
        'icon',
        'image',
        'image_alt',
        'background_color',
        'number_color',
        'title_color',
        'description_color',
        'icon_color',
        'icon_background_color',
        'show_button',
        'button_text',
        'button_url',
        'button_new_tab',
        'is_active',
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
            'sort_order' => 'integer',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(
            ProcessSection::class,
            'process_section_id'
        );
    }
}
