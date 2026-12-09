
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_features', function (Blueprint $table) {
            $table->id();

            // Related pricing plan
            $table->foreignId('plan_id')
                ->constrained('plans')
                ->cascadeOnDelete();

            // Feature content
            $table->string('title');

            $table->text('description')->nullable();

            // Feature icon
            $table->string('icon')
                ->default('bi bi-check-circle-fill');

            $table->string('icon_color')
                ->default('#2563FF');

            // Feature availability
            $table->boolean('is_included')
                ->default(true);

            // Optional emphasis
            $table->boolean('is_highlighted')
                ->default(false);

            $table->boolean('is_active')
                ->default(true);

            // Ordering
            $table->unsignedInteger('sort_order')
                ->default(0);

            $table->timestamps();

            $table->index([
                'plan_id',
                'is_active',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_features');
    }
};
