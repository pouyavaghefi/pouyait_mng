
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_ctas', function (Blueprint $table) {
            $table->id();

            // Related hero section
            $table->foreignId('hero_section_id')
                ->constrained('hero_sections')
                ->cascadeOnDelete();

            // Button content
            $table->string('text');
            $table->string('url');
            $table->string('icon')->nullable();

            // Button appearance
            $table->string('style')->default('primary');
            $table->string('size')->default('lg');
            $table->string('background_color')->nullable();
            $table->string('text_color')->nullable();
            $table->string('css_class')->nullable();

            // Button behavior
            $table->boolean('open_new_tab')->default(false);
            $table->boolean('is_active')->default(true);

            // Ordering
            $table->unsignedInteger('sort_order')->default(0);

            // Accessibility
            $table->string('aria_label')->nullable();

            $table->timestamps();

            $table->index([
                'hero_section_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_ctas');
    }
};
