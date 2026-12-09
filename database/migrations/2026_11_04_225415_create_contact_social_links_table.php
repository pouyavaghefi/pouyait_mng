
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_social_links', function (Blueprint $table) {
            $table->id();

            // Related contact settings
            $table->foreignId('contact_setting_id')
                ->constrained('contact_settings')
                ->cascadeOnDelete();

            // Social platform
            $table->string('platform');
            $table->string('label')->nullable();
            $table->string('url');

            // Icon
            $table->string('icon')->nullable();
            $table->string('icon_image')->nullable();

            // Styling
            $table->string('icon_color')->nullable();
            $table->string('background_color')->nullable();

            // Link behavior
            $table->boolean('open_new_tab')->default(true);
            $table->boolean('is_active')->default(true);

            // Ordering
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index([
                'contact_setting_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_social_links');
    }
};
