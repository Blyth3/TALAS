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
        // First, update existing data to match our enum values
        DB::table('users')->where('role', 'user')->update(['role' => 'teacher']);
        DB::table('users')->where('role', 'admin')->update(['role' => 'admin']);
        DB::table('users')->where('role', 'office head')->update(['role' => 'admin']);
        
        // Then modify the column to be an enum
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'teacher'])->default('teacher')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->change();
        });
    }
};