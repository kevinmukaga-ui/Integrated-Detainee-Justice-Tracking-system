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
        Schema::create('court_appearances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('court_case_id')->constrained('court_cases')->cascadeOnDelete();
            $table->foreignId('detainee_id')->constrained('detainees')->cascadeOnDelete();
            $table->date('appearance_date');
            $table->time('appearance_time')->nullable();
            $table->string('hearing_type')->default('Mention');
            $table->string('appearance_status')->default('Scheduled');
            $table->string('courtroom')->nullable();
            $table->string('escort_officer_name')->nullable();
            $table->text('production_notes')->nullable();
            $table->text('adjournment_reason')->nullable();
            $table->date('next_appearance_date')->nullable();
            $table->text('outcome_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('court_appearances');
    }
};
