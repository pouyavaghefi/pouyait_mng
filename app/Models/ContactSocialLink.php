
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactSocialLink extends Model
{
    protected $fillable = [
        'contact_setting_id',
        'platform',
        'label',
        'url',
        'icon',
        'icon_image',
        'icon_color',
        'background_color',
        'open_new_tab',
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

    public function contactSetting(): BelongsTo
    {
        return $this->belongsTo(
            ContactSetting::class,
            'contact_setting_id'
        );
    }
}
