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
        Schema::create('court_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number', 60)->unique();
            $table->string('police_file_number', 60)->nullable();
            $table->string('court_name');
            $table->string('presiding_officer')->nullable();
            $table->enum('offense_category', ['Capital', 'Non-Capital'])->default('Non-Capital');
            $table->string('charge_title');
            $table->text('charge_particulars')->nullable();
            $table->string('prosecution_station')->nullable();
            $table->string('prosecutor_name')->nullable();
            $table->string('defense_counsel')->nullable();
            $table->boolean('has_legal_aid')->default(false);
            $table->date('filing_date')->nullable();
            $table->string('case_status')->default('Pre-Trial Remand');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('court_cases');
    }
};
