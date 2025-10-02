<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReadingAssessment;
use App\Models\Library;
use App\Models\Student;

class FourAssessmentDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating assessment data for 4 materials...');

        // Delete all existing assessments
        ReadingAssessment::truncate();
        $this->command->info('Deleted all existing assessments');

        // Get all students
        $students = Student::with('classRoom')->get();
        $this->command->info("Found {$students->count()} students");

        // Get libraries
        $libraries = Library::all();
        $this->command->info("Found {$libraries->count()} libraries");

        $preTestCount = 0;
        $postTestCount = 0;

        foreach ($students as $student) {
            // Find the appropriate libraries for the student's grade level
            $preTestLibrary = $libraries->where('grade_level', $student->grade_level)
                                      ->where('test_type', 'pre-test')
                                      ->first();
            $postTestLibrary = $libraries->where('grade_level', $student->grade_level)
                                        ->where('test_type', 'post-test')
                                        ->first();
            
            // Create Pre-Test assessment
            if ($preTestLibrary) {
                $preTestData = $this->generatePreTestData();
                
                // Create assessment for ALL students
                ReadingAssessment::create([
                    'library_id' => $preTestLibrary->id,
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
                    'reading_level' => $preTestData['reading_level'],
                    'level' => $preTestData['reading_level'], // level field should match reading_level
                    'assessment_level' => $preTestData['comprehension_level'],
                    'evaluation_notes' => $this->generatePreTestEvaluationNotes($preTestData),
                    'assessment_date' => now()->subDays(rand(30, 60)), // Pre-tests are older
                    'completed_at' => now()->subDays(rand(30, 60)),
                ]);
                
                $preTestCount++;
            }

            // Create Post-Test assessment
            if ($postTestLibrary) {
                $postTestData = $this->generatePostTestData();
                
                // Create assessment for ALL students
                ReadingAssessment::create([
                    'library_id' => $postTestLibrary->id,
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
                    'reading_level' => $postTestData['reading_level'],
                    'level' => $postTestData['reading_level'], // level field should match reading_level
                    'assessment_level' => $postTestData['comprehension_level'],
                    'evaluation_notes' => $this->generatePostTestEvaluationNotes($postTestData),
                    'assessment_date' => now()->subDays(rand(1, 15)), // Post-tests are recent
                    'completed_at' => now()->subDays(rand(1, 15)),
                ]);
                
                $postTestCount++;
            }
        }

        $this->command->info("Created {$preTestCount} pre-test assessments");
        $this->command->info("Created {$postTestCount} post-test assessments");
        $this->command->info("Total assessments created: " . ($preTestCount + $postTestCount));
    }

    /**
     * Generate realistic pre-test data (all students get assessments, but only paragraph level get scores)
     */
    private function generatePreTestData()
    {
        // All students get assessments, but only paragraph level students get comprehension scores
        
        // Determine reading level first (realistic distribution)
        $random = rand(1, 100);
        if ($random <= 15) {
            // 15% of students are at paragraph level (ready for comprehension assessment)
            $readingLevel = 'paragraph';
            $maxScore = 10;
            $score = rand(1, 10); // Can have any score at paragraph level
        } elseif ($random <= 35) {
            // 20% at sentence level (comprehension = Frustration, no score)
            $readingLevel = 'sentence';
            $maxScore = null;
            $score = null;
        } elseif ($random <= 60) {
            // 25% at phrase level (comprehension = Frustration, no score)
            $readingLevel = 'phrase';
            $maxScore = null;
            $score = null;
        } else {
            // 40% at word level (comprehension = Frustration, no score)
            $readingLevel = 'word';
            $maxScore = null;
            $score = null;
        }
        
        $percentage = $maxScore !== null ? ($score / $maxScore) * 100 : null;
        
        // Determine comprehension level based on reading level and score
        if ($readingLevel === 'word' || $readingLevel === 'phrase' || $readingLevel === 'sentence') {
            // If student is at Word, Phrase, or Sentence Level → Comprehension = "Frustration"
            $comprehensionLevel = 'Frustration';
        } elseif ($readingLevel === 'paragraph') {
            // If student is at Paragraph Level:
            if ($score >= 8) {
                // Scores 8–10 → "Independent"
                $comprehensionLevel = 'Independent';
            } elseif ($score >= 5) {
                // Scores 5–7 → "Instructional"
                $comprehensionLevel = 'Instructional';
            } else {
                // Scores 1–4 → "Frustration"
                $comprehensionLevel = 'Frustration';
            }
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
     * Generate realistic post-test data (more students reach paragraph level after instruction)
     */
    private function generatePostTestData()
    {
        // Post-test should show improvement - more students reach paragraph level
        // All students get assessments, but only paragraph level students get comprehension scores
        
        // Determine reading level first (improved distribution after instruction)
        $random = rand(1, 100);
        if ($random <= 50) {
            // 50% of students are now at paragraph level (significant improvement)
            $readingLevel = 'paragraph';
            $maxScore = 10;
            $score = rand(1, 10); // Can have any score at paragraph level
        } elseif ($random <= 70) {
            // 20% at sentence level (comprehension = Frustration, no score)
            $readingLevel = 'sentence';
            $maxScore = null;
            $score = null;
        } elseif ($random <= 85) {
            // 15% at phrase level (comprehension = Frustration, no score)
            $readingLevel = 'phrase';
            $maxScore = null;
            $score = null;
        } else {
            // 15% at word level (comprehension = Frustration, no score)
            $readingLevel = 'word';
            $maxScore = null;
            $score = null;
        }
        
        $percentage = $maxScore !== null ? ($score / $maxScore) * 100 : null;
        
        // Determine comprehension level based on reading level and score
        if ($readingLevel === 'word' || $readingLevel === 'phrase' || $readingLevel === 'sentence') {
            // If student is at Word, Phrase, or Sentence Level → Comprehension = "Frustration"
            $comprehensionLevel = 'Frustration';
        } elseif ($readingLevel === 'paragraph') {
            // If student is at Paragraph Level:
            if ($score >= 8) {
                // Scores 8–10 → "Independent"
                $comprehensionLevel = 'Independent';
            } elseif ($score >= 5) {
                // Scores 5–7 → "Instructional"
                $comprehensionLevel = 'Instructional';
            } else {
                // Scores 1–4 → "Frustration"
                $comprehensionLevel = 'Frustration';
            }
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
