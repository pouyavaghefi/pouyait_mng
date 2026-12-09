
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FooterMenuItem extends Model
{
    protected $fillable = [
        'footer_menu_group_id',
        'title',
        'url',
        'icon',
        'open_new_tab',
        'css_class',
        'aria_label',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'open_new_tab' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(
            FooterMenuGroup::class,
            'footer_menu_group_id'
        );
    }
}
