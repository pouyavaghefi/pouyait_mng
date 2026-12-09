
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navbars', function (Blueprint $table) {
            $table->id();

            // Navigation content
            $table->string('title');
            $table->string('url')->nullable();
            $table->string('icon')->nullable();

            // Dropdown / nested navigation
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('navbars')
                ->nullOnDelete();

            // Display settings
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('open_new_tab')->default(false);

            // Optional styling
            $table->string('css_class')->nullable();

            // SEO / accessibility
            $table->string('aria_label')->nullable();
            $table->string('title_attribute')->nullable();

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navbars');
    }
};
