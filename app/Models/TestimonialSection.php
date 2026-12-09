
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestimonialSection extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'average_rating' => 'decimal:2',
            'show_ratings' => 'boolean',
            'show_avatar' => 'boolean',
            'show_company' => 'boolean',
            'enable_slider' => 'boolean',
            'auto_play' => 'boolean',
            'is_active' => 'boolean',
            'slider_interval' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class)
            ->orderBy('sort_order');
    }
}
