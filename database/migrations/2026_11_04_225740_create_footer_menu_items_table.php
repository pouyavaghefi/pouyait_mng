
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_menu_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('footer_menu_group_id')
                ->constrained('footer_menu_groups')
                ->cascadeOnDelete();

            // Menu link
            $table->string('title');
            $table->string('url');

            // Optional icon
            $table->string('icon')->nullable();

            // Link behavior
            $table->boolean('open_new_tab')->default(false);

            // Styling
            $table->string('css_class')->nullable();

            // Accessibility
            $table->string('aria_label')->nullable();

            // Display
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index([
                'footer_menu_group_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_menu_items');
    }
};
