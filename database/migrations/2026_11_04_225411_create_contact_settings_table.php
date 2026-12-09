
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_settings', function (Blueprint $table) {
            $table->id();

            // Section content
            $table->string('title')->default('Contact Us');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();

            // Business information
            $table->string('company_name')->default('PouyaIT');
            $table->string('contact_person')->nullable();

            // Email addresses
            $table->string('email')->nullable();
            $table->string('support_email')->nullable();
            $table->string('sales_email')->nullable();

            // Phone numbers
            $table->string('phone')->nullable();
            $table->string('phone_secondary')->nullable();
            $table->string('whatsapp')->nullable();

            // Physical address
            $table->string('street_address')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('country')->default('Netherlands');

            // Google Maps
            $table->string('google_maps_url')->nullable();
            $table->text('google_maps_embed')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Business registration
            $table->string('kvk_number')->nullable();
            $table->string('vat_number')->nullable();

            // Opening hours
            $table->json('opening_hours')->nullable();
            $table->string('timezone')->default('Europe/Amsterdam');

            // Contact section appearance
            $table->string('background_color')
                ->default('#FFFFFF');

            $table->string('background_image')->nullable();

            $table->string('title_color')
                ->default('#0F172A');

            $table->string('text_color')
                ->default('#64748B');

            $table->string('accent_color')
                ->default('#2563FF');

            // Display options
            $table->boolean('show_email')->default(true);
            $table->boolean('show_phone')->default(true);
            $table->boolean('show_address')->default(true);
            $table->boolean('show_map')->default(false);
            $table->boolean('show_opening_hours')->default(true);
            $table->boolean('show_social_links')->default(true);

            // Contact form settings
            $table->boolean('show_contact_form')->default(true);
            $table->string('form_title')->default('Send a Message');
            $table->string('form_recipient_email')->nullable();
            $table->string('form_success_message')
                ->default('Thank you! Your message has been sent.');

            // Visibility
            $table->boolean('is_active')->default(true);

            // Accessibility
            $table->string('section_id')->default('contact');
            $table->string('aria_label')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};
