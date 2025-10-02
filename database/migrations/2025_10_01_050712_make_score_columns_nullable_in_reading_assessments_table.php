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
            // Make score and max_score columns nullable
            $table->integer('score')->nullable()->change();
            $table->integer('max_score')->nullable()->change();
            $table->decimal('percentage', 5, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reading_assessments', function (Blueprint $table) {
            // Revert back to not nullable
            $table->integer('score')->nullable(false)->change();
            $table->integer('max_score')->nullable(false)->change();
            $table->decimal('percentage', 5, 2)->nullable(false)->change();
        });
    }
};