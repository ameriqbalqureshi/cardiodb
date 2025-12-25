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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_plan_id')->constrained()->cascadeOnDelete();
            $table->morphs('subscribable'); // clinic_id or business_id in future
            
            $table->enum('status', ['trial', 'active', 'cancelled', 'expired', 'suspended'])->default('trial');
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            // Payment tracking
            $table->decimal('amount_paid', 10, 2)->nullable();
            $table->string('payment_method')->nullable(); // stripe, paypal, bank_transfer, etc.
            $table->string('transaction_id')->nullable();
            $table->timestamp('last_payment_at')->nullable();
            $table->timestamp('next_billing_date')->nullable();
            
            // Auto-renewal
            $table->boolean('auto_renew')->default(true);
            
            // Notes
            $table->text('notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('status');
            $table->index('ends_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
