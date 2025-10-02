<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReadingAssessment;
use App\Models\Library;
use App\Models\Student;
use App\Models\User;

class PostTestAssessmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating post-test assessments...');

        // Get post-test libraries
        $postTestLibraries = Library::where('test_type', 'post-test')->get();
        
        if ($postTestLibraries->isEmpty()) {
            $this->command->warn('No post-test libraries found. Please run PostTestMaterialSeeder first.');
            return;
        }

        // Get students
        $students = Student::with('classRoom')->get();
        
        if ($students->isEmpty()) {
            $this->command->warn('No students found. Please create students first.');
            return;
        }

        $assessmentCount = 0;

        foreach ($students as $student) {
            foreach ($postTestLibraries as $library) {
                // Check if student's grade level matches library grade level
                if ($student->grade_level == $library->grade_level) {
                    // Generate realistic post-test data (generally better than pre-test)
                    $postTestData = $this->generatePostTestData();
                    
                    ReadingAssessment::create([
                        'library_id' => $library->id,
                        'student_id' => $student->id,
                        'class_room_id' => $student->class_room_id,
                        'teacher_id' => $student->classRoom->teacher_id,
                        'student_name' => $student->first_name . ' ' . $student->last_name,
                        'grade_level' => $student->grade_level,
                        'test_type' => 'post-test',
                        'assessment_type' => 'comprehension',
                        'score' => $postTestData['score'],
                        'max_score' => 10,
                        'percentage' => $postTestData['percentage'],
                        'level' => $postTestData['reading_level'],
                        'assessment_level' => $postTestData['comprehension_level'],
                        'evaluation_notes' => $this->generatePostTestEvaluationNotes($postTestData),
                        'assessment_date' => now()->subDays(rand(1, 15)), // Recent assessments
                        'completed_at' => now()->subDays(rand(1, 15)),
                    ]);
                    
                    $assessmentCount++;
                }
            }
        }

        $this->command->info("Created {$assessmentCount} post-test assessments successfully!");
    }

    /**
     * Generate realistic post-test data (generally better performance than pre-test)
     */
    private function generatePostTestData()
    {
        // Post-test should generally show improvement
        $score = rand(6, 10); // Higher scores than pre-test (out of 10)
        $percentage = ($score / 10) * 100;
        
        // Determine reading level based on score
        if ($score >= 8) {
            $readingLevel = 'paragraph';
        } elseif ($score >= 6) {
            $readingLevel = 'sentence';
        } elseif ($score >= 4) {
            $readingLevel = 'phrase';
        } else {
            $readingLevel = 'word';
        }
        
        // Determine comprehension level
        if ($percentage >= 80) {
            $comprehensionLevel = 'Independent';
        } elseif ($percentage >= 60) {
            $comprehensionLevel = 'Instructional';
        } else {
            $comprehensionLevel = 'Frustration';
        }
        
        return [
            'score' => $score,
            'percentage' => $percentage,
            'reading_level' => $readingLevel,
            'comprehension_level' => $comprehensionLevel
        ];
    }

    /**
     * Generate evaluation notes for post-test
     */
    private function generatePostTestEvaluationNotes($data)
    {
        $notes = "Post-test assessment completed. ";
        
        if ($data['comprehension_level'] === 'Independent') {
            $notes .= "Excellent progress! Student demonstrates grade-ready reading comprehension skills. ";
        } elseif ($data['comprehension_level'] === 'Instructional') {
            $notes .= "Good improvement shown. Student benefits from guided instruction and support. ";
        } else {
            $notes .= "Continued support needed. Student requires additional intervention and practice. ";
        }
        
        $notes .= "Score: {$data['score']}/10 ({$data['percentage']}%) - {$data['comprehension_level']} level. ";
        $notes .= "Reading level: {$data['reading_level']}.";
        
        return $notes;
    }
}
