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
        // Final cleanup - directly update all records with time references
        \DB::statement("UPDATE reading_assessments SET evaluation_notes = REPLACE(evaluation_notes, 'Time taken: 0 minutes. ', '') WHERE evaluation_notes LIKE '%Time taken%'");
        
        \DB::statement("UPDATE reading_assessments SET evaluation_notes = REPLACE(evaluation_notes, 'Time taken: ', '') WHERE evaluation_notes LIKE '%Time taken%'");
        
        \DB::statement("UPDATE reading_assessments SET evaluation_notes = REPLACE(evaluation_notes, 'minutes. ', '') WHERE evaluation_notes LIKE '%minutes%'");
        
        \DB::statement("UPDATE reading_assessments SET evaluation_notes = REPLACE(evaluation_notes, 'minutes', '') WHERE evaluation_notes LIKE '%minutes%'");
        
        // Clean up any double spaces that might have been created
        \DB::statement("UPDATE reading_assessments SET evaluation_notes = REPLACE(evaluation_notes, '  ', ' ') WHERE evaluation_notes LIKE '%  %'");
        
        // Trim any leading/trailing spaces
        \DB::statement("UPDATE reading_assessments SET evaluation_notes = TRIM(evaluation_notes) WHERE evaluation_notes IS NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration cannot be reversed as it permanently removes time references
    }
};
