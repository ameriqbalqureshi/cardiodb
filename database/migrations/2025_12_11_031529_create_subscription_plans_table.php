<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., Free, Basic, Premium, Enterprise
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('entity_type', ['clinic', 'business']); // For future business listings
            $table->decimal('price', 10, 2)->default(0); // Monthly price
            $table->decimal('annual_price', 10, 2)->nullable(); // Annual price (discounted)
            $table->string('currency', 3)->default('USD');
            $table->integer('billing_cycle_days')->default(30); // 30 for monthly, 365 for annual
            
            // Features as JSON for flexibility
            $table->json('features'); // Array of features included
            
            // Limits
            $table->integer('max_staff')->nullable(); // Max staff members that can be listed
            $table->integer('max_services')->nullable(); // Max services that can be selected
            $table->integer('max_photos')->nullable(); // Max clinic photos (null = unlimited)
            $table->boolean('featured_listing')->default(false); // Appears in featured section
            $table->boolean('priority_placement')->default(false); // Higher in search results
            $table->boolean('analytics_access')->default(false); // Access to view statistics
            $table->boolean('social_media_links')->default(false); // Can add social media links
            $table->boolean('contact_form')->default(false); // Custom contact form
            $table->boolean('appointment_booking')->default(false); // Online booking feature
            $table->boolean('verified_badge')->default(false); // Special verified badge
            $table->boolean('custom_branding')->default(false); // Custom colors/logo
            
            $table->boolean('is_active')->default(true);
            $table->boolean('is_popular')->default(false); // Mark as popular plan
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
