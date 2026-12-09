
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_sections', function (Blueprint $table) {
            $table->id();

            // Section content
            $table->string('title')
                ->default('Transparent Investment');

            $table->string('subtitle')->nullable();

            $table->text('description')->nullable();

            // Background
            $table->string('background_color')
                ->default('#FFFFFF');

            $table->string('background_image')->nullable();

            // Typography
            $table->string('title_color')
                ->default('#0F172A');

            $table->string('description_color')
                ->default('#64748B');

            $table->string('accent_color')
                ->default('#2563FF');

            // Layout
            $table->string('layout')->default('grid');

            $table->unsignedTinyInteger('columns')
                ->default(3);

            $table->string('text_alignment')
                ->default('center');

            // Spacing
            $table->unsignedInteger('padding_top')
                ->default(100);

            $table->unsignedInteger('padding_bottom')
                ->default(100);

            // Animation
            $table->boolean('enable_animation')
                ->default(true);

            $table->string('animation_type')
                ->default('fade-up');

            // Display
            $table->boolean('is_active')
                ->default(true);

            $table->unsignedInteger('sort_order')
                ->default(0);

            // Accessibility
            $table->string('section_id')
                ->default('plans');

            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_sections');
    }
};
