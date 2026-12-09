
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();

            // Related brand section
            $table->foreignId('brand_section_id')
                ->constrained('brand_sections')
                ->cascadeOnDelete();

            // Brand details
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Logo / icon
            $table->string('logo')->nullable();
            $table->string('logo_dark')->nullable();
            $table->string('icon')->nullable();
            $table->string('logo_alt')->nullable();

            // Website link
            $table->string('website_url')->nullable();
            $table->boolean('open_new_tab')->default(true);

            // Styling
            $table->string('color')->nullable();
            $table->string('background_color')->nullable();
            $table->unsignedInteger('logo_width')->nullable();
            $table->unsignedInteger('logo_height')->nullable();

            // Classification
            $table->string('type')->default('technology');

            // Visibility and ordering
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index([
                'brand_section_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
