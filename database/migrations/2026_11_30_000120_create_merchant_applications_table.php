<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchant_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('business_name', 150);
            $table->string('business_category', 80);
            $table->string('owner_name', 120);
            $table->string('phone', 30);
            $table->string('address', 255);
            $table->string('district', 80);
            $table->string('operational_hours', 120);
            $table->text('supporting_notes')->nullable();
            $table->string('supporting_document_path', 255)->nullable();
            $table->string('status', 40)->default('pending_verification')->index();
            $table->timestamp('survey_scheduled_at')->nullable();
            $table->text('survey_notes')->nullable();
            $table->text('review_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_applications');
    }
};
