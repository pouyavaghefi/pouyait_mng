
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('process_steps', function (Blueprint $table) {
            $table->id();

            // Related process section
            $table->foreignId('process_section_id')
                ->constrained('process_sections')
                ->cascadeOnDelete();

            // Step content
            $table->string('step_number');
            $table->string('title');
            $table->text('description')->nullable();

            // Optional additional information
            $table->string('subtitle')->nullable();
            $table->string('duration')->nullable();

            // Step icon and image
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();

            // Step appearance
            $table->string('background_color')->nullable();
            $table->string('number_color')
                ->default('#2563FF');

            $table->string('title_color')
                ->default('#0F172A');

            $table->string('description_color')
                ->default('#64748B');

            $table->string('icon_color')
                ->default('#2563FF');

            $table->string('icon_background_color')
                ->default('#EFF6FF');

            // Optional step link
            $table->boolean('show_button')
                ->default(false);

            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->boolean('button_new_tab')
                ->default(false);

            // Display settings
            $table->boolean('is_active')
                ->default(true);

            $table->unsignedInteger('sort_order')
                ->default(0);

            // Optional styling
            $table->string('css_class')->nullable();

            // Accessibility
            $table->string('aria_label')->nullable();

            $table->timestamps();

            $table->index([
                'process_section_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('process_steps');
    }
};
