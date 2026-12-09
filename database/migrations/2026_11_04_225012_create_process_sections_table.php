
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('process_sections', function (Blueprint $table) {
            $table->id();

            // Section content
            $table->string('title')
                ->default('How We Work');

            $table->string('subtitle')->nullable();

            $table->text('description')->nullable();

            // Section appearance
            $table->string('background_color')
                ->default('#FFFFFF');

            $table->string('background_image')->nullable();

            $table->string('title_color')
                ->default('#0F172A');

            $table->string('description_color')
                ->default('#64748B');

            $table->string('accent_color')
                ->default('#2563FF');

            $table->string('line_color')
                ->default('#E2E8F0');

            // Timeline layout
            $table->string('layout')
                ->default('horizontal');

            $table->string('text_alignment')
                ->default('center');

            $table->unsignedTinyInteger('columns')
                ->default(4);

            $table->boolean('show_connector_line')
                ->default(true);

            $table->boolean('show_step_numbers')
                ->default(true);

            $table->boolean('show_icons')
                ->default(true);

            // Timeline animation
            $table->boolean('enable_animation')
                ->default(true);

            $table->string('animation_type')
                ->default('fade-up');

            $table->unsignedInteger('animation_duration')
                ->default(600);

            // Section spacing
            $table->unsignedInteger('padding_top')
                ->default(100);

            $table->unsignedInteger('padding_bottom')
                ->default(100);

            // Visibility
            $table->boolean('is_active')
                ->default(true);

            $table->unsignedInteger('sort_order')
                ->default(0);

            // Accessibility
            $table->string('section_id')
                ->default('how-we-work');

            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('process_sections');
    }
};
