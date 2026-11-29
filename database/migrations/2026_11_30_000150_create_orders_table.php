<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 40)->unique();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('merchant_profile_id')->constrained('merchant_profiles')->cascadeOnDelete();
            $table->string('sales_model_snapshot', 30);
            $table->string('merchant_name_snapshot', 150);
            $table->string('merchant_address_snapshot', 255);
            $table->string('pickup_window_snapshot', 60);
            $table->unsignedInteger('total_amount');
            $table->string('status', 30)->default('pending_payment')->index();
            $table->string('payment_method', 40)->default('local_simulation');
            $table->string('payment_reference', 80)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('pickup_code', 16)->unique();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason', 255)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
