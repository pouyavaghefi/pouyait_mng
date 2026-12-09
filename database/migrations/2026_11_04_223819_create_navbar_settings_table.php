
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navbar_settings', function (Blueprint $table) {
            $table->id();

            // Branding
            $table->string('brand_name')->nullable();
            $table->string('logo')->nullable();
            $table->string('logo_dark')->nullable();
            $table->string('icon')->nullable();
            $table->string('logo_alt')->nullable();

            // Logo settings
            $table->unsignedInteger('logo_width')->nullable();
            $table->unsignedInteger('logo_height')->nullable();
            $table->string('logo_url')->default('/');

            // Navbar CTA button
            $table->boolean('button_enabled')->default(true);
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->string('button_icon')->nullable();
            $table->string('button_style')->default('primary');
            $table->boolean('button_new_tab')->default(false);

            // Navbar appearance
            $table->string('background_color')->nullable();
            $table->string('text_color')->nullable();
            $table->boolean('is_sticky')->default(true);
            $table->boolean('is_transparent')->default(false);

            // Visibility
            $table->boolean('show_logo')->default(true);
            $table->boolean('show_brand_name')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navbar_settings');
    }
};
