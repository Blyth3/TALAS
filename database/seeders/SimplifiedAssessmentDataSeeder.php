<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReadingAssessment;
use App\Models\Library;
use App\Models\Student;

class SimplifiedAssessmentDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating simplified assessment data...');

        // Delete all existing assessments
        ReadingAssessment::truncate();
        $this->command->info('Deleted all existing assessments');

        // Get all students
        $students = Student::with('classRoom')->get();
        $this->command->info("Found {$students->count()} students");

        // Get libraries
        $libraries = Library::all();
        $this->command->info("Found {$libraries->count()} libraries");

        $assessmentCount = 0;

        foreach ($students as $student) {
            // Find the appropriate library for the student's grade level
            $library = $libraries->where('grade_level', $student->grade_level)->first();
            
            if ($library) {
                // Generate realistic assessment data
                $assessmentData = $this->generateAssessmentData();
                
                ReadingAssessment::create([
                    'library_id' => $library->id,
                    'student_id' => $student->id,
                    'class_room_id' => $student->class_room_id,
                    'teacher_id' => $student->classRoom->teacher_id,
                    'student_name' => $student->first_name . ' ' . $student->last_name,
                    'grade_level' => $student->grade_level,
                    'test_type' => 'pre-test', // Using pre-test as the test type
                    'assessment_type' => 'comprehension',
                    'score' => $assessmentData['score'],
                    'max_score' => $assessmentData['max_score'],
                    'percentage' => $assessmentData['percentage'],
                    'level' => $assessmentData['reading_level'],
                    'assessment_level' => $assessmentData['comprehension_level'],
                    'evaluation_notes' => $this->generateEvaluationNotes($assessmentData),
                    'assessment_date' => now()->subDays(rand(1, 30)),
                    'completed_at' => now()->subDays(rand(1, 30)),
                ]);
                
                $assessmentCount++;
            }
        }

        $this->command->info("Created {$assessmentCount} assessments successfully!");
    }

    /**
     * Generate realistic assessment data
     */
    private function generateAssessmentData()
    {
        // Generate varied performance levels
        $maxScore = 10; // All assessments have 10 questions
        $score = rand(3, 10); // Varied scores from 3 to 10
        $percentage = ($score / $maxScore) * 100;
        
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
            'max_score' => $maxScore,
            'percentage' => $percentage,
            'reading_level' => $readingLevel,
            'comprehension_level' => $comprehensionLevel
        ];
    }

    /**
     * Generate evaluation notes
     */
    private function generateEvaluationNotes($data)
    {
        $notes = "Reading comprehension assessment completed. ";
        
        if ($data['comprehension_level'] === 'Independent') {
            $notes .= "Excellent performance! Student demonstrates strong reading comprehension skills and is grade-ready. ";
        } elseif ($data['comprehension_level'] === 'Instructional') {
            $notes .= "Good performance with room for improvement. Student benefits from guided instruction and support. ";
        } else {
            $notes .= "Student requires additional support and intervention to improve reading comprehension skills. ";
        }
        
        $notes .= "Score: {$data['score']}/{$data['max_score']} ({$data['percentage']}%) - {$data['comprehension_level']} level. ";
        $notes .= "Reading level: {$data['reading_level']}.";
        
        return $notes;
    }
}
