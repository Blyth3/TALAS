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
        Schema::table('reading_assessments', function (Blueprint $table) {
            // Add teacher_id if it doesn't exist
            if (!Schema::hasColumn('reading_assessments', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable()->after('class_room_id');
                $table->foreign('teacher_id')->references('id')->on('users')->onDelete('set null');
            }
            
            // Add reading_level if it doesn't exist
            if (!Schema::hasColumn('reading_assessments', 'reading_level')) {
                $table->string('reading_level')->nullable()->after('teacher_id');
            }
            
            // Add reading_time_taken if it doesn't exist
            if (!Schema::hasColumn('reading_assessments', 'reading_time_taken')) {
                $table->integer('reading_time_taken')->nullable()->after('reading_level');
            }
            
            // Add assessment_level if it doesn't exist
            if (!Schema::hasColumn('reading_assessments', 'assessment_level')) {
                $table->string('assessment_level')->nullable()->after('percentage');
            }
            
            // Add evaluation_notes if it doesn't exist
            if (!Schema::hasColumn('reading_assessments', 'evaluation_notes')) {
                $table->text('evaluation_notes')->nullable()->after('assessment_level');
            }
            
            // Add completed_at if it doesn't exist
            if (!Schema::hasColumn('reading_assessments', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('evaluation_notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reading_assessments', function (Blueprint $table) {
            // Drop foreign key constraint first
            if (Schema::hasColumn('reading_assessments', 'teacher_id')) {
                $table->dropForeign(['teacher_id']);
            }
            
            // Drop columns if they exist
            $columnsToDrop = [
                'teacher_id',
                'reading_level', 
                'reading_time_taken',
                'assessment_level',
                'evaluation_notes',
                'completed_at'
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('reading_assessments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
