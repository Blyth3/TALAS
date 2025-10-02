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
        
        // Update existing office_head users to school_coordinator
        DB::table('users')->where('role', 'office head')->update(['role' => 'school_coordinator']);
        
        // Then modify the column back to enum with new values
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
        // Update reading coordinator roles back to office_head
        DB::table('users')->whereIn('role', [
            'school_coordinator',
            'district_coordinator', 
            'division_coordinator',
            'clmd_coordinator'
        ])->update(['role' => 'office head']);
        
        // Revert the column to the previous enum
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'teacher', 'office head'])->default('teacher')->change();
        });
    }
};
