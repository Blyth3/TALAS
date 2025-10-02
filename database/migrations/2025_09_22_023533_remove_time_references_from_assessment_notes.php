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
        // Update existing assessment records to remove time references from notes
        \App\Models\ReadingAssessment::where('evaluation_notes', 'like', '%Time taken%')
            ->update([
                'evaluation_notes' => \DB::raw("REPLACE(evaluation_notes, 'Time taken: 0 minutes. ', '')")
            ]);
        
        // Clean up any remaining time references
        \App\Models\ReadingAssessment::where('evaluation_notes', 'like', '%minutes%')
            ->update([
                'evaluation_notes' => \DB::raw("REPLACE(REPLACE(evaluation_notes, 'Time taken: 0 minutes. ', ''), 'Time taken: ', '')")
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration cannot be reversed as it modifies data
        // The time references have been permanently removed
    }
};
