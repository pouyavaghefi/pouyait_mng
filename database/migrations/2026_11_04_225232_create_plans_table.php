
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();

            // Related section
            $table->foreignId('plan_section_id')
                ->constrained('plan_sections')
                ->cascadeOnDelete();

            // Plan information
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('subtitle')->nullable();

            // Pricing
            $table->enum('pricing_type', [
                'fixed',
                'custom',
                'free'
            ])->default('fixed');

            $table->decimal('price', 12, 2)->nullable();

            $table->string('currency', 3)
                ->default('EUR');

            $table->string('price_label')->nullable();

            $table->string('billing_period')
                ->default('per project');

            // Featured / popular plan
            $table->boolean('is_popular')
                ->default(false);

            $table->boolean('is_featured')
                ->default(false);

            $table->string('badge_text')->nullable();

            $table->string('badge_color')
                ->default('#2563FF');

            // Card appearance
            $table->string('background_color')
                ->default('#FFFFFF');

            $table->string('text_color')
                ->default('#0F172A');

            $table->string('price_color')
                ->default('#0F172A');

            $table->string('border_color')
                ->default('#E2E8F0');

            $table->string('highlight_color')
                ->default('#2563FF');

            // Optional icon
            $table->string('icon')->nullable();
            $table->string('icon_image')->nullable();

            // CTA button
            $table->boolean('show_button')
                ->default(true);

            $table->string('button_text')
                ->default('Request a Quote');

            $table->string('button_url')
                ->default('/#contact');

            $table->string('button_icon')->nullable();

            $table->string('button_style')
                ->default('primary');

            $table->string('button_color')->nullable();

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
                'plan_section_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
