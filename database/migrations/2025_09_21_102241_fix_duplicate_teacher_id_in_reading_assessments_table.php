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
        Schema::table('reading_assessments', function (Blueprint $table) {
            // Drop the duplicate teacher_id column and its foreign key if it exists
            if (Schema::hasColumn('reading_assessments', 'teacher_id')) {
                // Drop foreign key constraint first
                $table->dropForeign(['teacher_id']);
                $table->dropColumn('teacher_id');
            }
            
            // Rename user_id to teacher_id
            $table->renameColumn('user_id', 'teacher_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reading_assessments', function (Blueprint $table) {
            // Rename teacher_id back to user_id
            $table->renameColumn('teacher_id', 'user_id');
        });
    }
};
