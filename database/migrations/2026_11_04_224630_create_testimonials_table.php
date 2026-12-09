
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();

            // Related testimonial section
            $table->foreignId('testimonial_section_id')
                ->constrained('testimonial_sections')
                ->cascadeOnDelete();

            // Review content
            $table->string('title')->nullable();
            $table->text('content');
            $table->unsignedTinyInteger('rating')->default(5);

            // Customer information
            $table->string('customer_name');
            $table->string('customer_position')->nullable();
            $table->string('company_name')->nullable();
            $table->string('company_website')->nullable();

            // Customer image
            $table->string('avatar')->nullable();
            $table->string('avatar_alt')->nullable();

            // Company branding
            $table->string('company_logo')->nullable();

            // Review metadata
            $table->date('review_date')->nullable();
            $table->string('source')->nullable();
            $table->string('source_url')->nullable();

            // Verification and moderation
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_approved')->default(false);

            // Display settings
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            // Optional styling
            $table->string('css_class')->nullable();

            $table->timestamps();

            $table->index([
                'testimonial_section_id',
                'is_active',
                'is_approved',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
