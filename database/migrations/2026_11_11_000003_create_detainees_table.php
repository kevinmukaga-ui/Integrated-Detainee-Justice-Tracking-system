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
        Schema::create('detainees', function (Blueprint $table) {
            $table->id();
            $table->string('prison_number', 50)->unique();
            $table->string('national_id_nin', 30)->nullable()->index();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('other_names')->nullable();
            $table->enum('gender', ['Male', 'Female']);
            $table->date('date_of_birth')->nullable();
            $table->string('nationality')->default('Ugandan');
            $table->string('district_of_origin')->nullable();
            $table->string('next_of_kin_name')->nullable();
            $table->string('next_of_kin_phone')->nullable();
            $table->date('admission_date');
            $table->date('remand_start_date')->nullable();
            $table->foreignId('station_id')->constrained('stations')->cascadeOnDelete();
            $table->string('cell_block', 50)->nullable();
            $table->enum('custody_status', ['Remand', 'Convicted', 'Transferred', 'Discharged'])->default('Remand');
            $table->string('special_category')->default('Ordinary');
            $table->text('health_notes')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('biometric_reference')->nullable()->comment('Simulated PMIS biometric token');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detainees');
    }
};
