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
        Schema::create('case_detainees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('court_case_id')->constrained('court_cases')->cascadeOnDelete();
            $table->foreignId('detainee_id')->constrained('detainees')->cascadeOnDelete();
            $table->string('plea')->default('Not Taken'); // Not Taken, Guilty, Not Guilty, Reserved
            $table->string('remand_warrant_number')->nullable();
            $table->date('remand_date');
            $table->date('remand_expiry_review_date')->nullable();
            $table->timestamps();

            $table->unique(['court_case_id', 'detainee_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_detainees');
    }
};
