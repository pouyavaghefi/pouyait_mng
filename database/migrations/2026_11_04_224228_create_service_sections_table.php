
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_sections', function (Blueprint $table) {
            $table->id();

            // Section content
            $table->string('title')->default('Our Expertise');
            $table->text('description')->nullable();
            $table->string('subtitle')->nullable();

            // Section appearance
            $table->string('background_color')->default('#FFFFFF');
            $table->string('title_color')->default('#0F172A');
            $table->string('description_color')->default('#64748B');
            $table->string('accent_color')->default('#2563FF');

            // Decorative underline
            $table->boolean('show_underline')->default(true);
            $table->unsignedInteger('underline_width')->default(120);

            // Layout
            $table->string('text_alignment')->default('center');
            $table->unsignedTinyInteger('columns')->default(2);

            // Visibility
            $table->boolean('is_active')->default(true);

            // SEO / accessibility
            $table->string('section_id')->default('services');
            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_sections');
    }
};
