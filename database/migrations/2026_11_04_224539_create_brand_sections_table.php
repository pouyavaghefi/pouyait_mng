
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_sections', function (Blueprint $table) {
            $table->id();

            // Section content
            $table->string('title')
                ->default('Technology Partners');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();

            // Appearance
            $table->string('background_color')
                ->default('#F8FAFC');
            $table->string('title_color')
                ->default('#94A3B8');

            // Layout
            $table->string('layout')->default('grid');
            $table->unsignedTinyInteger('columns')->default(5);
            $table->string('text_alignment')->default('center');

            // Logo styling
            $table->unsignedInteger('logo_width')->default(120);
            $table->unsignedInteger('logo_height')->default(60);
            $table->boolean('grayscale')->default(true);
            $table->boolean('enable_hover_color')->default(true);

            // Animation
            $table->boolean('enable_animation')->default(false);
            $table->unsignedInteger('animation_speed')
                ->default(3000);

            // Visibility
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            // Accessibility
            $table->string('section_id')
                ->default('technology-partners');
            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_sections');
    }
};
