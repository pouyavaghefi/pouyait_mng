
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stat_sections', function (Blueprint $table) {
            $table->id();

            // Section content
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();

            // Section appearance
            $table->string('background_color')->default('#FFFFFF');
            $table->string('title_color')->default('#0F172A');
            $table->string('description_color')->default('#64748B');
            $table->string('accent_color')->default('#2563FF');

            // Optional background
            $table->string('background_image')->nullable();

            // Layout
            $table->string('text_alignment')->default('center');
            $table->unsignedTinyInteger('columns')->default(4);
            $table->string('layout')->default('grid');

            // Decorative underline
            $table->boolean('show_underline')->default(false);
            $table->unsignedInteger('underline_width')->default(120);

            // Animation
            $table->boolean('enable_animation')->default(true);
            $table->unsignedInteger('animation_duration')
                ->default(2000);

            // Visibility
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            // Accessibility
            $table->string('section_id')->default('stats');
            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stat_sections');
    }
};
