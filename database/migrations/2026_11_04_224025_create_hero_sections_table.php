
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();

            // Main content
            $table->string('badge_text')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('title');
            $table->string('highlighted_text')->nullable();
            $table->text('description')->nullable();

            // Media
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('background_image')->nullable();
            $table->string('background_video')->nullable();

            // Layout
            $table->string('layout')->default('split');
            $table->string('text_alignment')->default('left');
            $table->string('image_position')->default('right');

            // Appearance
            $table->string('background_color')->nullable();
            $table->string('text_color')->nullable();
            $table->string('highlight_color')->nullable();
            $table->string('overlay_color')->nullable();
            $table->unsignedTinyInteger('overlay_opacity')
                ->default(0);

            // Display settings
            $table->boolean('show_badge')->default(true);
            $table->boolean('show_image')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            // SEO / accessibility
            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_sections');
    }
};
