
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('featured_sections', function (Blueprint $table) {
            $table->id();

            // Section content
            $table->string('badge_text')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('title');
            $table->string('highlighted_text')->nullable();
            $table->text('description')->nullable();

            // Background image management
            $table->string('background_image')->nullable();
            $table->string('background_image_mobile')->nullable();
            $table->string('background_image_alt')->nullable();

            // Background configuration
            $table->string('background_color')
                ->default('#FFFFFF');

            $table->string('background_position')
                ->default('center center');

            $table->string('background_size')
                ->default('cover');

            $table->string('background_repeat')
                ->default('no-repeat');

            $table->boolean('background_fixed')
                ->default(false);

            // Background overlay
            $table->boolean('enable_overlay')
                ->default(false);

            $table->string('overlay_color')
                ->default('#000000');

            $table->unsignedTinyInteger('overlay_opacity')
                ->default(40);

            // Typography
            $table->string('title_color')
                ->default('#0F172A');

            $table->string('description_color')
                ->default('#64748B');

            $table->string('highlight_color')
                ->default('#2563FF');

            // Layout
            $table->string('layout')
                ->default('grid');

            $table->string('text_alignment')
                ->default('center');

            $table->unsignedTinyInteger('columns')
                ->default(3);

            // Section spacing
            $table->unsignedInteger('padding_top')
                ->default(100);

            $table->unsignedInteger('padding_bottom')
                ->default(100);

            // Animation
            $table->boolean('enable_animation')
                ->default(true);

            $table->string('animation_type')
                ->default('fade-up');

            // Display settings
            $table->boolean('show_badge')
                ->default(true);

            $table->boolean('is_active')
                ->default(true);

            $table->unsignedInteger('sort_order')
                ->default(0);

            // Accessibility
            $table->string('section_id')
                ->default('featured');

            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('featured_sections');
    }
};
