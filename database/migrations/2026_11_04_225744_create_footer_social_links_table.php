
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_social_links', function (Blueprint $table) {
            $table->id();

            $table->foreignId('footer_setting_id')
                ->constrained('footer_settings')
                ->cascadeOnDelete();

            // Social network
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

            // Display
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index([
                'footer_setting_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_social_links');
    }
};
