<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, change the column to string to allow any values
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('teacher')->change();
        });
        
        // Then modify the column back to enum with all required values
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'admin', 
                'teacher', 
                'school_coordinator',
                'district_coordinator',
                'division_coordinator',
                'clmd_coordinator'
            ])->default('teacher')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to previous enum values
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'teacher', 'office head'])->default('teacher')->change();
        });
    }
};