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
        Schema::create('releases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detainee_id')->constrained('detainees')->cascadeOnDelete();
            $table->foreignId('court_case_id')->nullable()->constrained('court_cases')->nullOnDelete();
            $table->date('release_date');
            $table->string('release_type'); // Bail Granted, Acquitted, Charges Withdrawn, Sentence Completed, Presidential Pardon
            $table->string('release_warrant_number')->nullable();
            $table->string('issuing_court')->nullable();
            $table->string('verified_by_officer')->nullable();
            $table->text('discharge_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('releases');
    }
};
