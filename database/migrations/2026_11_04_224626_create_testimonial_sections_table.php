
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonial_sections', function (Blueprint $table) {
            $table->id();

            // Section content
            $table->string('badge_text')->default('REVIEWS');
            $table->string('title')
                ->default('Trusted by Entrepreneurs');
            $table->text('description')->nullable();

            // Optional social proof
            $table->string('rating_label')->nullable();
            $table->decimal('average_rating', 3, 2)->nullable();
            $table->unsignedInteger('total_reviews')->nullable();

            // Appearance
            $table->string('background_color')
                ->default('#F8FAFC');
            $table->string('badge_color')
                ->default('#2563FF');
            $table->string('title_color')
                ->default('#0F172A');
            $table->string('description_color')
                ->default('#64748B');
            $table->string('star_color')
                ->default('#FACC15');

            // Layout
            $table->string('layout')->default('split');
            $table->string('text_alignment')->default('left');

            // Testimonial card appearance
            $table->string('card_background_color')
                ->default('#FFFFFF');
            $table->string('card_text_color')
                ->default('#0F172A');
            $table->string('quote_icon')->nullable();

            // Display settings
            $table->boolean('show_ratings')->default(true);
            $table->boolean('show_avatar')->default(true);
            $table->boolean('show_company')->default(true);
            $table->boolean('enable_slider')->default(true);
            $table->boolean('auto_play')->default(true);
            $table->unsignedInteger('slider_interval')
                ->default(5000);

            // Visibility
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            // Accessibility
            $table->string('section_id')
                ->default('testimonials');
            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonial_sections');
    }
};
