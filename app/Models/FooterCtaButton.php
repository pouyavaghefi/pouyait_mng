
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FooterCtaButton extends Model
{
    protected $fillable = [
        'footer_cta_section_id',
        'text',
        'url',
        'icon',
        'style',
        'size',
        'background_color',
        'text_color',
        'border_color',
        'css_class',
        'open_new_tab',
        'is_active',
        'sort_order',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'open_new_tab' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(
            FooterCtaSection::class,
            'footer_cta_section_id'
        );
    }
}
