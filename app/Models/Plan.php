
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'plan_section_id',
        'name',
        'slug',
        'description',
        'subtitle',
        'pricing_type',
        'price',
        'currency',
        'price_label',
        'billing_period',
        'is_popular',
        'is_featured',
        'badge_text',
        'badge_color',
        'background_color',
        'text_color',
        'price_color',
        'border_color',
        'highlight_color',
        'icon',
        'icon_image',
        'show_button',
        'button_text',
        'button_url',
        'button_icon',
        'button_style',
        'button_color',
        'button_new_tab',
        'is_active',
        'sort_order',
        'css_class',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_popular' => 'boolean',
            'is_featured' => 'boolean',
            'show_button' => 'boolean',
            'button_new_tab' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(
            PlanSection::class,
            'plan_section_id'
        );
    }

    public function features(): HasMany
    {
        return $this->hasMany(PlanFeature::class)
            ->orderBy('sort_order');
    }
}
