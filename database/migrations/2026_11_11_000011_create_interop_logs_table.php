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
        Schema::create('interop_logs', function (Blueprint $table) {
            $table->id();
            $table->string('external_system'); // PMIS, ECCMIS, PROCAMIS
            $table->enum('direction', ['INCOMING', 'OUTGOING']);
            $table->string('event_type'); // CASE_UPDATE, HEARING_SCHEDULED, ADJOURNMENT, REMAND_SYNC, RELEASE_ORDER
            $table->string('reference_number')->nullable();
            $table->text('payload')->nullable();
            $table->string('status')->default('SUCCESS');
            $table->text('response_message')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interop_logs');
    }
};
