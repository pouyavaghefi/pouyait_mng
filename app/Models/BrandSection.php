
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BrandSection extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'grayscale' => 'boolean',
            'enable_hover_color' => 'boolean',
            'enable_animation' => 'boolean',
            'is_active' => 'boolean',
            'columns' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function brands(): HasMany
    {
        return $this->hasMany(Brand::class)
            ->orderBy('sort_order');
    }
}
