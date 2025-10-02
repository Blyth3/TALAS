<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReadingAssessment;
use App\Models\Library;
use App\Models\Student;

class FixAssessmentDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Fixing assessment data to ensure proper structure...');

        // Delete all existing assessments
        ReadingAssessment::truncate();
        $this->command->info('Deleted all existing assessments');

        // Get all students
        $students = Student::with('classRoom')->get();
        $this->command->info("Found {$students->count()} students");

        // Get libraries
        $preTestLibraries = Library::where('test_type', 'pre-test')->get();
        $postTestLibraries = Library::where('test_type', 'post-test')->get();

        $this->command->info("Found {$preTestLibraries->count()} pre-test libraries");
        $this->command->info("Found {$postTestLibraries->count()} post-test libraries");

        $preTestCount = 0;
        $postTestCount = 0;

        foreach ($students as $student) {
            // Create Pre-Test assessment for each student
            foreach ($preTestLibraries as $library) {
                if ($student->grade_level == $library->grade_level) {
                    $preTestData = $this->generatePreTestData();
                    
                    ReadingAssessment::create([
                        'library_id' => $library->id,
                        'student_id' => $student->id,
                        'class_room_id' => $student->class_room_id,
                        'teacher_id' => $student->classRoom->teacher_id,
                        'student_name' => $student->first_name . ' ' . $student->last_name,
                        'grade_level' => $student->grade_level,
                        'test_type' => 'pre-test',
                        'assessment_type' => 'comprehension',
                        'score' => $preTestData['score'],
                        'max_score' => $preTestData['max_score'],
                        'percentage' => $preTestData['percentage'],
                        'level' => $preTestData['reading_level'],
                        'assessment_level' => $preTestData['comprehension_level'],
                        'evaluation_notes' => $this->generatePreTestEvaluationNotes($preTestData),
                        'assessment_date' => now()->subDays(rand(30, 60)), // Pre-tests are older
                        'completed_at' => now()->subDays(rand(30, 60)),
                    ]);
                    
                    $preTestCount++;
                }
            }

            // Create Post-Test assessment for each student
            foreach ($postTestLibraries as $library) {
                if ($student->grade_level == $library->grade_level) {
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
                        'max_score' => $postTestData['max_score'],
                        'percentage' => $postTestData['percentage'],
                        'level' => $postTestData['reading_level'],
                        'assessment_level' => $postTestData['comprehension_level'],
                        'evaluation_notes' => $this->generatePostTestEvaluationNotes($postTestData),
                        'assessment_date' => now()->subDays(rand(1, 15)), // Post-tests are recent
                        'completed_at' => now()->subDays(rand(1, 15)),
                    ]);
                    
                    $postTestCount++;
                }
            }
        }

        $this->command->info("Created {$preTestCount} pre-test assessments");
        $this->command->info("Created {$postTestCount} post-test assessments");
        $this->command->info("Total assessments created: " . ($preTestCount + $postTestCount));
        $this->command->info('Assessment data fixed successfully!');
    }

    /**
     * Generate realistic pre-test data (generally lower performance)
     */
    private function generatePreTestData()
    {
        // Pre-test should show initial performance (generally lower)
        $maxScore = 5; // Pre-test has 5 questions
        $score = rand(1, 4); // Lower scores for pre-test
        $percentage = ($score / $maxScore) * 100;
        
        // Determine reading level based on score
        if ($score >= 4) {
            $readingLevel = 'paragraph';
        } elseif ($score >= 3) {
            $readingLevel = 'sentence';
        } elseif ($score >= 2) {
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
     * Generate realistic post-test data (generally better performance)
     */
    private function generatePostTestData()
    {
        // Post-test should show improvement
        $maxScore = 10; // Post-test has 10 questions
        $score = rand(6, 10); // Higher scores for post-test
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
     * Generate evaluation notes for pre-test
     */
    private function generatePreTestEvaluationNotes($data)
    {
        $notes = "Pre-test assessment completed. ";
        
        if ($data['comprehension_level'] === 'Independent') {
            $notes .= "Student shows strong initial reading comprehension skills. ";
        } elseif ($data['comprehension_level'] === 'Instructional') {
            $notes .= "Student demonstrates moderate reading comprehension with room for improvement. ";
        } else {
            $notes .= "Student requires significant support and intervention. ";
        }
        
        $notes .= "Score: {$data['score']}/{$data['max_score']} ({$data['percentage']}%) - {$data['comprehension_level']} level. ";
        $notes .= "Reading level: {$data['reading_level']}.";
        
        return $notes;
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
        
        $notes .= "Score: {$data['score']}/{$data['max_score']} ({$data['percentage']}%) - {$data['comprehension_level']} level. ";
        $notes .= "Reading level: {$data['reading_level']}.";
        
        return $notes;
    }
}
