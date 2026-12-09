
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_menu_groups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('footer_setting_id')
                ->constrained('footer_settings')
                ->cascadeOnDelete();

            // Group content
            $table->string('title');
            $table->string('slug');

            $table->text('description')->nullable();

            // Appearance
            $table->string('icon')->nullable();
            $table->string('title_color')->nullable();

            // Display
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(['footer_setting_id', 'slug']);

            $table->index([
                'footer_setting_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_menu_groups');
    }
};
