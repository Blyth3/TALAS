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
        // Comprehensive cleanup of all time references from assessment notes
        \App\Models\ReadingAssessment::where('evaluation_notes', 'like', '%Time taken%')
            ->update([
                'evaluation_notes' => \DB::raw("REPLACE(REPLACE(REPLACE(REPLACE(evaluation_notes, 'Time taken: 0 minutes. ', ''), 'Time taken: ', ''), 'minutes. ', ''), 'minutes', '')")
            ]);
        
        // Also clean up any notes that might have different formatting
        \App\Models\ReadingAssessment::where('evaluation_notes', 'like', '%minutes%')
            ->update([
                'evaluation_notes' => \DB::raw("REPLACE(REPLACE(REPLACE(evaluation_notes, 'minutes. ', ''), 'minutes', ''), 'Time taken: ', '')")
            ]);
        
        // Clean up any remaining time-related text patterns
        \App\Models\ReadingAssessment::where('evaluation_notes', 'like', '%time%')
            ->update([
                'evaluation_notes' => \DB::raw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(evaluation_notes, 'Time taken: 0 minutes. ', ''), 'Time taken: ', ''), 'time taken: ', ''), 'minutes. ', ''), 'minutes', '')")
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration cannot be reversed as it permanently removes time references
        // The time references have been completely cleaned from the database
    }
};
