
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_settings', function (Blueprint $table) {
            $table->id();

            // Branding
            $table->string('brand_name')->default('PouyaIT');
            $table->string('logo')->nullable();
            $table->string('logo_dark')->nullable();
            $table->string('logo_alt')->nullable();
            $table->string('logo_url')->default('/');

            $table->text('description')->nullable();

            // Copyright
            $table->string('copyright_text')
                ->default('PouyaIT. All rights reserved.');

            $table->boolean('show_current_year')
                ->default(true);

            // Background
            $table->string('background_color')
                ->default('#0F172A');

            $table->string('background_image')->nullable();

            // Colors
            $table->string('heading_color')
                ->default('#FFFFFF');

            $table->string('text_color')
                ->default('#94A3B8');

            $table->string('link_color')
                ->default('#CBD5E1');

            $table->string('link_hover_color')
                ->default('#FFFFFF');

            $table->string('accent_color')
                ->default('#2563EB');

            $table->string('border_color')
                ->default('#334155');

            // Layout
            $table->unsignedTinyInteger('menu_columns')
                ->default(3);

            $table->unsignedInteger('padding_top')
                ->default(80);

            $table->unsignedInteger('padding_bottom')
                ->default(30);

            // Display
            $table->boolean('show_logo')->default(true);
            $table->boolean('show_brand_name')->default(true);
            $table->boolean('show_description')->default(true);
            $table->boolean('show_social_links')->default(true);
            $table->boolean('show_copyright')->default(true);

            $table->boolean('is_active')->default(true);

            // Accessibility
            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_settings');
    }
};
