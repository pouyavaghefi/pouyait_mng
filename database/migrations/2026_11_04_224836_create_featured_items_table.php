
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('featured_items', function (Blueprint $table) {
            $table->id();

            // Related featured section
            $table->foreignId('featured_section_id')
                ->constrained('featured_sections')
                ->cascadeOnDelete();

            // Item content
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();

            // Classification
            $table->string('category')->nullable();
            $table->string('badge_text')->nullable();

            // Media
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('icon')->nullable();

            // Card appearance
            $table->string('background_color')
                ->nullable();

            $table->string('title_color')
                ->nullable();

            $table->string('description_color')
                ->nullable();

            $table->string('icon_color')
                ->nullable();

            // CTA button
            $table->boolean('show_button')
                ->default(true);

            $table->string('button_text')
                ->default('Learn More');

            $table->string('button_url')
                ->nullable();

            $table->string('button_icon')
                ->nullable();

            $table->string('button_style')
                ->default('primary');

            $table->boolean('button_new_tab')
                ->default(false);

            // Display settings
            $table->boolean('is_active')
                ->default(true);

            $table->boolean('is_featured')
                ->default(false);

            $table->unsignedInteger('sort_order')
                ->default(0);

            // Optional styling
            $table->string('css_class')->nullable();

            // Accessibility
            $table->string('aria_label')->nullable();

            $table->timestamps();

            $table->index([
                'featured_section_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('featured_items');
    }
};
