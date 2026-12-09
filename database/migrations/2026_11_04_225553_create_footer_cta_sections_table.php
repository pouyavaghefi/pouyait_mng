
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_cta_sections', function (Blueprint $table) {
            $table->id();

            // Section content
            $table->string('badge_text')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('title')
                ->default('Ready to Start Your Project?');
            $table->string('highlighted_text')->nullable();
            $table->text('description')->nullable();

            // Background images
            $table->string('background_image')->nullable();
            $table->string('background_image_mobile')->nullable();
            $table->string('background_image_alt')->nullable();

            // Background appearance
            $table->string('background_color')
                ->default('#0F172A');

            $table->string('background_position')
                ->default('center center');

            $table->string('background_size')
                ->default('cover');

            $table->string('background_repeat')
                ->default('no-repeat');

            // Overlay
            $table->boolean('enable_overlay')
                ->default(false);

            $table->string('overlay_color')
                ->default('#000000');

            $table->unsignedTinyInteger('overlay_opacity')
                ->default(40);

            // Typography
            $table->string('title_color')
                ->default('#FFFFFF');

            $table->string('description_color')
                ->default('#CBD5E1');

            $table->string('highlight_color')
                ->default('#60A5FA');

            // Layout
            $table->string('layout')
                ->default('centered');

            $table->string('text_alignment')
                ->default('center');

            // Spacing
            $table->unsignedInteger('padding_top')
                ->default(100);

            $table->unsignedInteger('padding_bottom')
                ->default(100);

            // Optional decorative styling
            $table->string('border_radius')
                ->default('0');

            $table->boolean('show_badge')
                ->default(false);

            // Animation
            $table->boolean('enable_animation')
                ->default(true);

            $table->string('animation_type')
                ->default('fade-up');

            // Visibility
            $table->boolean('is_active')
                ->default(true);

            $table->unsignedInteger('sort_order')
                ->default(0);

            // Accessibility
            $table->string('section_id')
                ->default('footer-cta');

            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_cta_sections');
    }
};
