<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchant_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('merchant_application_id')->nullable()->constrained('merchant_applications')->nullOnDelete();
            $table->string('business_name', 150);
            $table->string('business_category', 80);
            $table->string('phone', 30);
            $table->string('address', 255);
            $table->string('district', 80);
            $table->string('operational_hours', 120);
            $table->text('description')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->boolean('is_open')->default(true);
            $table->string('active_sales_model', 30)->default('surprise_bag');
            $table->string('pending_sales_model', 30)->nullable();
            $table->date('pending_model_effective_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_profiles');
    }
};
