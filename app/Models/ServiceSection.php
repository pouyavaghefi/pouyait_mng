
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceSection extends Model
{
    protected $fillable = [
        'title',
        'description',
        'subtitle',
        'background_color',
        'title_color',
        'description_color',
        'accent_color',
        'show_underline',
        'underline_width',
        'text_alignment',
        'columns',
        'is_active',
        'section_id',
        'aria_label',
    ];

    protected function casts(): array
    {
        return [
            'show_underline' => 'boolean',
            'is_active' => 'boolean',
            'columns' => 'integer',
            'underline_width' => 'integer',
        ];
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class)
            ->orderBy('sort_order');
    }
}
