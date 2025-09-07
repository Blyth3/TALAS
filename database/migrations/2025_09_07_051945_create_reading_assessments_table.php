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
        Schema::create('reading_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('student_name');
            $table->string('grade_level');
            $table->string('assessment_type'); // e.g., 'comprehension', 'fluency', 'vocabulary'
            $table->integer('score');
            $table->integer('max_score');
            $table->decimal('percentage', 5, 2);
            $table->string('level'); // e.g., 'beginner', 'intermediate', 'advanced'
            $table->text('notes')->nullable();
            $table->date('assessment_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reading_assessments');
    }
};
