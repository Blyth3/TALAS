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
        // Update any null assessment_date values to use the created_at date
        \DB::table('reading_assessments')
            ->whereNull('assessment_date')
            ->update(['assessment_date' => \DB::raw('DATE(created_at)')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration cannot be easily reversed as we don't know which dates were originally null
        // The data is still valid, just with updated dates
    }
};
