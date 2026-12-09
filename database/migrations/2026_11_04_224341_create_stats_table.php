
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stats', function (Blueprint $table) {
            $table->id();

            // Related stats section
            $table->foreignId('stat_section_id')
                ->constrained('stat_sections')
                ->cascadeOnDelete();

            // Statistic content
            $table->string('label');
            $table->decimal('value', 15, 2)->default(0);

            // Number formatting
            $table->string('prefix')->nullable();
            $table->string('suffix')->nullable();
            $table->unsignedTinyInteger('decimal_places')
                ->default(0);

            // Optional description
            $table->text('description')->nullable();

            // Icon
            $table->string('icon')->nullable();
            $table->string('icon_image')->nullable();

            // Card appearance
            $table->string('background_color')->nullable();
            $table->string('value_color')->default('#2563FF');
            $table->string('label_color')->default('#0F172A');
            $table->string('icon_color')->nullable();
            $table->string('icon_background_color')->nullable();

            // Display options
            $table->boolean('show_icon')->default(true);
            $table->boolean('show_description')->default(false);

            // Animation settings
            $table->boolean('enable_counter')->default(true);
            $table->unsignedInteger('counter_duration')
                ->nullable();

            // Ordering and visibility
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            // Optional styling
            $table->string('css_class')->nullable();

            // Accessibility
            $table->string('aria_label')->nullable();

            $table->timestamps();

            $table->index([
                'stat_section_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stats');
    }
};
