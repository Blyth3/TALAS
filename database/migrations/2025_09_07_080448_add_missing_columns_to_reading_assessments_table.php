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
            $table->foreignId('student_id')->nullable()->constrained()->onDelete('cascade')->after('user_id');
            $table->foreignId('class_room_id')->nullable()->constrained()->onDelete('cascade')->after('student_id');
            $table->foreignId('library_id')->nullable()->constrained()->onDelete('cascade')->after('class_room_id');
            $table->string('test_type')->nullable()->after('assessment_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reading_assessments', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['class_room_id']);
            $table->dropForeign(['library_id']);
            $table->dropColumn(['student_id', 'class_room_id', 'library_id', 'test_type']);
        });
    }
};
