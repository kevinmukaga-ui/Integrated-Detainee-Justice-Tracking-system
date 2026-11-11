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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('records_officer')->after('email');
            $table->foreignId('station_id')->nullable()->after('role')->constrained('stations')->nullOnDelete();
            $table->string('badge_number')->nullable()->after('station_id');
            $table->string('phone_number')->nullable()->after('badge_number');
            $table->string('institution')->default('Uganda Prisons Service')->after('phone_number');
            $table->boolean('is_active')->default(true)->after('institution');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['station_id']);
            $table->dropColumn(['role', 'station_id', 'badge_number', 'phone_number', 'institution', 'is_active']);
        });
    }
};
