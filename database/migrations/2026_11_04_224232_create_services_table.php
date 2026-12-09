
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            // Related section
            $table->foreignId('service_section_id')
                ->constrained('service_sections')
                ->cascadeOnDelete();

            // Service content
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Service icon
            $table->string('icon')->nullable();
            $table->string('icon_image')->nullable();

            // Card appearance
            $table->string('background_color')->default('#F8FAFC');
            $table->string('title_color')->default('#0F172A');
            $table->string('description_color')->default('#64748B');
            $table->string('icon_color')->default('#2563FF');
            $table->string('icon_background_color')->default('#FFFFFF');

            // CTA link
            $table->boolean('show_button')->default(true);
            $table->string('button_text')->default('Contact');
            $table->string('button_url')->default('/contact');
            $table->string('button_icon')->nullable();
            $table->string('button_color')->default('#2563FF');
            $table->boolean('button_new_tab')->default(false);

            // Display settings
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);

            // Optional styling
            $table->string('css_class')->nullable();

            // Accessibility
            $table->string('aria_label')->nullable();

            $table->timestamps();

            $table->index([
                'service_section_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
